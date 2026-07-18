<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ContactModel;

class Message extends BaseController
{
    protected ContactModel $contactModel;

    public function __construct()
    {
        $this->contactModel = new ContactModel();
    }

    /**
     * Daftar semua pesan masuk dari pelanggan
     */
    public function index()
    {
        $search    = $this->request->getGet('search') ?? '';
        $filterRead = $this->request->getGet('read') ?? '';

        $builder = $this->contactModel;

        if ($search) {
            $builder = $builder->groupStart()
                ->like('name', $search)
                ->orLike('email', $search)
                ->orLike('subject', $search)
                ->orLike('message', $search)
                ->groupEnd();
        }

        if ($filterRead !== '') {
            $builder = $builder->where('is_read', (int) $filterRead);
        }

        $messages   = $builder->orderBy('created_at', 'DESC')->paginate(10, 'messages');
        $pager      = $this->contactModel->pager;
        $unreadCount = (new ContactModel())->where('is_read', 0)->countAllResults();

        return view('admin/messages/index', [
            'title'       => 'Pesan Masuk',
            'messages'    => $messages,
            'pager'       => $pager,
            'search'      => $search,
            'filterRead'  => $filterRead,
            'unreadCount' => $unreadCount,
        ]);
    }

    /**
     * Detail pesan & tandai sudah dibaca
     */
    public function detail(int $id)
    {
        $msg = $this->contactModel->find($id);
        if (!$msg) {
            return redirect()->to('/admin/messages')->with('error', 'Pesan tidak ditemukan.');
        }

        // Tandai sudah dibaca
        if (!$msg['is_read']) {
            $this->contactModel->update($id, ['is_read' => 1]);
            $msg['is_read'] = 1;
        }

        $unreadCount = (new ContactModel())->where('is_read', 0)->countAllResults();

        return view('admin/messages/detail', [
            'title'       => 'Detail Pesan',
            'msg'         => $msg,
            'unreadCount' => $unreadCount,
        ]);
    }

    /**
     * Tandai belum dibaca
     */
    public function markUnread(int $id)
    {
        $this->contactModel->update($id, ['is_read' => 0]);
        return redirect()->to('/admin/messages')->with('success', 'Pesan ditandai belum dibaca.');
    }

    /**
     * Hapus pesan
     */
    public function delete(int $id)
    {
        $this->contactModel->delete($id);
        return redirect()->to('/admin/messages')->with('success', 'Pesan berhasil dihapus.');
    }
}
