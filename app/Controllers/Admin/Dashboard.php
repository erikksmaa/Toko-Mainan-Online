<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\OrderModel;
use App\Models\UserModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $productModel = new ProductModel();
        $orderModel   = new OrderModel();
        $userModel    = new UserModel();
        $db           = \Config\Database::connect();

        // ---- Build last 7 days chart data (harian) ----
        $salesLabels = [];
        $salesData   = [];
        $dayNames    = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];

        for ($i = 6; $i >= 0; $i--) {
            $date  = date('Y-m-d', strtotime("-{$i} days"));
            $label = $dayNames[(int) date('w', strtotime($date))];
            $salesLabels[] = $label . ' ' . date('d/m', strtotime($date));

            $row = $db->table('orders')
                      ->selectSum('total_amount', 'daily_total')
                      ->whereIn('status', ['paid', 'shipped', 'completed'])
                      ->where('DATE(created_at)', $date)
                      ->get()->getRowArray();

            $salesData[] = (int) ($row['daily_total'] ?? 0);
        }

        // ---- Build last 12 months chart data (bulanan) ----
        $monthlyLabels = [];
        $monthlyData   = [];
        $monthNames    = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        for ($i = 11; $i >= 0; $i--) {
            $monthDate = date('Y-m', strtotime("-{$i} months"));
            $year      = date('Y', strtotime($monthDate . '-01'));
            $month     = date('n', strtotime($monthDate . '-01'));
            $monthlyLabels[] = $monthNames[$month - 1] . ' ' . date('y', strtotime($monthDate . '-01'));

            $row = $db->table('orders')
                      ->selectSum('total_amount', 'monthly_total')
                      ->whereIn('status', ['paid', 'shipped', 'completed'])
                      ->where('YEAR(created_at)', $year)
                      ->where('MONTH(created_at)', $month)
                      ->get()->getRowArray();

            $monthlyData[] = (int) ($row['monthly_total'] ?? 0);
        }

        // ---- Stok menipis (1-5) & stok habis (0) ----
        $lowStockProducts = $db->table('products')
            ->select('products.id, products.name, products.stock, products.image, categories.name as category_name')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->where('products.stock >', 0)
            ->where('products.stock <=', 5)
            ->orderBy('products.stock', 'ASC')
            ->limit(10)
            ->get()->getResultArray();

        $outOfStockProducts = $db->table('products')
            ->select('products.id, products.name, products.stock, products.image, categories.name as category_name')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->where('products.stock', 0)
            ->orderBy('products.name', 'ASC')
            ->limit(10)
            ->get()->getResultArray();

        // ---- Produk paling laku (top 5) ----
        $topSellingProducts = $db->table('order_items')
            ->select('order_items.product_id, order_items.product_name, products.image, products.price, SUM(order_items.quantity) as total_sold')
            ->join('orders', 'orders.id = order_items.order_id')
            ->join('products', 'products.id = order_items.product_id', 'left')
            ->whereIn('orders.status', ['paid', 'shipped', 'completed'])
            ->groupBy('order_items.product_id, order_items.product_name, products.image, products.price')
            ->orderBy('total_sold', 'DESC')
            ->limit(5)
            ->get()->getResultArray();

        // Get all status counts in one query for accurate dashboard sync
        $statusCounts = $orderModel->countByStatus();

        $data = [
            'title'            => 'Dashboard',
            'totalProducts'    => $productModel->countAll(),
            'totalOrders'      => $orderModel->countAll(),
            'totalCustomers'   => $userModel->where('role', 'customer')->countAllResults(),
            'pendingOrders'    => ($statusCounts['pending'] ?? 0) + ($statusCounts['cod_pending'] ?? 0),
            'waitingOrders'    => $statusCounts['waiting_verification'] ?? 0,
            'paidOrders'       => $statusCounts['paid'] ?? 0,
            'shippedOrders'    => $statusCounts['shipped'] ?? 0,
            'completedOrders'  => $statusCounts['completed'] ?? 0,
            'cancelledOrders'  => $statusCounts['cancelled'] ?? 0,
            'rejectedOrders'   => $statusCounts['rejected'] ?? 0,
            'statusCounts'     => $statusCounts,
            'recentOrders'     => $orderModel
                                    ->select('orders.*, users.name as user_name')
                                    ->join('users', 'users.id = orders.user_id', 'left')
                                    ->orderBy('orders.created_at', 'DESC')
                                    ->limit(7)
                                    ->findAll(),
            'totalRevenue'     => $orderModel
                                    ->whereIn('status', ['paid', 'shipped', 'completed'])
                                    ->selectSum('total_amount')
                                    ->first()['total_amount'] ?? 0,
            'salesChartLabels'   => $salesLabels,
            'salesChartData'     => $salesData,
            'monthlyChartLabels' => $monthlyLabels,
            'monthlyChartData'   => $monthlyData,
            'lowStockProducts'   => $lowStockProducts,
            'outOfStockProducts' => $outOfStockProducts,
            'topSellingProducts' => $topSellingProducts,
        ];

        return view('admin/dashboard', $data);
    }
}

