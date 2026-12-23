<div class="page-heading">
    <div><div class="overline"><span class="overline-mark"></span> TOKO · ENTROP, JAYAPURA</div><h1>Ringkasan toko <span class="heading-spark">✦</span></h1><p>Halo, <?= esc($currentUser['name']) ?>. Ini aktivitas toko hari ini.</p></div>
    <div class="heading-actions"><div class="date-tag"><span>▦</span><?= esc($todayLabel) ?></div><a href="<?= site_url('transaksi/baru') ?>" class="btn btn-red"><span>＋</span> Transaksi baru</a></div>
</div>
<div class="metric-grid">
    <article class="metric-card metric-revenue"><div class="metric-card-head"><span>Penjualan hari ini</span><span class="metric-icon">Rp</span></div><strong><?= rupiah($stats['penjualan']) ?></strong><small>Nilai transaksi tercatat</small><div class="metric-accent"></div></article>
    <article class="metric-card"><div class="metric-card-head"><span>Transaksi hari ini</span><span class="metric-icon metric-icon-red">▣</span></div><strong><?= number_format($stats['transaksi'], 0, ',', '.') ?></strong><small>Nota penjualan</small></article>
    <article class="metric-card"><div class="metric-card-head"><span>Produk terdaftar</span><span class="metric-icon metric-icon-yellow">▤</span></div><strong><?= number_format($stats['produk'], 0, ',', '.') ?></strong><small>Item di katalog</small></article>
    <article class="metric-card"><div class="metric-card-head"><span>Kategori barang</span><span class="metric-icon metric-icon-dark">▧</span></div><strong><?= number_format($stats['kategori'], 0, ',', '.') ?></strong><small>Kelompok produk</small></article>
</div>
<div class="dashboard-grid">
    <section class="surface-card sales-overview">
        <div class="section-head"><div><span class="section-kicker">PERFORMA</span><h2>Aktivitas penjualan</h2><p>Ringkasan omzet tujuh hari terakhir.</p></div><span class="period-pill">7 HARI</span></div>
        <div class="sales-chart">
            <?php foreach ($chart as $point): ?><div class="chart-column"><span class="chart-value"><?= $point['value'] > 0 ? esc(rupiah($point['value'])) : '' ?></span><div class="chart-track"><div class="chart-bar <?= $point['value'] > 0 ? 'has-value' : '' ?>" style="height: <?= (int) $point['height'] ?>%"></div></div><small><?= esc($point['label']) ?></small></div><?php endforeach; ?>
        </div>
        <div class="chart-footnote"><span class="legend-dot"></span> Total penjualan per hari <span class="chart-footnote-muted">· Data otomatis dari transaksi tersimpan</span></div>
    </section>
    <section class="surface-card quick-actions">
        <div class="section-head"><div><span class="section-kicker">AKSES CEPAT</span><h2>Mulai aktivitas</h2><p>Pilih menu yang ingin dibuka.</p></div></div>
        <a class="quick-action quick-action-main" href="<?= site_url('transaksi/baru') ?>"><span class="quick-action-icon">＋</span><span><b>Buat transaksi</b><small>Layani pembayaran pelanggan</small></span><i>→</i></a>
        <a class="quick-action" href="<?= site_url('barang') ?>"><span class="quick-action-icon quick-yellow">▤</span><span><b>Lihat data barang</b><small>Cari produk dalam katalog</small></span><i>→</i></a>
        <a class="quick-action" href="<?= site_url('transaksi') ?>"><span class="quick-action-icon quick-dark">◷</span><span><b>Riwayat transaksi</b><small>Lihat nota yang tersimpan</small></span><i>→</i></a>
    </section>
</div>
<section class="surface-card recent-card">
    <div class="section-head"><div><span class="section-kicker">TRANSAKSI TERAKHIR</span><h2>Aktivitas terbaru</h2></div><a class="text-link" href="<?= site_url('transaksi') ?>">Lihat semua <span>→</span></a></div>
    <?php if ($recent === []): ?><div class="empty-state"><div class="empty-illustration">▣</div><b>Belum ada transaksi</b><p>Nota penjualan yang sudah disimpan akan muncul di sini.</p><a class="btn btn-outline" href="<?= site_url('transaksi/baru') ?>">Mulai transaksi</a></div>
    <?php else: ?><div class="table-wrap"><table class="data-table"><thead><tr><th>No. Transaksi</th><th>Tanggal</th><th>Kasir</th><th>Item</th><th>Total</th><th></th></tr></thead><tbody><?php foreach ($recent as $row): ?><tr><td><b class="code-text"><?= esc($row['id_transaksi']) ?></b></td><td><?= esc(tanggal_indo($row['tanggal'], true)) ?></td><td><?= esc($row['nama_kasir']) ?></td><td><?= number_format($row['total_item'], 0, ',', '.') ?></td><td><b><?= rupiah($row['total_belanja']) ?></b></td><td><a class="table-action" href="<?= site_url('transaksi/' . rawurlencode($row['id_transaksi'])) ?>">Detail →</a></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?>
</section>
<div class="dashboard-note"><span class="note-burst">!</span><div><b>Catatan sistem</b><p>Data transaksi disimpan bersama detail barang dan metode pembayaran. Sistem ini menggunakan satu lokasi toko: MR.DIY Entrop, Jayapura.</p></div></div>
