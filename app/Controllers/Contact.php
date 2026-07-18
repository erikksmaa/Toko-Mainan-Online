<?php

namespace App\Controllers;

use App\Models\ContactModel;

class Contact extends BaseController
{
    public function index()
    {
        return view('frontend/contact', [
            'title' => 'Kontak Kami - Omah Nini',
        ]);
    }

    public function send()
    {
        $rules = [
            'name'    => 'required|min_length[3]|max_length[100]',
            'email'   => 'required|valid_email',
            'phone'   => 'permit_empty|max_length[20]',
            'subject' => 'permit_empty|max_length[200]',
            'message' => 'required|min_length[10]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $contactModel = new ContactModel();
        $contactModel->save([
            'name'    => $this->request->getPost('name'),
            'email'   => $this->request->getPost('email'),
            'phone'   => $this->request->getPost('phone'),
            'subject' => $this->request->getPost('subject'),
            'message' => $this->request->getPost('message'),
            'is_read' => 0,
        ]);

        return redirect()->to('/kontak')->with('success', 'Pesan berhasil dikirim! Kami akan segera menghubungi Anda.');
    }
}
