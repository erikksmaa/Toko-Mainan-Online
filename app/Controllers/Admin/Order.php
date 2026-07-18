<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderModel;
use App\Models\OrderItemModel;
use App\Models\NotificationModel;
use Config\ShippingConfig;

class Order extends BaseController
{
    protected OrderModel $orderModel;
    protected ShippingConfig $shippingConfig;

    public function __construct()
    {
        $this->orderModel     = new OrderModel();
        $this->shippingConfig = new ShippingConfig();
    }

    /**
     * Daftar semua pesanan
     */
    public function index()
    {
        $statusFilter = $this->request->getGet('status') ?? '';
        $search       = $this->request->getGet('search') ?? '';

        $query = $this->orderModel
            ->select('orders.*, users.name as user_name, users.email as user_email')
            ->join('users', 'users.id = orders.user_id', 'left')
            ->orderBy('orders.created_at', 'DESC');

        if ($statusFilter && in_array($statusFilter, OrderModel::STATUSES)) {
            $query->where('orders.status', $statusFilter);
        }
        if ($search) {
            // Strip leading '#' karena order_number disimpan tanpa '#' di DB
            $searchClean = ltrim(trim($search), '#');
            $query->groupStart()
                  ->like('orders.order_number', $searchClean)
                  ->orLike('users.name', $searchClean)
                  ->orLike('users.email', $searchClean)
                  ->groupEnd();
        }

        // Count waiting_verification menggunakan query terpisah agar tidak
        // me-reset state query builder utama ($query)
        $waitingCount = db_connect()
            ->table('orders')
            ->where('status', 'waiting_verification')
            ->countAllResults();

        $orders = $query->paginate(10, 'orders');

        $data = [
            'title'        => 'Manajemen Pesanan - Omah Nini',
            'orders'       => $orders,
            'pager'        => $this->orderModel->pager,
            'waitingCount' => $waitingCount,
            'statusFilter' => $statusFilter,
            'search'       => $search,
            'statusLabels' => OrderModel::STATUS_LABELS,
            'statusBadges' => OrderModel::STATUS_BADGE_CLASSES,
            'allStatuses'  => OrderModel::STATUSES,
        ];

        return view('admin/orders/index', $data);
    }


    /**
     * Detail pesanan
     */
    public function detail(int $id)
    {
        $order = $this->orderModel->getOrderWithUser($id);

        if (!$order) {
            return redirect()->to('/admin/orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        $orderItemModel = new OrderItemModel();

        // Info kurir
        $courierInfo = null;
        $serviceInfo = null;
        if (!empty($order['shipping_courier'])) {
            $courierInfo = $this->shippingConfig->couriers[$order['shipping_courier']] ?? null;
            $serviceInfo = $courierInfo['services'][$order['shipping_service']] ?? null;
        }

        // Info payment channel
        $channelInfo = $this->shippingConfig->getChannelInfo($order['payment_channel'] ?? '');

        $data = [
            'title'        => 'Detail Pesanan #' . $order['order_number'],
            'order'        => $order,
            'items'        => $orderItemModel->getByOrder($id),
            'courierInfo'  => $courierInfo,
            'serviceInfo'  => $serviceInfo,
            'channelInfo'  => $channelInfo,
            'couriers'     => $this->shippingConfig->couriers,
            'statusLabels' => OrderModel::STATUS_LABELS,
            'statusBadges' => OrderModel::STATUS_BADGE_CLASSES,
        ];

        return view('admin/orders/detail', $data);
    }

    // ─── APPROVE PEMBAYARAN ───────────────────────────────────────────────────

    /**
     * Admin approve pembayaran — status: paid
     */
    public function approvePayment(int $id)
    {
        $order = $this->orderModel->find($id);

        if (!$order) {
            return redirect()->to('/admin/orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        if ($order['status'] !== 'waiting_verification') {
            return redirect()->to('/admin/orders/' . $id)
                ->with('error', 'Pesanan tidak dalam status menunggu verifikasi.');
        }

        $this->orderModel->update($id, [
            'status'  => 'paid',
            'paid_at' => date('Y-m-d H:i:s'),
        ]);

        // Notifikasi ke customer
        (new NotificationModel())->push(
            $order['user_id'], 'success',
            'Pembayaran Diverifikasi ✅',
            'Pembayaran pesanan #' . $order['order_number'] . ' telah disetujui! Pesanan sedang diproses.',
            '/orders/' . $id
        );

        return redirect()->to('/admin/orders/' . $id)
            ->with('success', 'Pembayaran pesanan #' . $order['order_number'] . ' berhasil diverifikasi.');
    }

    // ─── REJECT PEMBAYARAN ────────────────────────────────────────────────────

    /**
     * Admin reject pembayaran — status: rejected
     */
    public function rejectPayment(int $id)
    {
        $order = $this->orderModel->find($id);

        if (!$order) {
            return redirect()->to('/admin/orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        if ($order['status'] !== 'waiting_verification') {
            return redirect()->to('/admin/orders/' . $id)
                ->with('error', 'Pesanan tidak dalam status menunggu verifikasi.');
        }

        $rejectReason = $this->request->getPost('reject_reason') ?? 'Bukti pembayaran tidak valid.';

        $this->orderModel->update($id, [
            'status' => 'rejected',
            'notes'  => ($order['notes'] ? $order['notes'] . "\n" : '') . '[REJECT] ' . $rejectReason,
        ]);

        // Notifikasi ke customer
        (new NotificationModel())->push(
            $order['user_id'], 'warning',
            'Pembayaran Ditolak ❌',
            'Pembayaran pesanan #' . $order['order_number'] . ' ditolak: ' . $rejectReason . ' Silakan upload ulang.',
            '/orders/' . $id . '/upload-receipt'
        );

        return redirect()->to('/admin/orders/' . $id)
            ->with('success', 'Pembayaran pesanan #' . $order['order_number'] . ' telah ditolak. Customer akan diminta upload ulang.');
    }

    // ─── KIRIM PESANAN (INPUT RESI) ───────────────────────────────────────────

    /**
     * Admin input resi dan update status shipped
     */
    public function shipOrder(int $id)
    {
        $order = $this->orderModel->find($id);

        if (!$order) {
            return redirect()->to('/admin/orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        // Bisa ship dari status paid atau cod_pending
        if (!in_array($order['status'], ['paid', 'cod_pending'])) {
            return redirect()->to('/admin/orders/' . $id)
                ->with('error', 'Pesanan belum dapat dikirim. Status harus "Paid" atau "COD Pending".');
        }

        $rules = [
            'tracking_number' => ['label' => 'Nomor resi', 'rules' => 'required|min_length[3]'],
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('error', implode(', ', $this->validator->getErrors()));
        }

        $trackingNumber = $this->request->getPost('tracking_number');
        $shipCourier    = $this->request->getPost('ship_courier') ?: $order['shipping_courier'];
        $shipService    = $this->request->getPost('ship_service') ?: $order['shipping_service'];

        $this->orderModel->update($id, [
            'status'           => 'shipped',
            'tracking_number'  => $trackingNumber,
            'shipping_courier' => $shipCourier,
            'shipping_service' => $shipService,
            'shipped_at'       => date('Y-m-d H:i:s'),
        ]);

        // Notifikasi ke customer
        (new NotificationModel())->push(
            $order['user_id'], 'info',
            'Pesanan Dikirim 🚚',
            'Pesanan #' . $order['order_number'] . ' sedang dalam pengiriman. No. resi: ' . $trackingNumber,
            '/orders/' . $id
        );

        return redirect()->to('/admin/orders/' . $id)
            ->with('success', 'Pesanan #' . $order['order_number'] . ' berhasil diupdate ke status Dikirim. Nomor resi: ' . $trackingNumber);
    }

    // ─── UPDATE STATUS MANUAL ─────────────────────────────────────────────────

    /**
     * Update status pesanan (manual, dengan validasi flow)
     */
    public function updateStatus(int $id)
    {
        $order  = $this->orderModel->find($id);
        $status = $this->request->getPost('status');

        if (!$order) {
            return redirect()->to('/admin/orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        if (!in_array($status, OrderModel::STATUSES)) {
            return redirect()->back()->with('error', 'Status tidak valid.');
        }

        $updateData = ['status' => $status];

        // Set timestamp otomatis
        switch ($status) {
            case 'paid':
                $updateData['paid_at'] = date('Y-m-d H:i:s');
                break;
            case 'shipped':
                if (empty($order['shipped_at'])) {
                    $updateData['shipped_at'] = date('Y-m-d H:i:s');
                }
                break;
            case 'completed':
                if (empty($order['completed_at'])) {
                    $updateData['completed_at'] = date('Y-m-d H:i:s');
                }
                break;
            case 'cancelled':
                if (empty($order['cancelled_at'])) {
                    $updateData['cancelled_at'] = date('Y-m-d H:i:s');
                }
                break;
        }

        $this->orderModel->update($id, $updateData);

        // Notifikasi ke customer
        $statusLabel = OrderModel::STATUS_LABELS[$status] ?? $status;
        $notifTypes  = [
            'paid'      => 'success',
            'shipped'   => 'info',
            'completed' => 'success',
            'cancelled' => 'warning',
            'rejected'  => 'warning',
        ];
        (new NotificationModel())->push(
            $order['user_id'],
            $notifTypes[$status] ?? 'info',
            'Status Pesanan Diperbarui',
            'Pesanan #' . $order['order_number'] . ' diperbarui ke status: ' . $statusLabel,
            '/orders/' . $id
        );

        return redirect()->to('/admin/orders/' . $id)
            ->with('success', 'Status pesanan berhasil diperbarui menjadi: ' . $statusLabel);
    }
}
