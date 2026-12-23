<?php
$uri = service('uri');
$segment = $uri->getSegment(1) ?: 'dashboard';
$role = $currentUser['role'] ?? 'kasir';
$navItems = [
    ['label' => 'Ringkasan', 'url' => 'dashboard', 'icon' => '▦', 'section' => 'utama', 'roles' => ['admin', 'kasir']],
    ['label' => 'Kasir / POS', 'url' => 'transaksi/baru', 'icon' => '▣', 'section' => 'operasional', 'roles' => ['admin', 'kasir']],
    ['label' => 'Data Barang', 'url' => 'barang', 'icon' => '▤', 'section' => 'data toko', 'roles' => ['admin', 'kasir']],
    ['label' => 'Kategori', 'url' => 'kategori', 'icon' => '▧', 'section' => 'data toko', 'roles' => ['admin', 'kasir']],
    ['label' => 'Riwayat Transaksi', 'url' => 'transaksi', 'icon' => '◷', 'section' => 'operasional', 'roles' => ['admin', 'kasir']],
    ['label' => 'Data Kasir', 'url' => 'kasir', 'icon' => '♙', 'section' => 'pengaturan', 'roles' => ['admin']],
    ['label' => 'Profil Toko', 'url' => 'toko', 'icon' => '⌂', 'section' => 'pengaturan', 'roles' => ['admin']],
    ['label' => 'Laporan', 'url' => 'laporan', 'icon' => '▥', 'section' => 'pengaturan', 'roles' => ['admin']],
];
$pageTitle = $title ?? 'WEB KASIR MR.DIY';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#ffd500">
    <title><?= esc($pageTitle) ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>
<body class="app-body">
<div class="app-shell">
    <aside class="sidebar" id="sidebar">
        <a class="brand-lockup" href="<?= site_url('dashboard') ?>" aria-label="MR.DIY Web Kasir">
            <span class="brand-box"><span class="brand-mr">MR.</span><span class="brand-diy">DIY</span></span>
            <span class="brand-subtitle">STORE CHECKOUT</span>
        </a>
        <div class="store-label"><span class="store-pulse"></span><span><b>MR.DIY ENTROP</b><small>Jayapura · Papua</small></span><span class="store-chevron">⌄</span></div>
        <nav class="sidebar-nav" aria-label="Navigasi utama">
            <?php $lastSection = ''; foreach ($navItems as $item): ?>
                <?php if (! in_array($role, $item['roles'], true)) continue; ?>
                <?php if ($item['section'] !== $lastSection): $lastSection = $item['section']; ?>
                    <div class="nav-section-label"><?= esc(strtoupper($lastSection)) ?></div>
                <?php endif; ?>
                <?php
                    if ($item['url'] === 'transaksi/baru') {
                        $active = $segment === 'transaksi' && service('uri')->getSegment(2) === 'baru';
                    } elseif ($item['url'] === 'transaksi') {
                        $active = $segment === 'transaksi' && service('uri')->getSegment(2) !== 'baru';
                    } else {
                        $active = $segment === explode('/', $item['url'])[0];
                    }
                ?>
                <a class="nav-item <?= $active ? 'is-active' : '' ?>" href="<?= site_url($item['url']) ?>">
                    <span class="nav-icon"><?= esc($item['icon']) ?></span><span><?= esc($item['label']) ?></span>
                    <?php if ($active): ?><i class="nav-active-dot"></i><?php endif; ?>
                </a>
            <?php endforeach; ?>
        </nav>
        <div class="sidebar-bottom">
            <div class="sidebar-promo"><span class="promo-star">✦</span><b>Belanja praktis.</b><small>Transaksi rapi setiap hari.</small></div>
            <div class="sidebar-version"><span class="version-dot"></span> WEB KASIR MR.DIY <span>v1.0</span></div>
        </div>
    </aside>

    <div class="sidebar-scrim" id="sidebarScrim"></div>
    <main class="main-panel">
        <header class="topbar">
            <div class="topbar-start">
                <button class="icon-button menu-toggle" id="sidebarToggle" type="button" aria-label="Buka menu">☰</button>
                <div class="topbar-location"><span class="crumb-muted">MR.DIY</span><span class="crumb-slash">/</span><b><?= esc(str_replace(['_', '-'], ' ', $pageTitle)) ?></b></div>
            </div>
            <div class="topbar-actions">
                <div class="topbar-date"><span class="date-mark">◷</span><?= esc(date('d/m/Y')) ?></div>
                <a class="user-chip" href="<?= site_url('profil') ?>">
                    <span class="user-avatar"><?= esc(inisial_nama($currentUser['name'] ?? 'User')) ?></span>
                    <span class="user-info"><b><?= esc($currentUser['name'] ?? 'Pengguna') ?></b><small><?= $role === 'admin' ? 'ADMINISTRATOR' : 'KASIR' ?></small></span>
                    <span class="user-arrow">⌄</span>
                </a>
                <form action="<?= site_url('logout') ?>" method="post" class="logout-form">
                    <?= csrf_field() ?><button class="logout-button" type="submit" title="Keluar">↗</button>
                </form>
            </div>
        </header>

        <section class="page-wrap">
            <?php if (session()->getFlashdata('success')): ?><div class="flash flash-success" role="status"><span>✓</span><?= esc(session()->getFlashdata('success')) ?><button type="button" class="flash-close" aria-label="Tutup">×</button></div><?php endif; ?>
            <?php if (session()->getFlashdata('error')): ?><div class="flash flash-error" role="alert"><span>!</span><?= esc(session()->getFlashdata('error')) ?><button type="button" class="flash-close" aria-label="Tutup">×</button></div><?php endif; ?>
            <?php $errors = session()->getFlashdata('errors'); if (is_array($errors) && $errors !== []): ?>
                <div class="flash flash-error" role="alert"><span>!</span><div><?php foreach ($errors as $error): ?><div><?= esc($error) ?></div><?php endforeach; ?></div><button type="button" class="flash-close" aria-label="Tutup">×</button></div>
            <?php endif; ?>
            <?= view($contentView, get_defined_vars()) ?>
            <footer class="page-footer"><span>© <?= date('Y') ?> WEB KASIR MR.DIY</span><span>Entrop, Jayapura · Sistem kasir internal</span></footer>
        </section>
    </main>
</div>
<script src="<?= base_url('assets/js/app.js?v=20261210-2') ?>"></script>
</body>
</html>
