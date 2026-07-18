<?php

namespace App\Models;

use CodeIgniter\Model;

class NotificationModel extends Model
{
    protected $table         = 'notifications';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['user_id', 'type', 'title', 'message', 'link', 'is_read', 'created_at'];

    /** Ambil notifikasi user terbaru */
    public function getByUser(int $userId, int $limit = 20): array
    {
        return $this->where('user_id', $userId)
                    ->orderBy('created_at', 'DESC')
                    ->limit($limit)
                    ->findAll();
    }

    /** Jumlah yang belum dibaca */
    public function countUnread(int $userId): int
    {
        return $this->where('user_id', $userId)->where('is_read', 0)->countAllResults();
    }

    /** Tandai semua sudah dibaca */
    public function markAllRead(int $userId): void
    {
        $this->where('user_id', $userId)->set('is_read', 1)->update();
    }

    /** Buat notifikasi baru */
    public function push(int $userId, string $type, string $title, string $message = '', string $link = ''): void
    {
        $this->insert([
            'user_id'    => $userId,
            'type'       => $type,
            'title'      => $title,
            'message'    => $message,
            'link'       => $link,
            'is_read'    => 0,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }
}
