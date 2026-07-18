<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ReviewModel;
use App\Models\OrderModel;
use App\Models\OrderItemModel;
use App\Models\ProductModel;

class Review extends BaseController
{
    protected $reviewModel;
    protected $orderModel;

    public function __construct()
    {
        $this->reviewModel = new ReviewModel();
        $this->orderModel  = new OrderModel();
    }

    /** Form tulis review untuk order tertentu */
    public function create($orderId)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/auth/login');
        }

        $userId = (int) session()->get('user_id');
        $order  = $this->orderModel->find($orderId);

        if (!$order || $order['user_id'] != $userId || $order['status'] !== 'completed') {
            return redirect()->to('/orders')->with('swal_error', 'Pesanan tidak ditemukan atau belum selesai.');
        }

        $itemModel = new OrderItemModel();
        $items     = $itemModel->getByOrder($orderId);

        return view('frontend/reviews/create', [
            'title' => 'Beri Ulasan - Omah Nini',
            'order' => $order,
            'items' => $items,
        ]);
    }

    /** Simpan review */
    public function store()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/auth/login');
        }

        $userId    = (int) session()->get('user_id');
        $orderId   = (int) $this->request->getPost('order_id');
        $productId = (int) $this->request->getPost('product_id');
        $rating    = (int) $this->request->getPost('rating');
        $comment   = $this->request->getPost('comment');

        // Validasi
        $order = $this->orderModel->find($orderId);
        if (!$order || $order['user_id'] != $userId || $order['status'] !== 'completed') {
            return redirect()->to('/orders')->with('swal_error', 'Tidak dapat memberi ulasan.');
        }

        if ($this->reviewModel->hasReviewed($userId, $orderId, $productId)) {
            return redirect()->to('/orders/' . $orderId)->with('swal_warning', 'Anda sudah mengulas produk ini.');
        }

        $this->reviewModel->insert([
            'user_id'    => $userId,
            'product_id' => $productId,
            'order_id'   => $orderId,
            'rating'     => max(1, min(5, $rating)),
            'comment'    => $comment,
            'is_approved'=> 1,
        ]);

        return redirect()->to('/orders/' . $orderId)->with('swal_success', 'Ulasan berhasil dikirim. Terima kasih!');
    }
}
