<?php

namespace App\Controllers;

use App\Models\PenggunaModel;

class Profil extends BaseController
{
    public function index(): string
    {
        $user = (new PenggunaModel())->find((int) session()->get('id_pengguna'));
        return $this->page('profil/index', [
            'title' => 'Profil Akun | WEB KASIR MR.DIY',
            'account' => $user,
        ]);
    }

    public function update()
    {
        $userModel = new PenggunaModel();
        $user = $userModel->find((int) session()->get('id_pengguna'));
        if (! $user) {
            session()->destroy();
            return redirect()->to(site_url('login'));
        }
        $current = (string) $this->request->getPost('password_lama');
        $new = (string) $this->request->getPost('password_baru');
        $confirm = (string) $this->request->getPost('konfirmasi_password');
        if (! password_verify($current, (string) $user['password_hash'])) {
            return redirect()->back()->with('error', 'Password saat ini tidak sesuai.');
        }
        if (strlen($new) < 8 || strlen($new) > 100) {
            return redirect()->back()->with('error', 'Password baru harus terdiri dari 8 sampai 100 karakter.');
        }
        if ($new !== $confirm) {
            return redirect()->back()->with('error', 'Konfirmasi password baru tidak sama.');
        }
        $userModel->update((int) $user['id_pengguna'], ['password_hash' => password_hash($new, PASSWORD_DEFAULT)]);
        session()->regenerate(true);
        return redirect()->to(site_url('profil'))->with('success', 'Password berhasil diperbarui.');
    }
}
