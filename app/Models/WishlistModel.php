<?php

namespace App\Models;

use CodeIgniter\Model;

class WishlistModel extends Model
{
    protected $table         = 'wishlists';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['user_id', 'product_id', 'created_at'];

    /** Ambil wishlist user dengan info produk */
    public function getByUser(int $userId): array
    {
        return $this->select('wishlists.*, products.name, products.slug, products.image, products.price, products.stock, products.variants, categories.name as category_name')
                    ->join('products', 'products.id = wishlists.product_id')
                    ->join('categories', 'categories.id = products.category_id', 'left')
                    ->where('wishlists.user_id', $userId)
                    ->orderBy('wishlists.created_at', 'DESC')
                    ->findAll();
    }

    /** Cek apakah produk sudah di-wishlist */
    public function isWishlisted(int $userId, int $productId): bool
    {
        return (bool) $this->where('user_id', $userId)->where('product_id', $productId)->first();
    }

    /** Toggle wishlist — return true jika ditambah, false jika dihapus */
    public function toggle(int $userId, int $productId): bool
    {
        $existing = $this->where('user_id', $userId)->where('product_id', $productId)->first();
        if ($existing) {
            $this->delete($existing['id']);
            return false;
        }
        $this->insert(['user_id' => $userId, 'product_id' => $productId, 'created_at' => date('Y-m-d H:i:s')]);
        return true;
    }

    /** Jumlah wishlist user */
    public function countByUser(int $userId): int
    {
        return $this->where('user_id', $userId)->countAllResults();
    }
}
