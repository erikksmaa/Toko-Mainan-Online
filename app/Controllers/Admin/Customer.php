<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Customer extends BaseController
{
    public function index()
    {
        $userModel = new UserModel();
        $search    = $this->request->getGet('search') ?? '';

        $query = $userModel->select('users.*, 
                                    (SELECT COUNT(id) FROM orders WHERE user_id = users.id AND status NOT IN ("cancelled", "rejected")) as total_orders,
                                    (SELECT SUM(total_amount) FROM orders WHERE user_id = users.id AND status = "completed") as total_spent')
                           ->where('role', 'customer')
                           ->orderBy('created_at', 'DESC');
        if ($search) {
            $query->groupStart()
                  ->like('name', $search)
                  ->orLike('email', $search)
                  ->orLike('phone', $search)
                  ->groupEnd();
        }

        $customers = $query->paginate(10, 'customers');

        $data = [
            'title'     => 'Manajemen Pelanggan - Omah Nini',
            'customers' => $customers,
            'pager'     => $userModel->pager,
            'search'    => $search,
        ];

        return view('admin/customers/index', $data);
    }

}
