<?php

namespace App\Models;

use CodeIgniter\Model;

class TestimonialModel extends Model
{
    protected $table            = 'testimonials';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;

    protected $allowedFields = [
        'user_id', 'order_id', 'name', 'message', 'rating', 'is_published',
    ];

    // Skip model-level validation on update() to allow partial updates
    // like approve/reject which only change is_published.
    protected $skipValidation = true;

    // Hanya tampilkan yang sudah di-approve (is_published = 1)
    public function getPublished()
    {
        return $this->where('is_published', 1)
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }

    // Semua testimoni menunggu approve (is_published = 0)
    public function getPending()
    {
        return $this->where('is_published', 0)
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }

    // Semua testimoni untuk admin (dengan pagination)
    public function getAll()
    {
        return $this->orderBy('created_at', 'DESC')->findAll();
    }

    // Cek apakah user sudah pernah submit testimoni
    public function hasSubmitted(int $userId): bool
    {
        return $this->where('user_id', $userId)->countAllResults() > 0;
    }

    // Approve / publish testimoni
    public function approve(int $id): bool
    {
        return $this->update($id, [
            'is_published' => 1,
            'updated_at'   => date('Y-m-d H:i:s'),
        ]);
    }

    // Reject / unpublish testimoni
    public function reject(int $id): bool
    {
        return $this->update($id, [
            'is_published' => 0,
            'updated_at'   => date('Y-m-d H:i:s'),
        ]);
    }
}
