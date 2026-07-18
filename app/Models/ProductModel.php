<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table            = 'products';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;

    protected $allowedFields = [
        'category_id', 'name', 'slug', 'description', 'price', 'stock', 'image', 'is_featured', 'variants',
    ];

    protected $validationRules = [
        'name'        => 'required|min_length[3]|max_length[200]',
        'category_id' => 'required|integer',
        'price'       => 'required|numeric',
        'stock'       => 'required|integer',
    ];

    // Skip model-level validation on update() calls.
    // Controllers handle their own validation; these rules block
    // partial updates like stock adjustments during checkout/cancellation.
    protected $skipValidation = true;

    /**
     * Get products with category name joined
     */
    public function getProductsWithCategory($limit = null, $offset = 0)
    {
        $builder = $this->select('products.*, categories.name as category_name')
                        ->join('categories', 'categories.id = products.category_id', 'left');

        if ($limit) {
            $builder->limit($limit, $offset);
        }

        return $builder->orderBy('products.created_at', 'DESC')->findAll();
    }

    /**
     * Get featured products
     */
    public function getFeaturedProducts($limit = 8)
    {
        return $this->select('products.*, categories.name as category_name')
                    ->join('categories', 'categories.id = products.category_id', 'left')
                    ->where('products.is_featured', 1)
                    ->orderBy('products.created_at', 'DESC')
                    ->limit($limit)
                    ->findAll();
    }

    /**
     * Filter products by category and price
     */
    public function filterProducts($categoryId = null, $minPrice = null, $maxPrice = null, $search = null)
    {
        $builder = $this->select('products.*, categories.name as category_name')
                        ->join('categories', 'categories.id = products.category_id', 'left');

        if ($categoryId) {
            $builder->where('products.category_id', $categoryId);
        }
        if ($minPrice !== null && $minPrice !== '') {
            $builder->where('products.price >=', $minPrice);
        }
        if ($maxPrice !== null && $maxPrice !== '') {
            $builder->where('products.price <=', $maxPrice);
        }
        if ($search) {
            $builder->groupStart()
                    ->like('products.name', $search)
                    ->orLike('products.description', $search)
                    ->groupEnd();
        }

        return $builder->orderBy('products.created_at', 'DESC');
    }
}
