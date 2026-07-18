<?php

namespace App\Controllers;

use App\Models\OrderModel;
use App\Models\OrderItemModel;
use App\Models\ProductModel;
use App\Models\NotificationModel;
use App\Models\ReviewModel;
use App\Models\TestimonialModel;
use Config\ShippingConfig;

class Order extends BaseController
{
    protected OrderModel $orderModel;

    public function __construct()
    {
        $this->orderModel = new OrderModel();
    }

    /**
     * Daftar pesanan milik user yang login
     */
    public function index()
    {
        if (!session()->get('user_id')) {
            return redirect()->to('/auth/login');
        }

        $orders = $this->orderModel->getByUser(session()->get('user_id'));

        return view('frontend/orders/index', [
            'title'  => 'Pesanan Saya - Omah Nini',
            'orders' => $orders,
        ]);
    }

    /**
     * Detail pesanan
     */
    public function detail(int $id)
    {
        if (!session()->get('user_id')) {
            return redirect()->to('/auth/login');
        }

        $order = $this->orderModel->find($id);

        if (!$order || $order['user_id'] != session()->get('user_id')) {
            return redirect()->to('/orders')->with('swal_error', 'Pesanan tidak ditemukan.');
        }

        $orderItemModel = new OrderItemModel();
        $shippingConfig = new ShippingConfig();

        // Info payment channel
        $channelInfo = $shippingConfig->getChannelInfo($order['payment_channel'] ?? '');

        // Info kurir
        $courierInfo = null;
        $serviceInfo = null;
        if (!empty($order['shipping_courier'])) {
            $courierInfo = $shippingConfig->couriers[$order['shipping_courier']] ?? null;
            $serviceInfo = $courierInfo['services'][$order['shipping_service']] ?? null;
        }

        $reviewModel = new ReviewModel();
        $reviewItems = $orderItemModel->getByOrder($id);

        // Cek apakah user sudah pernah submit testimoni untuk order ini
        $testiModel = new TestimonialModel();
        $hasTestimonial = (bool) $testiModel->where('order_id', $id)->first();

        return view('frontend/orders/detail', [
            'title'          => 'Detail Pesanan #' . $order['order_number'] . ' - Omah Nini',
            'order'          => $order,
            'items'          => $reviewItems,
            'channelInfo'    => $channelInfo,
            'courierInfo'    => $courierInfo,
            'serviceInfo'    => $serviceInfo,
            'reviewModel'    => $reviewModel,
            'hasTestimonial' => $hasTestimonial,
        ]);
    }

    // ─── UPLOAD BUKTI BAYAR ──────────────────────────────────────────────────

    /**
     * Form upload bukti pembayaran
     */
    public function uploadReceipt(int $id)
    {
        if (!session()->get('user_id')) {
            return redirect()->to('/auth/login');
        }

        $order = $this->orderModel->find($id);

        if (!$order || $order['user_id'] != session()->get('user_id')) {
            return redirect()->to('/orders')->with('swal_error', 'Pesanan tidak ditemukan.');
        }

        // Hanya bisa upload jika status pending atau rejected
        if (!in_array($order['status'], ['pending', 'rejected'])) {
            return redirect()->to('/orders/' . $id)
                ->with('swal_error', 'Bukti pembayaran tidak dapat diupload pada status pesanan saat ini.');
        }

        // Tidak relevan untuk COD
        if ($order['payment_method'] === 'cod') {
            return redirect()->to('/orders/' . $id)
                ->with('swal_error', 'Pesanan COD tidak memerlukan bukti pembayaran.');
        }

        return view('frontend/orders/upload_receipt', [
            'title' => 'Upload Bukti Pembayaran - Omah Nini',
            'order' => $order,
        ]);
    }

    /**
     * Proses upload bukti pembayaran
     */
    public function processUploadReceipt(int $id)
    {
        if (!session()->get('user_id')) {
            return redirect()->to('/auth/login');
        }

        $order = $this->orderModel->find($id);

        if (!$order || $order['user_id'] != session()->get('user_id')) {
            return redirect()->to('/orders')->with('swal_error', 'Pesanan tidak ditemukan.');
        }

        if (!in_array($order['status'], ['pending', 'rejected'])) {
            return redirect()->to('/orders/' . $id)
                ->with('swal_error', 'Bukti pembayaran tidak dapat diupload pada status pesanan saat ini.');
        }

        $rules = [
            'payment_receipt' => [
                'rules'  => 'uploaded[payment_receipt]|max_size[payment_receipt,2048]|is_image[payment_receipt]|mime_in[payment_receipt,image/jpg,image/jpeg,image/png]',
                'errors' => [
                    'uploaded' => 'File bukti pembayaran wajib diupload.',
                    'max_size' => 'Ukuran file maksimal 2MB.',
                    'is_image' => 'File harus berupa gambar.',
                    'mime_in'  => 'Format file harus JPG atau PNG.',
                ],
            ],
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('swal_errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('payment_receipt');

        if ($file->isValid() && !$file->hasMoved()) {
            $newName = 'receipt_' . $order['order_number'] . '_' . $file->getRandomName();
            $file->move(FCPATH . 'uploads/receipts', $newName);

            // Hapus file lama jika ada
            if ($order['payment_receipt'] && file_exists(FCPATH . 'uploads/receipts/' . $order['payment_receipt'])) {
                unlink(FCPATH . 'uploads/receipts/' . $order['payment_receipt']);
            }

            // Status: waiting_verification (bukan langsung paid)
            $this->orderModel->update($id, [
                'payment_receipt' => $newName,
                'status'          => 'waiting_verification',
            ]);

            // Notifikasi
            (new NotificationModel())->push(
                $order['user_id'], 'info',
                'Bukti Pembayaran Diupload 📄',
                'Bukti pembayaran pesanan #' . $order['order_number'] . ' berhasil diupload. Menunggu verifikasi admin.',
                '/orders/' . $id
            );

            return redirect()->to('/orders/' . $id)
                ->with('swal_success', 'Bukti pembayaran berhasil diupload! Pesanan sedang menunggu verifikasi admin.');
        }

        return redirect()->back()->with('swal_error', 'Gagal mengupload file. Silakan coba lagi.');
    }

    // ─── KONFIRMASI TERIMA BARANG ─────────────────────────────────────────────

    /**
     * Customer konfirmasi sudah menerima barang
     */
    public function complete(int $id)
    {
        if (!session()->get('user_id')) {
            return redirect()->to('/auth/login');
        }

        $order = $this->orderModel->find($id);

        if (!$order || $order['user_id'] != session()->get('user_id')) {
            return redirect()->to('/orders')->with('swal_error', 'Pesanan tidak ditemukan.');
        }

        if ($order['status'] !== 'shipped') {
            return redirect()->to('/orders/' . $id)
                ->with('swal_error', 'Pesanan belum dapat dikonfirmasi karena belum dalam status dikirim.');
        }

        $this->orderModel->update($id, [
            'status'       => 'completed',
            'completed_at' => date('Y-m-d H:i:s'),
        ]);

        // Notifikasi
        (new NotificationModel())->push(
            $order['user_id'], 'success',
            'Pesanan Selesai ✅',
            'Pesanan #' . $order['order_number'] . ' telah dikonfirmasi selesai.',
            '/orders/' . $id
        );

        return redirect()->to('/orders/' . $id)
            ->with('swal_success', 'Pesanan telah dikonfirmasi selesai. Terima kasih telah berbelanja di Omah Nini!');
    }

    // ─── BATALKAN PESANAN ─────────────────────────────────────────────────────

    /**
     * Batalkan pesanan
     */
    public function cancel(int $id)
    {
        if (!session()->get('user_id')) {
            return redirect()->to('/auth/login');
        }

        $order = $this->orderModel->find($id);

        if (!$order || $order['user_id'] != session()->get('user_id')) {
            return redirect()->to('/orders')->with('swal_error', 'Pesanan tidak ditemukan.');
        }

        // Hanya bisa dibatalkan jika status masih awal
        $cancellableStatuses = ['pending', 'waiting_verification', 'cod_pending', 'rejected'];
        if (!in_array($order['status'], $cancellableStatuses)) {
            return redirect()->to('/orders/' . $id)
                ->with('swal_error', 'Pesanan tidak dapat dibatalkan karena sudah diproses.');
        }

        // Kembalikan stok produk
        $orderItemModel = new OrderItemModel();
        $productModel   = new ProductModel();
        $items          = $orderItemModel->getByOrder($id);

        foreach ($items as $item) {
            if ($item['product_id']) {
                $product = $productModel->find($item['product_id']);
                if ($product) {
                    $productModel->update($item['product_id'], [
                        'stock' => $product['stock'] + $item['quantity'],
                    ]);
                }
            }
        }

        // Hitung refund (hanya subtotal produk)
        $subtotal = $order['subtotal_amount'] ?? $order['total_amount'];

        // Refund hanya jika sudah transfer (bukan COD) DAN sudah upload bukti bayar
        $hasPaid = !empty($order['payment_receipt']) || !in_array($order['status'], ['pending', 'cod_pending']);
        $refundAmount = ($order['payment_method'] !== 'cod' && $hasPaid) ? $subtotal : 0;

        $this->orderModel->update($id, [
            'status'        => 'cancelled',
            'refund_amount' => $refundAmount,
            'cancelled_at'  => date('Y-m-d H:i:s'),
        ]);

        // Notifikasi
        (new NotificationModel())->push(
            $order['user_id'], 'warning',
            'Pesanan Dibatalkan',
            'Pesanan #' . $order['order_number'] . ' telah dibatalkan.',
            '/orders/' . $id
        );

        $msg = 'Pesanan berhasil dibatalkan.';
        if ($refundAmount > 0 && $order['payment_receipt']) {
            $msg .= ' Refund sebesar Rp ' . number_format($refundAmount, 0, ',', '.') . ' akan diproses dalam 3-5 hari kerja.';
        }

        return redirect()->to('/orders/' . $id)->with('swal_success', $msg);
    }
}
