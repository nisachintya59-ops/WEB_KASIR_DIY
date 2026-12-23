<?php

namespace App\Controllers;

use App\Models\BarangModel;
use App\Models\KategoriModel;
use Config\Database;
use Throwable;

class Barang extends BaseController
{
    private BarangModel $barang;
    private KategoriModel $kategori;

    public function __construct()
    {
        $this->barang = new BarangModel();
        $this->kategori = new KategoriModel();
    }

    public function index(): string
    {
        $keyword = trim((string) $this->request->getGet('q'));
        $builder = Database::connect()->table('barang b')
            ->select('b.*, k.nama_kategori')
            ->join('kategori k', 'k.id_kategori = b.id_kategori');
        if ($keyword !== '') {
            $builder->groupStart()->like('b.kode_barang', $keyword)->orLike('b.nama_barang', $keyword)->orLike('k.nama_kategori', $keyword)->groupEnd();
        }
        $rows = $builder->orderBy('b.nama_barang', 'ASC')->get()->getResultArray();

        return $this->page('barang/index', [
            'title' => 'Data Barang | WEB KASIR MR.DIY',
            'barang' => $rows,
            'keyword' => $keyword,
            'totalBarang' => count($rows),
        ]);
    }

    public function create(): string
    {
        return $this->page('barang/form', [
            'title' => 'Tambah Barang | WEB KASIR MR.DIY',
            'mode' => 'create',
            'item' => null,
            'categories' => $this->kategori->orderBy('nama_kategori', 'ASC')->findAll(),
        ]);
    }

    public function store()
    {
        $rules = [
            'nama_barang' => 'required|min_length[2]|max_length[150]',
            'id_kategori' => 'required|is_not_unique[kategori.id_kategori]',
            'harga' => 'required|numeric|greater_than_equal_to[0]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $code = trim((string) $this->request->getPost('kode_barang'));
        if ($code === '') {
            $code = $this->generateCode();
        }
        if (strlen($code) > 30 || $this->barang->find($code)) {
            return redirect()->back()->withInput()->with('error', 'Kode barang tidak valid atau sudah digunakan.');
        }

        $this->barang->insert([
            'kode_barang' => $code,
            'nama_barang' => trim((string) $this->request->getPost('nama_barang')),
            'id_kategori' => (string) $this->request->getPost('id_kategori'),
            'harga' => (float) $this->request->getPost('harga'),
        ]);

        return redirect()->to(site_url('barang'))->with('success', 'Barang berhasil ditambahkan.');
    }

    public function edit(string $code): string
    {
        $item = $this->barang->find($code);
        if (! $item) {
            return redirect()->to(site_url('barang'))->with('error', 'Barang tidak ditemukan.');
        }

        return $this->page('barang/form', [
            'title' => 'Ubah Barang | WEB KASIR MR.DIY',
            'mode' => 'edit',
            'item' => $item,
            'categories' => $this->kategori->orderBy('nama_kategori', 'ASC')->findAll(),
        ]);
    }

    public function update(string $code)
    {
        $item = $this->barang->find($code);
        if (! $item) {
            return redirect()->to(site_url('barang'))->with('error', 'Barang tidak ditemukan.');
        }
        $rules = [
            'nama_barang' => 'required|min_length[2]|max_length[150]',
            'id_kategori' => 'required|is_not_unique[kategori.id_kategori]',
            'harga' => 'required|numeric|greater_than_equal_to[0]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->barang->update($code, [
            'nama_barang' => trim((string) $this->request->getPost('nama_barang')),
            'id_kategori' => (string) $this->request->getPost('id_kategori'),
            'harga' => (float) $this->request->getPost('harga'),
        ]);

        return redirect()->to(site_url('barang'))->with('success', 'Perubahan barang berhasil disimpan.');
    }

    public function delete(string $code)
    {
        try {
            $this->barang->delete($code);
            return redirect()->to(site_url('barang'))->with('success', 'Barang berhasil dihapus.');
        } catch (Throwable $e) {
            log_message('warning', 'Gagal menghapus barang ' . $code . ': ' . $e->getMessage());
            return redirect()->to(site_url('barang'))->with('error', 'Barang tidak dapat dihapus karena sudah digunakan dalam transaksi.');
        }
    }

    private function generateCode(): string
    {
        $db = Database::connect();
        $number = 1;
        do {
            $code = 'BRG-' . str_pad((string) $number, 5, '0', STR_PAD_LEFT);
            $exists = $db->table('barang')->where('kode_barang', $code)->countAllResults() > 0;
            $number++;
        } while ($exists && $number < 1000000);
        return $code;
    }
}
