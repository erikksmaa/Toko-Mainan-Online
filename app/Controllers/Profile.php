<?php

namespace App\Controllers;

use App\Models\UserModel;

class Profile extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $user = $this->userModel->find(session()->get('user_id'));

        if (!$user) {
            return redirect()->to('/auth/login');
        }

        return view('frontend/profile', [
            'title' => 'Profil Saya - Omah Nini',
            'user'  => $user,
        ]);
    }

    public function update()
    {
        $userId = session()->get('user_id');
        $user   = $this->userModel->find($userId);

        if (!$user) {
            return redirect()->to('/auth/login');
        }

        $rules = [
            'name'  => 'required|min_length[3]|max_length[100]',
            'phone' => 'required|min_length[10]|max_length[20]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('swal_errors', $this->validator->getErrors());
        }

        $this->userModel->update($userId, [
            'name'    => $this->request->getPost('name'),
            'phone'   => $this->request->getPost('phone'),
            'address' => $this->request->getPost('address'),
            'lat'     => $this->request->getPost('lat') ?: null,
            'lng'     => $this->request->getPost('lng') ?: null,
        ]);

        // Update session name
        session()->set('user_name', $this->request->getPost('name'));

        return redirect()->to('/profile')->with('swal_success', 'Profil berhasil diperbarui!');
    }

    /**
     * AJAX – Simpan koordinat dari peta
     * POST /profile/save-location
     */
    public function saveLocation()
    {
        $userId = session()->get('user_id');
        if (!$userId) {
            return $this->response->setJSON(['ok' => false, 'msg' => 'Unauthorized'])->setStatusCode(401);
        }

        $lat     = (float) $this->request->getPost('lat');
        $lng     = (float) $this->request->getPost('lng');
        $address = $this->request->getPost('address') ?? '';

        if (!$lat || !$lng) {
            return $this->response->setJSON(['ok' => false, 'msg' => 'Koordinat tidak valid.']);
        }

        $this->userModel->update($userId, [
            'lat'     => $lat,
            'lng'     => $lng,
            'address' => $address,
        ]);

        return $this->response->setJSON(['ok' => true, 'msg' => 'Lokasi berhasil disimpan!']);
    }

    public function updatePassword()
    {
        $userId = session()->get('user_id');
        $user   = $this->userModel->find($userId);

        if (!$user) {
            return redirect()->to('/auth/login');
        }

        // Validate
        $rules = [
            'old_password'     => 'required',
            'new_password'     => 'required|min_length[6]',
            'confirm_password' => 'required|matches[new_password]',
        ];

        $messages = [
            'old_password'     => ['required' => 'Password lama wajib diisi.'],
            'new_password'     => ['required' => 'Password baru wajib diisi.', 'min_length' => 'Password baru minimal 6 karakter.'],
            'confirm_password' => ['required' => 'Konfirmasi password wajib diisi.', 'matches' => 'Konfirmasi password tidak cocok dengan password baru.'],
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('swal_errors', $this->validator->getErrors());
        }

        // Cek password lama
        if (!password_verify($this->request->getPost('old_password'), $user['password'])) {
            return redirect()->back()->with('swal_error', 'Password lama yang Anda masukkan salah.');
        }

        $this->userModel->update($userId, [
            'password' => password_hash($this->request->getPost('new_password'), PASSWORD_DEFAULT),
        ]);

        return redirect()->to('/profile')->with('swal_success', 'Password berhasil diperbarui!');
    }
}
