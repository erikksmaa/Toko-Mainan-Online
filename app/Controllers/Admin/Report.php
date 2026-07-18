<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderModel;
use App\Models\OrderItemModel;

class Report extends BaseController
{
    public function index()
    {
        $orderModel = new OrderModel();

        $startDate = $this->request->getGet('start_date') ?? date('Y-m-01');
        $endDate   = $this->request->getGet('end_date') ?? date('Y-m-d');

        // Total revenue across ALL matching orders (not just current page)
        $totalRevenue = (new OrderModel())
            ->selectSum('total_amount')
            ->whereIn('status', ['paid', 'shipped', 'completed'])
            ->where('DATE(created_at) >=', $startDate)
            ->where('DATE(created_at) <=', $endDate)
            ->first()['total_amount'] ?? 0;

        // Total count for stats
        $totalCount = (new OrderModel())
            ->whereIn('status', ['paid', 'shipped', 'completed'])
            ->where('DATE(created_at) >=', $startDate)
            ->where('DATE(created_at) <=', $endDate)
            ->countAllResults();

        $orders = $orderModel->select('orders.*, users.name as user_name')
                             ->join('users', 'users.id = orders.user_id', 'left')
                             ->whereIn('orders.status', ['paid', 'shipped', 'completed'])
                             ->where('DATE(orders.created_at) >=', $startDate)
                             ->where('DATE(orders.created_at) <=', $endDate)
                             ->orderBy('orders.created_at', 'DESC')
                             ->paginate(10, 'reports');

        $data = [
            'title'        => 'Laporan Penjualan - Omah Nini',
            'orders'       => $orders,
            'pager'        => $orderModel->pager,
            'totalRevenue' => $totalRevenue,
            'totalCount'   => $totalCount,
            'startDate'    => $startDate,
            'endDate'      => $endDate,
        ];

        return view('admin/reports/index', $data);
    }
}
