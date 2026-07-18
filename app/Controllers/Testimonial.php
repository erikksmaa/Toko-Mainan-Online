<?php

namespace App\Controllers;

use App\Models\TestimonialModel;
use App\Models\OrderModel;

class Testimonial extends BaseController
{
    public function index()
    {
        $model = new TestimonialModel();

        $data = [
            'title'        => 'Tentang Kami - Omah Nini',
            'testimonials' => $model->getPublished(),
        ];

        return view('frontend/testimonial', $data);
    }

    /**
     * Form submit testimoni — hanya dari order yang sudah completed
     * GET  /testimoni/submit/:order_id
     */
    public function submit(int $orderId)
    {
        if (! session()->get('isLoggedIn')) {
            return redirect()->to('/auth/login');
        }

        $orderModel = new OrderModel();
        $order = $orderModel->find($orderId);

        // Validasi: order harus ada, milik user ini, dan status completed
        if (
            ! $order
            || $order['user_id'] != session()->get('user_id')
            || $order['status'] !== 'completed'
        ) {
            return redirect()->to('/orders')->with('error', 'Testimoni hanya bisa diberikan untuk pesanan yang sudah selesai.');
        }

        $testiModel = new TestimonialModel();

        // Cek sudah pernah submit dari order ini
        $existing = $testiModel->where('order_id', $orderId)->first();
        if ($existing) {
            return redirect()->to('/orders/' . $orderId)->with('warning', 'Anda sudah pernah memberikan testimoni untuk pesanan ini.');
        }

        $data = [
            'title' => 'Beri Testimoni - Omah Nini',
            'order' => $order,
        ];

        return view('frontend/testimonial_form', $data);
    }

    /**
     * Process submit testimoni
     * POST /testimoni/store
     */
    public function store()
    {
        if (! session()->get('isLoggedIn')) {
            return redirect()->to('/auth/login');
        }

        $orderId  = (int) $this->request->getPost('order_id');
        $orderModel = new OrderModel();
        $order = $orderModel->find($orderId);

        if (
            ! $order
            || $order['user_id'] != session()->get('user_id')
            || $order['status'] !== 'completed'
        ) {
            return redirect()->to('/orders')->with('error', 'Aksi tidak diizinkan.');
        }

        $testiModel = new TestimonialModel();
        $existing   = $testiModel->where('order_id', $orderId)->first();
        if ($existing) {
            return redirect()->to('/orders/' . $orderId)->with('warning', 'Anda sudah memberikan testimoni untuk pesanan ini.');
        }

        $rules = [
            'rating'  => 'required|integer|greater_than[0]|less_than[6]',
            'message' => 'required|min_length[10]|max_length[1000]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $testiModel->save([
            'user_id'      => session()->get('user_id'),
            'order_id'     => $orderId,
            'name'         => session()->get('user_name'),
            'message'      => $this->request->getPost('message'),
            'rating'       => (int) $this->request->getPost('rating'),
            'is_published' => 0, // menunggu approve admin
        ]);

        return redirect()->to('/orders/' . $orderId)
            ->with('success', 'Testimoni Anda berhasil dikirim dan sedang menunggu persetujuan admin. Terima kasih!');
    }
}
