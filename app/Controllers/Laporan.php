<?php

namespace App\Controllers;

use Config\Database;

class Laporan extends BaseController
{
    public function index(): string
    {
        [$from, $to] = $this->dateRange();
        $db = Database::connect();
        $base = $db->table('transaksi')->where('tanggal >=', $from . ' 00:00:00')->where('tanggal <=', $to . ' 23:59:59');
        $summary = (clone $base)->select('COUNT(*) AS jumlah_transaksi, COALESCE(SUM(total_item),0) AS jumlah_barang, COALESCE(SUM(total_belanja),0) AS omzet, COALESCE(SUM(kembalian),0) AS total_kembalian')->get()->getRowArray();
        $byPayment = (clone $base)->select('pembayaran, COUNT(*) AS jumlah, SUM(total_belanja) AS total')->groupBy('pembayaran')->orderBy('total', 'DESC')->get()->getResultArray();
        $transactions = $db->table('transaksi t')->select('t.*, k.nama_kasir')->join('kasir k', 'k.id_kasir = t.id_kasir')
            ->where('t.tanggal >=', $from . ' 00:00:00')->where('t.tanggal <=', $to . ' 23:59:59')
            ->orderBy('t.tanggal', 'DESC')->get()->getResultArray();

        return $this->page('laporan/index', [
            'title' => 'Laporan Penjualan | WEB KASIR MR.DIY',
            'from' => $from,
            'to' => $to,
            'summary' => $summary,
            'byPayment' => $byPayment,
            'transactions' => $transactions,
        ]);
    }

    public function export()
    {
        [$from, $to] = $this->dateRange();
        $rows = Database::connect()->table('transaksi t')
            ->select('t.id_transaksi, t.tanggal, k.nama_kasir, t.total_item, t.total_belanja, t.pembayaran, t.cash, t.kembalian')
            ->join('kasir k', 'k.id_kasir = t.id_kasir')
            ->where('t.tanggal >=', $from . ' 00:00:00')->where('t.tanggal <=', $to . ' 23:59:59')
            ->orderBy('t.tanggal', 'ASC')->get()->getResultArray();
        $stream = fopen('php://temp', 'r+');
        fputcsv($stream, ['ID Transaksi', 'Tanggal', 'Kasir', 'Total Item', 'Total Belanja', 'Pembayaran', 'Uang Diterima', 'Kembalian'], ';');
        foreach ($rows as $row) {
            fputcsv($stream, array_values($row), ';');
        }
        rewind($stream);
        $csv = "\xEF\xBB\xBF" . stream_get_contents($stream);
        fclose($stream);
        return $this->response->download('laporan-penjualan-' . $from . '-sampai-' . $to . '.csv', $csv)->setFileName('laporan-penjualan-' . $from . '-sampai-' . $to . '.csv');
    }

    private function dateRange(): array
    {
        $from = (string) $this->request->getGet('dari');
        $to = (string) $this->request->getGet('sampai');
        $fromDate = \DateTime::createFromFormat('Y-m-d', $from);
        $toDate = \DateTime::createFromFormat('Y-m-d', $to);
        $from = $fromDate && $fromDate->format('Y-m-d') === $from ? $from : date('Y-m-01');
        $to = $toDate && $toDate->format('Y-m-d') === $to ? $to : date('Y-m-d');
        if ($from > $to) {
            [$from, $to] = [$to, $from];
        }
        return [$from, $to];
    }
}
