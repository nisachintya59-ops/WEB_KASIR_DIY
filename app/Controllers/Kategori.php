<?php

namespace App\Controllers;

use App\Models\KategoriModel;
use Config\Database;
use Throwable;

class Kategori extends BaseController
{
    private KategoriModel $kategori;

    public function __construct()
    {
        $this->kategori = new KategoriModel();
    }

    public function index(): string
    {
        $rows = Database::connect()->table('kategori k')
            ->select('k.*, COUNT(b.kode_barang) AS jumlah_barang')
            ->join('barang b', 'b.id_kategori = k.id_kategori', 'left')
            ->groupBy('k.id_kategori')->orderBy('k.nama_kategori', 'ASC')->get()->getResultArray();
        return $this->page('kategori/index', [
            'title' => 'Kategori Barang | WEB KASIR MR.DIY',
            'categories' => $rows,
        ]);
    }

    public function store()
    {
        if (! $this->validate(['nama_kategori' => 'required|min_length[2]|max_length[100]'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $name = trim((string) $this->request->getPost('nama_kategori'));
        if ($this->kategori->where('nama_kategori', $name)->first()) {
            return redirect()->to(site_url('kategori'))->with('error', 'Nama kategori sudah terdaftar.');
        }
        $this->kategori->insert(['id_kategori' => $this->generateId(), 'nama_kategori' => $name]);
        return redirect()->to(site_url('kategori'))->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function update(string $id)
    {
        $item = $this->kategori->find($id);
        if (! $item) {
            return redirect()->to(site_url('kategori'))->with('error', 'Kategori tidak ditemukan.');
        }
        if (! $this->validate(['nama_kategori' => 'required|min_length[2]|max_length[100]'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $name = trim((string) $this->request->getPost('nama_kategori'));
        $duplicate = $this->kategori->where('nama_kategori', $name)->first();
        if ($duplicate && $duplicate['id_kategori'] !== $id) {
            return redirect()->to(site_url('kategori'))->with('error', 'Nama kategori sudah digunakan.');
        }
        $this->kategori->update($id, ['nama_kategori' => $name]);
        return redirect()->to(site_url('kategori'))->with('success', 'Kategori berhasil diperbarui.');
    }

    public function delete(string $id)
    {
        try {
            $this->kategori->delete($id);
            return redirect()->to(site_url('kategori'))->with('success', 'Kategori berhasil dihapus.');
        } catch (Throwable $e) {
            log_message('warning', 'Gagal menghapus kategori ' . $id . ': ' . $e->getMessage());
            return redirect()->to(site_url('kategori'))->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh barang.');
        }
    }

    private function generateId(): string
    {
        $number = 1;
        do {
            $id = 'K' . str_pad((string) $number, 3, '0', STR_PAD_LEFT);
            $exists = $this->kategori->find($id) !== null;
            $number++;
        } while ($exists && $number < 10000);
        return $id;
    }
}
