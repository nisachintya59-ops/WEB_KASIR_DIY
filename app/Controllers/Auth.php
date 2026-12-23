<?php

namespace App\Controllers;

use App\Models\PenggunaModel;

class Auth extends BaseController
{
    protected PenggunaModel $penggunaModel;

    public function __construct()
    {
        $this->penggunaModel = new PenggunaModel();
        helper(['form', 'url']);
    }

    public function index()
    {
        if (session()->get('logged_in') === true) {
            return redirect()->to(site_url('dashboard'));
        }

        return view('auth/login', [
            'title' => 'Masuk | WEB KASIR MR.DIY',
        ]);
    }

    public function attempt()
    {
        $rules = [
            'username' => 'required|min_length[3]|max_length[50]',
            'password' => 'required|min_length[1]|max_length[255]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to(site_url('login'))
                ->withInput()
                ->with('validation', $this->validator->getErrors());
        }

        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');

        $user = $this->penggunaModel->where('username', $username)->first();

        $isValid = is_array($user)
            && (int) ($user['status'] ?? 0) === 1
            && in_array($user['role'] ?? '', ['admin', 'kasir'], true)
            && password_verify($password, (string) ($user['password_hash'] ?? ''));

        if (! $isValid) {
            return redirect()->to(site_url('login'))
                ->withInput()
                ->with('error', 'Username atau password salah, atau akun sedang tidak aktif.');
        }

        // Ganti session ID setelah autentikasi untuk mencegah session fixation.
        session()->regenerate(true);
        session()->set([
            'logged_in'    => true,
            'id_pengguna'  => (int) $user['id_pengguna'],
            'username'     => (string) $user['username'],
            'nama_pengguna'=> (string) $user['nama_pengguna'],
            'role'         => (string) $user['role'],
        ]);

        return redirect()->to(site_url('dashboard'));
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to(site_url('login'))
            ->with('success', 'Kamu berhasil keluar dari aplikasi.');
    }
}
