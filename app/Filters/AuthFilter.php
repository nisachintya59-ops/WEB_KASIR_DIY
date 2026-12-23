<?php

namespace App\Filters;

use App\Models\PenggunaModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Throwable;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $userId = (int) session()->get('id_pengguna');
        if (session()->get('logged_in') !== true || $userId < 1) {
            session()->destroy();
            return redirect()->to(site_url('login'))->with('error', 'Silakan masuk terlebih dahulu.');
        }

        try {
            $user = (new PenggunaModel())->find($userId);
            if (! $user || (int) $user['status'] !== 1) {
                session()->destroy();
                return redirect()->to(site_url('login'))->with('error', 'Akun sudah tidak aktif. Hubungi administrator.');
            }
        } catch (Throwable $e) {
            log_message('error', 'Validasi sesi gagal: ' . $e->getMessage());
            return redirect()->to(site_url('login'))->with('error', 'Sistem tidak dapat memeriksa akun. Periksa koneksi database.');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Tidak ada proses setelah request.
    }
}
