<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $role = (string) session()->get('role');
        $allowedRoles = $arguments ?? [];

        if (! in_array($role, $allowedRoles, true)) {
            return redirect()->to(site_url('dashboard'))
                ->with('error', 'Kamu tidak memiliki hak akses untuk halaman tersebut.');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Tidak ada proses setelah request.
    }
}
