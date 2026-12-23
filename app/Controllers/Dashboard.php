<?php

namespace App\Controllers;

use Config\Database;

class Dashboard extends BaseController
{
    public function index(): string
    {
        $db = Database::connect();
        $start = date('Y-m-d 00:00:00');
        $end = date('Y-m-d 00:00:00', strtotime('+1 day'));

        $todayQuery = $db->table('transaksi')->where('tanggal >=', $start)->where('tanggal <', $end);
        if (! $this->isAdmin()) {
            $cashier = $db->table('kasir')->where('id_pengguna', (int) session()->get('id_pengguna'))->get()->getRowArray();
            $todayQuery->where('id_kasir', $cashier['id_kasir'] ?? '__none__');
        }
        $todayCount = (clone $todayQuery)->countAllResults();
        $todaySales = (clone $todayQuery)->selectSum('total_belanja', 'total')->get()->getRowArray();

        $recentQuery = $db->table('transaksi t')
            ->select('t.id_transaksi, t.tanggal, t.total_item, t.total_belanja, t.pembayaran, k.nama_kasir')
            ->join('kasir k', 'k.id_kasir = t.id_kasir')
            ->orderBy('t.tanggal', 'DESC')->limit(6);
        if (! $this->isAdmin()) {
            $cashier = $db->table('kasir')->where('id_pengguna', (int) session()->get('id_pengguna'))->get()->getRowArray();
            $recentQuery->where('t.id_kasir', $cashier['id_kasir'] ?? '__none__');
        }

        $days = [];
        $salesMap = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = date('Y-m-d', strtotime('-' . $i . ' days'));
            $days[$day] = date('d/m', strtotime($day));
            $salesMap[$day] = 0;
        }
        $weeklyQuery = $db->table('transaksi')->select('DATE(tanggal) AS hari, SUM(total_belanja) AS total')
            ->where('tanggal >=', date('Y-m-d 00:00:00', strtotime('-6 days')))
            ->where('tanggal <', $end)->groupBy('DATE(tanggal)')->get()->getResultArray();
        if (! $this->isAdmin()) {
            $cashier = $db->table('kasir')->where('id_pengguna', (int) session()->get('id_pengguna'))->get()->getRowArray();
            $weeklyQuery = $db->table('transaksi')->select('DATE(tanggal) AS hari, SUM(total_belanja) AS total')
                ->where('id_kasir', $cashier['id_kasir'] ?? '__none__')
                ->where('tanggal >=', date('Y-m-d 00:00:00', strtotime('-6 days')))
                ->where('tanggal <', $end)->groupBy('DATE(tanggal)')->get()->getResultArray();
        }
        foreach ($weeklyQuery as $row) {
            $salesMap[$row['hari']] = (float) $row['total'];
        }
        $maxSales = max(1, (float) max($salesMap));

        $stats = [
            'produk' => $db->table('barang')->countAllResults(),
            'kategori' => $db->table('kategori')->countAllResults(),
            'kasir' => $db->table('kasir')->countAllResults(),
            'transaksi' => $todayCount,
            'penjualan' => (float) ($todaySales['total'] ?? 0),
        ];

        return $this->page('dashboard/index', [
            'title' => 'Dashboard | WEB KASIR MR.DIY',
            'stats' => $stats,
            'recent' => $recentQuery->get()->getResultArray(),
            'chart' => array_map(static fn ($date, $total) => ['label' => $days[$date], 'value' => $total, 'height' => (int) max(4, round(($total / $maxSales) * 100))], array_keys($salesMap), array_values($salesMap)),
            'todayLabel' => tanggal_indo(date('Y-m-d')),
        ]);
    }
}
