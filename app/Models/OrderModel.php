<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table            = 'orders';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;

    protected $allowedFields = [
        // Core
        'user_id', 'order_number',
        // Amounts
        'total_amount', 'subtotal_amount', 'ongkir', 'biaya_admin',
        // Shipping info
        'shipping_name', 'shipping_phone', 'shipping_address',
        'shipping_courier', 'shipping_service', 'shipping_cost',
        // Payment
        'payment_method', 'payment_channel', 'payment_receipt',
        // Tracking
        'tracking_number',
        // Status & notes
        'status', 'notes',
        // Timestamps & refund
        'refund_amount', 'paid_at', 'shipped_at', 'completed_at', 'cancelled_at',
    ];

    // ─── Allowed status transitions ──────────────────────────────────────────

    /**
     * Semua status yang valid
     */
    public const STATUSES = [
        'pending',
        'waiting_verification',
        'paid',
        'shipped',
        'completed',
        'cancelled',
        'rejected',
        'cod_pending',
    ];

    /**
     * Label status untuk tampilan
     */
    public const STATUS_LABELS = [
        'pending'              => 'Menunggu Pembayaran',
        'waiting_verification' => 'Menunggu Verifikasi',
        'paid'                 => 'Pembayaran Diterima',
        'shipped'              => 'Sedang Dikirim',
        'completed'            => 'Selesai',
        'cancelled'            => 'Dibatalkan',
        'rejected'             => 'Pembayaran Ditolak',
        'cod_pending'          => 'COD - Menunggu Pengiriman',
    ];

    /**
     * Kelas badge status untuk admin view
     */
    public const STATUS_BADGE_CLASSES = [
        'pending'              => 'warning',
        'waiting_verification' => 'info',
        'paid'                 => 'success',
        'shipped'              => 'primary',
        'completed'            => 'dark',
        'cancelled'            => 'danger',
        'rejected'             => 'danger',
        'cod_pending'          => 'secondary',
    ];

    // ─── Query Methods ────────────────────────────────────────────────────────

    /**
     * Generate unique order number
     */
    public function generateOrderNumber(): string
    {
        return 'ON-' . date('Ymd') . '-' . strtoupper(substr(md5(uniqid()), 0, 6));
    }

    /**
     * Get all orders with user info (untuk admin)
     */
    public function getOrdersWithUser(): array
    {
        return $this->select('orders.*, users.name as user_name, users.email as user_email')
                    ->join('users', 'users.id = orders.user_id', 'left')
                    ->orderBy('orders.created_at', 'DESC')
                    ->findAll();
    }

    /**
     * Get orders by user ID (untuk frontend)
     */
    public function getByUser(int $userId): array
    {
        return $this->select('orders.*, (SELECT COUNT(*) FROM order_items WHERE order_items.order_id = orders.id) as items_count')
                    ->where('user_id', $userId)
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }

    /**
     * Get single order dengan user info (untuk admin detail)
     */
    public function getOrderWithUser(int $orderId): ?array
    {
        return $this->select('orders.*, users.name as user_name, users.email as user_email, users.phone as user_phone')
                    ->join('users', 'users.id = orders.user_id', 'left')
                    ->where('orders.id', $orderId)
                    ->first();
    }

    /**
     * Get orders yang butuh verifikasi pembayaran
     */
    public function getPendingVerification(): array
    {
        return $this->select('orders.*, users.name as user_name')
                    ->join('users', 'users.id = orders.user_id', 'left')
                    ->where('orders.status', 'waiting_verification')
                    ->orderBy('orders.created_at', 'ASC')
                    ->findAll();
    }

    /**
     * Count orders per status (untuk dashboard)
     */
    public function countByStatus(): array
    {
        $results = $this->select('status, COUNT(*) as total')
                        ->groupBy('status')
                        ->findAll();

        $counts = [];
        foreach ($results as $row) {
            $counts[$row['status']] = (int) $row['total'];
        }
        return $counts;
    }
}
