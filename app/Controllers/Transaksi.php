<?php

namespace App\Controllers;

use Config\Database;
use Throwable;

class Transaksi extends BaseController
{
    private const METHODS = ['Tunai', 'Kartu Debit', 'Kartu Kredit', 'QRIS', 'Transfer'];

    public function index(): string
    {
        $db = Database::connect();
        $from = $this->safeDate((string) $this->request->getGet('dari'), date('Y-m-01'));
        $to = $this->safeDate((string) $this->request->getGet('sampai'), date('Y-m-d'));
        if ($from > $to) {
            [$from, $to] = [$to, $from];
        }
        $builder = $db->table('transaksi t')
            ->select('t.*, k.nama_kasir')
            ->join('kasir k', 'k.id_kasir = t.id_kasir')
            ->where('t.tanggal >=', $from . ' 00:00:00')
            ->where('t.tanggal <=', $to . ' 23:59:59');
        if (! $this->isAdmin()) {
            $cashier = $db->table('kasir')->where('id_pengguna', (int) session()->get('id_pengguna'))->get()->getRowArray();
            $builder->where('t.id_kasir', $cashier['id_kasir'] ?? '__none__');
        }
        $keyword = trim((string) $this->request->getGet('q'));
        if ($keyword !== '') {
            $builder->groupStart()->like('t.id_transaksi', $keyword)->orLike('k.nama_kasir', $keyword)->groupEnd();
        }
        $rows = $builder->orderBy('t.tanggal', 'DESC')->get()->getResultArray();
        $total = array_sum(array_map(static fn ($row) => (float) $row['total_belanja'], $rows));

        return $this->page('transaksi/index', [
            'title' => 'Riwayat Transaksi | WEB KASIR MR.DIY',
            'transactions' => $rows,
            'from' => $from,
            'to' => $to,
            'keyword' => $keyword,
            'total' => $total,
        ]);
    }

    public function create(): string
    {
        $db = Database::connect();
        $products = $db->table('barang b')->select('b.kode_barang, b.nama_barang, b.harga, k.nama_kategori')
            ->join('kategori k', 'k.id_kategori = b.id_kategori')->orderBy('b.nama_barang', 'ASC')->get()->getResultArray();
        $cashiers = [];
        $currentCashier = null;
        if ($this->isAdmin()) {
            $cashiers = $db->table('kasir k')->select('k.id_kasir, k.nama_kasir')
                ->join('pengguna p', 'p.id_pengguna = k.id_pengguna')->where('p.status', 1)
                ->orderBy('k.nama_kasir', 'ASC')->get()->getResultArray();
        } else {
            $currentCashier = $db->table('kasir')->where('id_pengguna', (int) session()->get('id_pengguna'))->get()->getRowArray();
        }

        return $this->page('transaksi/create', [
            'title' => 'Transaksi Baru | WEB KASIR MR.DIY',
            'products' => $products,
            'cashiers' => $cashiers,
            'currentCashier' => $currentCashier,
            'paymentMethods' => self::METHODS,
        ]);
    }

    public function store()
    {
        $rawCart = (string) $this->request->getPost('cart_json');
        $cart = json_decode($rawCart, true);
        if (! is_array($cart) || $cart === []) {
            return redirect()->to(site_url('transaksi/baru'))->with('error', 'Keranjang masih kosong. Tambahkan barang terlebih dahulu.');
        }

        $method = (string) $this->request->getPost('pembayaran');
        if (! in_array($method, self::METHODS, true)) {
            return redirect()->to(site_url('transaksi/baru'))->with('error', 'Metode pembayaran tidak valid.');
        }

        $db = Database::connect();
        $store = $db->table('toko')->orderBy('id_toko', 'ASC')->get(1)->getRowArray();
        if (! $store) {
            return redirect()->to(site_url('transaksi/baru'))->with('error', 'Profil toko belum tersedia. Hubungi admin untuk melengkapi data toko.');
        }

        if ($this->isAdmin()) {
            $cashierId = trim((string) $this->request->getPost('id_kasir'));
            $cashier = $db->table('kasir k')->select('k.*')->join('pengguna p', 'p.id_pengguna = k.id_pengguna')
                ->where('k.id_kasir', $cashierId)->where('p.status', 1)->get()->getRowArray();
        } else {
            $cashier = $db->table('kasir')->where('id_pengguna', (int) session()->get('id_pengguna'))->get()->getRowArray();
            $cashierId = (string) ($cashier['id_kasir'] ?? '');
        }
        if (! $cashier) {
            return redirect()->to(site_url('transaksi/baru'))->with('error', 'Profil kasir tidak tersedia atau akun tidak aktif.');
        }

        $normalized = [];
        foreach ($cart as $item) {
            if (! is_array($item)) {
                continue;
            }
            $code = trim((string) ($item['code'] ?? ''));
            $qty = filter_var($item['qty'] ?? null, FILTER_VALIDATE_INT);
            if ($code === '' || $qty === false || $qty < 1 || $qty > 999) {
                return redirect()->to(site_url('transaksi/baru'))->with('error', 'Data keranjang tidak valid. Silakan ulangi transaksi.');
            }
            $normalized[$code] = ($normalized[$code] ?? 0) + $qty;
            if ($normalized[$code] > 999) {
                return redirect()->to(site_url('transaksi/baru'))->with('error', 'Jumlah barang melebihi batas.');
            }
        }
        if ($normalized === []) {
            return redirect()->to(site_url('transaksi/baru'))->with('error', 'Keranjang tidak berisi barang yang valid.');
        }

        $productRows = $db->table('barang')->whereIn('kode_barang', array_keys($normalized))->get()->getResultArray();
        $productMap = [];
        foreach ($productRows as $product) {
            $productMap[$product['kode_barang']] = $product;
        }
        if (count($productMap) !== count($normalized)) {
            return redirect()->to(site_url('transaksi/baru'))->with('error', 'Satu atau beberapa barang tidak ditemukan. Muat ulang halaman dan coba kembali.');
        }

        $details = [];
        $totalItems = 0;
        $grandTotal = 0.0;
        foreach ($normalized as $code => $qty) {
            $product = $productMap[$code];
            $price = (float) $product['harga'];
            $subtotal = $price * $qty;
            $totalItems += $qty;
            $grandTotal += $subtotal;
            $details[] = [
                'kode_barang' => $code,
                'qty' => $qty,
                'harga_satuan' => $price,
                'subtotal' => $subtotal,
            ];
        }

        $cashRaw = trim((string) $this->request->getPost('cash'));
        $cashInput = is_numeric($cashRaw) ? (float) $cashRaw : 0.0;
        if ($method === 'Tunai') {
            if ($cashInput < $grandTotal) {
                return redirect()->to(site_url('transaksi/baru'))->with('error', 'Uang yang diterima belum mencukupi total belanja.');
            }
            $cash = $cashInput;
            $change = $cash - $grandTotal;
        } else {
            $cash = $grandTotal;
            $change = 0;
        }

        $transactionId = 'TRX-' . date('Ymd-His') . '-' . strtoupper(bin2hex(random_bytes(4)));
        $now = date('Y-m-d H:i:s');
        $db->transBegin();
        try {
            $db->table('transaksi')->insert([
                'id_transaksi' => $transactionId,
                'tanggal' => $now,
                'id_toko' => $store['id_toko'],
                'id_kasir' => $cashierId,
                'total_item' => $totalItems,
                'total_belanja' => $grandTotal,
                'pembayaran' => $method,
                'cash' => $cash,
                'kembalian' => $change,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            foreach ($details as &$detail) {
                $detail['id_transaksi'] = $transactionId;
                $detail['created_at'] = $now;
                $detail['updated_at'] = $now;
            }
            unset($detail);
            $db->table('detail_transaksi')->insertBatch($details);
            if (! $db->transStatus()) {
                throw new \RuntimeException('Penyimpanan transaksi tidak berhasil.');
            }
            $db->transCommit();
            return redirect()->to(site_url('transaksi/' . $transactionId . '/struk'))->with('success', 'Transaksi berhasil disimpan.');
        } catch (Throwable $e) {
            $db->transRollback();
            log_message('error', 'Transaksi gagal disimpan: ' . $e->getMessage());
            return redirect()->to(site_url('transaksi/baru'))->with('error', 'Transaksi gagal disimpan. Silakan periksa database dan coba kembali.');
        }
    }

    public function show(string $id): string
    {
        $data = $this->getTransaction($id);
        if (! $data) {
            return redirect()->to(site_url('transaksi'))->with('error', 'Transaksi tidak ditemukan atau bukan milik akun ini.');
        }
        return $this->page('transaksi/show', [
            'title' => 'Detail Transaksi | WEB KASIR MR.DIY',
            'transaction' => $data['transaction'],
            'details' => $data['details'],
            'store' => $data['store'],
        ]);
    }

    public function receipt(string $id): string
    {
        $data = $this->getTransaction($id);
        if (! $data) {
            return redirect()->to(site_url('transaksi'))->with('error', 'Struk tidak ditemukan atau bukan milik akun ini.');
        }
        return view('transaksi/receipt', [
            'title' => 'Struk ' . $id,
            'transaction' => $data['transaction'],
            'details' => $data['details'],
            'store' => $data['store'],
        ]);
    }

    private function getTransaction(string $id): ?array
    {
        $db = Database::connect();
        $builder = $db->table('transaksi t')
            ->select('t.*, k.nama_kasir, s.nama_toko, s.alamat_toko')
            ->join('kasir k', 'k.id_kasir = t.id_kasir')
            ->join('toko s', 's.id_toko = t.id_toko')
            ->where('t.id_transaksi', $id);
        if (! $this->isAdmin()) {
            $cashier = $db->table('kasir')->where('id_pengguna', (int) session()->get('id_pengguna'))->get()->getRowArray();
            $builder->where('t.id_kasir', $cashier['id_kasir'] ?? '__none__');
        }
        $transaction = $builder->get()->getRowArray();
        if (! $transaction) {
            return null;
        }
        $details = $db->table('detail_transaksi d')
            ->select('d.*, b.nama_barang')
            ->join('barang b', 'b.kode_barang = d.kode_barang')
            ->where('d.id_transaksi', $id)->orderBy('d.id_detail', 'ASC')->get()->getResultArray();
        return [
            'transaction' => $transaction,
            'details' => $details,
            'store' => ['nama_toko' => $transaction['nama_toko'], 'alamat_toko' => $transaction['alamat_toko']],
        ];
    }

    private function safeDate(string $value, string $fallback): string
    {
        $date = \DateTime::createFromFormat('Y-m-d', $value);
        return $date && $date->format('Y-m-d') === $value ? $value : $fallback;
    }
}
