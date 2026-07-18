<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderItemModel extends Model
{
    protected $table            = 'order_items';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = false;

    protected $allowedFields = [
        'order_id', 'product_id', 'product_name', 'variant', 'price', 'quantity', 'subtotal',
    ];

    /**
     * Get items for an order with product info
     */
    public function getByOrder($orderId)
    {
        return $this->select('order_items.*, products.image as product_image')
                    ->join('products', 'products.id = order_items.product_id', 'left')
                    ->where('order_items.order_id', $orderId)
                    ->findAll();
    }
}
