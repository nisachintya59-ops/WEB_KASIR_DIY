<?php

namespace App\Controllers;

use Config\Database;
use Throwable;

class Kasir extends BaseController
{
    public function index(): string
    {
        $rows = Database::connect()->table('kasir k')
            ->select('k.id_kasir, k.nama_kasir, k.id_pengguna, p.username, p.status, p.created_at')
            ->join('pengguna p', 'p.id_pengguna = k.id_pengguna', 'left')
            ->orderBy('k.nama_kasir', 'ASC')->get()->getResultArray();
        return $this->page('kasir/index', [
            'title' => 'Data Kasir | WEB KASIR MR.DIY',
            'cashiers' => $rows,
        ]);
    }

    public function store()
    {
        $rules = [
            'nama_kasir' => 'required|min_length[2]|max_length[100]',
            'username' => 'required|min_length[3]|max_length[50]|is_unique[pengguna.username]',
            'password' => 'required|min_length[8]|max_length[100]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->to(site_url('kasir'))->withInput()->with('errors', $this->validator->getErrors());
        }

        $db = Database::connect();
        $db->transBegin();
        try {
            $now = date('Y-m-d H:i:s');
            $db->table('pengguna')->insert([
                'username' => trim((string) $this->request->getPost('username')),
                'password_hash' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
                'nama_pengguna' => trim((string) $this->request->getPost('nama_kasir')),
                'role' => 'kasir', 'status' => 1, 'created_at' => $now, 'updated_at' => $now,
            ]);
            $userId = (int) $db->insertID();
            $db->table('kasir')->insert([
                'id_kasir' => $this->generateCashierId($db),
                'nama_kasir' => trim((string) $this->request->getPost('nama_kasir')),
                'id_pengguna' => $userId,
                'created_at' => $now, 'updated_at' => $now,
            ]);
            if (! $db->transStatus()) {
                throw new \RuntimeException('Transaksi database gagal.');
            }
            $db->transCommit();
            return redirect()->to(site_url('kasir'))->with('success', 'Akun kasir berhasil dibuat.');
        } catch (Throwable $e) {
            $db->transRollback();
            log_message('error', 'Gagal membuat kasir: ' . $e->getMessage());
            return redirect()->to(site_url('kasir'))->withInput()->with('error', 'Akun kasir gagal dibuat. Periksa username dan koneksi database.');
        }
    }

    public function update(string $id)
    {
        $db = Database::connect();
        $cashier = $db->table('kasir')->where('id_kasir', $id)->get()->getRowArray();
        if (! $cashier) {
            return redirect()->to(site_url('kasir'))->with('error', 'Data kasir tidak ditemukan.');
        }
        $user = $db->table('pengguna')->where('id_pengguna', $cashier['id_pengguna'])->get()->getRowArray();
        if (! $user) {
            return redirect()->to(site_url('kasir'))->with('error', 'Akun pengguna kasir tidak ditemukan.');
        }
        $username = trim((string) $this->request->getPost('username'));
        $rules = ['nama_kasir' => 'required|min_length[2]|max_length[100]', 'username' => 'required|min_length[3]|max_length[50]'];
        if ($username !== $user['username']) {
            $rules['username'] .= '|is_unique[pengguna.username]';
        }
        if (! $this->validate($rules)) {
            return redirect()->to(site_url('kasir'))->withInput()->with('errors', $this->validator->getErrors());
        }
        $now = date('Y-m-d H:i:s');
        $db->transStart();
        $db->table('kasir')->where('id_kasir', $id)->update(['nama_kasir' => trim((string) $this->request->getPost('nama_kasir')), 'updated_at' => $now]);
        $db->table('pengguna')->where('id_pengguna', $cashier['id_pengguna'])->update([
            'nama_pengguna' => trim((string) $this->request->getPost('nama_kasir')),
            'username' => $username,
            'updated_at' => $now,
        ]);
        $db->transComplete();
        return redirect()->to(site_url('kasir'))->with('success', 'Data kasir berhasil diperbarui.');
    }

    public function toggleStatus(string $id)
    {
        $db = Database::connect();
        $cashier = $db->table('kasir')->where('id_kasir', $id)->get()->getRowArray();
        if (! $cashier || (int) $cashier['id_pengguna'] === (int) session()->get('id_pengguna')) {
            return redirect()->to(site_url('kasir'))->with('error', 'Data tidak dapat diubah.');
        }
        $user = $db->table('pengguna')->where('id_pengguna', $cashier['id_pengguna'])->get()->getRowArray();
        if (! $user) {
            return redirect()->to(site_url('kasir'))->with('error', 'Akun pengguna tidak ditemukan.');
        }
        $status = (int) $user['status'] === 1 ? 0 : 1;
        $db->table('pengguna')->where('id_pengguna', $cashier['id_pengguna'])->update(['status' => $status, 'updated_at' => date('Y-m-d H:i:s')]);
        return redirect()->to(site_url('kasir'))->with('success', $status === 1 ? 'Akun kasir diaktifkan.' : 'Akun kasir dinonaktifkan.');
    }

    private function generateCashierId($db): string
    {
        $number = 1;
        do {
            $id = 'KSR-' . str_pad((string) $number, 4, '0', STR_PAD_LEFT);
            $exists = $db->table('kasir')->where('id_kasir', $id)->countAllResults() > 0;
            $number++;
        } while ($exists && $number < 100000);
        return $id;
    }
}
