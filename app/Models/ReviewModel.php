<?php

namespace App\Models;

use CodeIgniter\Model;

class ReviewModel extends Model
{
    protected $table         = 'reviews';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['user_id', 'product_id', 'order_id', 'rating', 'comment', 'is_approved'];

    /** Ambil review produk (approved) + info user */
    public function getByProduct(int $productId): array
    {
        return $this->select('reviews.*, users.name as reviewer_name')
                    ->join('users', 'users.id = reviews.user_id')
                    ->where('reviews.product_id', $productId)
                    ->where('reviews.is_approved', 1)
                    ->orderBy('reviews.created_at', 'DESC')
                    ->findAll();
    }

    /** Rata-rata rating produk */
    public function avgRating(int $productId): float
    {
        $row = $this->selectAvg('rating', 'avg')->where('product_id', $productId)->where('is_approved', 1)->first();
        return round((float)($row['avg'] ?? 0), 1);
    }

    /** Jumlah review produk */
    public function countByProduct(int $productId): int
    {
        return $this->where('product_id', $productId)->where('is_approved', 1)->countAllResults();
    }

    /** Cek apakah user sudah review order+produk ini */
    public function hasReviewed(int $userId, int $orderId, int $productId): bool
    {
        return (bool) $this->where('user_id', $userId)->where('order_id', $orderId)->where('product_id', $productId)->first();
    }

    /** Semua review untuk admin */
    public function getAllWithInfo(): array
    {
        return $this->select('reviews.*, users.name as reviewer_name, products.name as product_name')
                    ->join('users', 'users.id = reviews.user_id')
                    ->join('products', 'products.id = reviews.product_id')
                    ->orderBy('reviews.created_at', 'DESC')
                    ->findAll();
    }
}
