<?php

namespace App\Controllers;

use App\Models\OrderModel;
use App\Models\OrderItemModel;
use App\Models\ProductModel;
use App\Models\NotificationModel;
use Config\ShippingConfig;

class Checkout extends BaseController
{
    protected ShippingConfig $shippingConfig;

    public function __construct()
    {
        $this->shippingConfig = new ShippingConfig();
    }

    /**
     * Halaman checkout
     */
    public function index()
    {
        $cart = session()->get('cart') ?? [];

        if (empty($cart)) {
            return redirect()->to('/cart')->with('swal_error', 'Keranjang belanja kosong.');
        }

        // Cek login
        if (!session()->get('user_id')) {
            return redirect()->to('/auth/login')->with('swal_error', 'Silakan login terlebih dahulu.');
        }

        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['qty'];
        }

        // Ambil data user untuk cek lokasi
        $userModel = new \App\Models\UserModel();
        $user      = $userModel->find(session()->get('user_id'));

        // Hitung ongkir berbasis jarak (jika lokasi sudah diset)
        $userLat = !empty($user['lat']) ? (float)$user['lat'] : null;
        $userLng = !empty($user['lng']) ? (float)$user['lng'] : null;
        $distanceShipping = $this->shippingConfig->calculateDistanceCost($userLat, $userLng, $subtotal);

        return view('frontend/checkout/index', [
            'title'            => 'Checkout - Omah Nini',
            'cart'             => $cart,
            'subtotal'         => $subtotal,
            'couriers'         => $this->shippingConfig->couriers,
            'paymentMethods'   => $this->shippingConfig->paymentMethods,
            'adminFee'         => $this->shippingConfig->adminFee,
            'user'             => $user,
            'distanceShipping' => $distanceShipping, // ['cost','distance','note']
        ]);
    }

    /**
     * AJAX: Hitung ongkir dinamis
     */
    public function getShippingCost()
    {
        $courier = $this->request->getPost('courier');
        $service = $this->request->getPost('service');

        $cost = $this->shippingConfig->getShippingCost($courier, $service);

        return $this->response->setJSON([
            'cost'          => $cost,
            'cost_formatted' => 'Rp ' . number_format($cost, 0, ',', '.'),
        ]);
    }

    /**
     * Proses checkout — menggunakan database transaction
     */
    public function process()
    {
        $cart = session()->get('cart') ?? [];

        if (empty($cart)) {
            return redirect()->to('/cart')->with('swal_error', 'Keranjang belanja kosong.');
        }

        if (!session()->get('user_id')) {
            return redirect()->to('/auth/login');
        }

        // ─── Validasi form ────────────────────────────────────────────
        $rules = [
            'shipping_name'    => ['label' => 'Nama penerima',    'rules' => 'required|min_length[3]'],
            'shipping_phone'   => ['label' => 'No. telepon',      'rules' => 'required|min_length[10]'],
            'shipping_address' => ['label' => 'Alamat pengiriman', 'rules' => 'required|min_length[10]'],
            'shipping_courier' => ['label' => 'Kurir pengiriman', 'rules' => 'required'],
            'shipping_service' => ['label' => 'Layanan pengiriman', 'rules' => 'required'],
            'payment_channel'  => ['label' => 'Metode pembayaran', 'rules' => 'required'],
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('swal_errors', $this->validator->getErrors());
        }

        $shippingCourier = $this->request->getPost('shipping_courier');
        $shippingService = $this->request->getPost('shipping_service');
        $paymentChannel  = $this->request->getPost('payment_channel');

        // Validasi kurir valid
        $shippingCost = $this->shippingConfig->getShippingCost($shippingCourier, $shippingService);
        $courierInfo  = $this->shippingConfig->couriers[$shippingCourier] ?? null;
        $serviceInfo  = $courierInfo['services'][$shippingService] ?? null;

        if (!$courierInfo || !$serviceInfo) {
            return redirect()->back()->withInput()->with('swal_error', 'Kurir atau layanan tidak valid.');
        }

        // Validasi payment channel valid
        $paymentType = $this->shippingConfig->getPaymentType($paymentChannel);

        // Kalau COD, kurir tidak boleh "pickup" (pilih di toko bebas)
        // Tidak ada pembatasan khusus, namun COD tidak bisa Ambil di Toko
        if ($paymentChannel === 'cod' && $shippingCourier === 'pickup') {
            return redirect()->back()->withInput()->with('swal_error', 'COD tidak tersedia untuk pengambilan di toko. Pilih layanan antar atau gunakan metode pembayaran lain.');
        }

        // ─── Inisialisasi model ───────────────────────────────────────
        $orderModel     = new OrderModel();
        $orderItemModel = new OrderItemModel();
        $productModel   = new ProductModel();

        // ─── Hitung total ─────────────────────────────────────────────
        $subtotal   = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['qty'];
        }
        $adminFee = $this->shippingConfig->adminFee;
        $total    = $subtotal + $shippingCost + $adminFee;

        // ─── Validasi stok sebelum transaksi ─────────────────────────
        foreach ($cart as $item) {
            $product = $productModel->find($item['id']);
            if (!$product) {
                return redirect()->back()->withInput()
                    ->with('swal_error', 'Produk "' . esc($item['name']) . '" tidak ditemukan.');
            }
            if ($product['stock'] < $item['qty']) {
                return redirect()->back()->withInput()
                    ->with('swal_error', 'Stok produk "' . esc($item['name']) . '" tidak mencukupi. Sisa stok: ' . $product['stock']);
            }
        }

        // ─── DATABASE TRANSACTION ─────────────────────────────────────
        $db = \Config\Database::connect();
        $db->transStart();

        try {
            // Tentukan status awal
            $initialStatus = ($paymentChannel === 'cod') ? 'cod_pending' : 'pending';

            // Simpan order
            $orderData = [
                'user_id'          => session()->get('user_id'),
                'order_number'     => $orderModel->generateOrderNumber(),
                'total_amount'     => $total,
                'subtotal_amount'  => $subtotal,
                'ongkir'           => $shippingCost,
                'biaya_admin'      => $adminFee,
                'shipping_name'    => $this->request->getPost('shipping_name'),
                'shipping_phone'   => $this->request->getPost('shipping_phone'),
                'shipping_address' => $this->request->getPost('shipping_address'),
                'shipping_courier' => $shippingCourier,
                'shipping_service' => $shippingService,
                'shipping_cost'    => $shippingCost,
                'payment_method'   => $paymentType,
                'payment_channel'  => $paymentChannel,
                'notes'            => $this->request->getPost('notes'),
                'status'           => $initialStatus,
            ];

            $orderModel->insert($orderData);
            $orderId = $orderModel->getInsertID();

            // Simpan items & kurangi stok
            foreach ($cart as $item) {
                $orderItemModel->insert([
                    'order_id'     => $orderId,
                    'product_id'   => $item['id'],
                    'product_name' => $item['name'],
                    'variant'      => $item['variant'] ?? null,
                    'price'        => $item['price'],
                    'quantity'     => $item['qty'],
                    'subtotal'     => $item['price'] * $item['qty'],
                ]);

                // Kurangi stok
                $product = $productModel->find($item['id']);
                $productModel->update($item['id'], [
                    'stock' => max(0, $product['stock'] - $item['qty']),
                ]);
            }

            $db->transComplete();

            if (!$db->transStatus()) {
                throw new \Exception('Transaksi database gagal.');
            }

        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', 'Checkout transaction failed: ' . $e->getMessage());
            return redirect()->back()->withInput()
                ->with('swal_error', 'Gagal membuat pesanan. Silakan coba lagi.');
        }

        // Kosongkan cart
        session()->remove('cart');

        // Kirim notifikasi ke user
        (new NotificationModel())->push(
            (int) session()->get('user_id'),
            'info',
            'Pesanan Baru Dibuat 🛒',
            'Pesanan #' . $orderData['order_number'] . ' berhasil dibuat. ' .
                ($initialStatus === 'cod_pending'
                    ? 'Pesanan COD menunggu pengiriman.'
                    : 'Silakan upload bukti pembayaran.'),
            '/orders/' . $orderId
        );

        // Redirect ke halaman sukses / instruksi pembayaran
        return redirect()->to('/checkout/success/' . $orderId)
            ->with('swal_success', 'Pesanan berhasil dibuat!');
    }

    /**
     * Halaman sukses / instruksi pembayaran setelah checkout
     */
    public function success(int $orderId)
    {
        $orderModel = new OrderModel();
        $order      = $orderModel->find($orderId);

        if (!$order || $order['user_id'] != session()->get('user_id')) {
            return redirect()->to('/');
        }

        $shippingConfig = new ShippingConfig();
        $channelInfo    = $shippingConfig->getChannelInfo($order['payment_channel'] ?? '');
        $orderItemModel = new OrderItemModel();

        return view('frontend/checkout/success', [
            'title'       => 'Pesanan Berhasil - Omah Nini',
            'order'       => $order,
            'items'       => $orderItemModel->getByOrder($orderId),
            'channelInfo' => $channelInfo,
        ]);
    }
}
