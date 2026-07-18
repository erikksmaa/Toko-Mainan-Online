<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\WishlistModel;

class Wishlist extends BaseController
{
    protected $wishlistModel;

    public function __construct()
    {
        $this->wishlistModel = new WishlistModel();
    }

    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/auth/login');
        }

        $userId = session()->get('user_id');
        $items  = $this->wishlistModel->getByUser($userId);

        return view('frontend/wishlist/index', [
            'title' => 'Wishlist Saya - Omah Nini',
            'items' => $items,
        ]);
    }

    /** AJAX toggle — return JSON */
    public function toggle()
    {
        if (!session()->get('isLoggedIn')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Login diperlukan']);
        }

        $productId = (int) $this->request->getPost('product_id');
        $userId    = (int) session()->get('user_id');

        $added = $this->wishlistModel->toggle($userId, $productId);
        $count = $this->wishlistModel->countByUser($userId);

        return $this->response->setJSON([
            'success' => true,
            'added'   => $added,
            'count'   => $count,
            'message' => $added ? 'Ditambahkan ke wishlist' : 'Dihapus dari wishlist',
        ]);
    }
}
