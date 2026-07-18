<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\NotificationModel;

class NotificationController extends BaseController
{
    protected $notifModel;

    public function __construct()
    {
        $this->notifModel = new NotificationModel();
    }

    /** AJAX — ambil notifikasi + jumlah unread */
    public function fetch()
    {
        if (!session()->get('isLoggedIn')) {
            return $this->response->setJSON(['unread' => 0, 'items' => []]);
        }

        $userId  = (int) session()->get('user_id');
        $items   = $this->notifModel->getByUser($userId, 15);
        $unread  = $this->notifModel->countUnread($userId);

        return $this->response->setJSON(['unread' => $unread, 'items' => $items]);
    }

    /** AJAX — tandai semua sudah dibaca */
    public function readAll()
    {
        if (!session()->get('isLoggedIn')) {
            return $this->response->setJSON(['success' => false]);
        }

        $this->notifModel->markAllRead((int) session()->get('user_id'));
        return $this->response->setJSON(['success' => true]);
    }
}
