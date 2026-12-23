<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#ffd500"><title><?= esc($title) ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>
<body class="login-body">
<main class="login-wrap">
    <section class="login-visual">
        <div class="login-brand"><span class="brand-box"><span class="brand-mr">MR.</span><span class="brand-diy">DIY</span></span><span class="login-brand-caption">STORE CHECKOUT · ENTROP</span></div>
        <div class="login-visual-copy"><span class="visual-kicker">SELAMAT DATANG DI MR.DIY ENTROP</span><h1>Semua kebutuhan.<br><em>Satu tempat.</em><br>Satu transaksi.</h1><p>Kelola produk dan layani pelanggan dengan alur kasir yang cepat, jelas, dan tertata.</p></div>
        <div class="visual-receipt" aria-hidden="true"><div class="receipt-head">MR.D.I.Y. <small>ENTROP · JAYAPURA</small></div><div class="receipt-dash"></div><div class="receipt-line"><span>JAW CLIP TRANSPARENT</span><b>12.000</b></div><div class="receipt-line"><span>HAIR BAND BLK</span><b>9.000</b></div><div class="receipt-dash"></div><div class="receipt-total"><span>TOTAL</span><b>21.000</b></div><div class="receipt-paid">TERIMA KASIH TELAH BERBELANJA</div></div>
        <div class="visual-sticker sticker-yellow">MUDAH<br>CEPAT<br>RAPI</div>
        <div class="visual-red-orb"></div>
        <div class="login-visual-footer"><span>MR.DIY ENTROP</span><span>JAYAPURA, PAPUA</span></div>
    </section>
    <section class="login-form-area">
        <div class="login-mobile-brand"><span class="brand-box"><span class="brand-mr">MR.</span><span class="brand-diy">DIY</span></span><b>WEB KASIR</b></div>
        <div class="login-card">
            <div class="login-heading"><span class="form-kicker">AKSES SISTEM</span><h2>Masuk ke akun</h2><p>Silakan gunakan akun Admin atau Kasir yang sudah terdaftar.</p></div>
            <?php if (session()->getFlashdata('error')): ?><div class="flash flash-error login-flash"><span>!</span><?= esc(session()->getFlashdata('error')) ?></div><?php endif; ?>
            <?php if (session()->getFlashdata('success')): ?><div class="flash flash-success login-flash"><span>✓</span><?= esc(session()->getFlashdata('success')) ?></div><?php endif; ?>
            <?php $errors = session()->getFlashdata('validation'); if (is_array($errors) && $errors !== []): ?><div class="flash flash-error login-flash"><span>!</span><?= esc(reset($errors)) ?></div><?php endif; ?>
            <form action="<?= site_url('login') ?>" method="post" class="auth-form">
                <?= csrf_field() ?>
                <label for="username">Username</label><div class="auth-input"><span>♙</span><input id="username" name="username" type="text" value="<?= esc(old('username') ?? '') ?>" placeholder="Masukkan username" maxlength="50" autocomplete="username" required autofocus></div>
                <label for="password">Password</label><div class="auth-input"><span>▣</span><input id="password" name="password" type="password" placeholder="Masukkan password" autocomplete="current-password" required><button type="button" data-toggle-password="password">Lihat</button></div>
                <button class="btn btn-red btn-login" type="submit">MASUK KE SISTEM <span>→</span></button>
            </form>
            <div class="login-security"><span class="security-icon">✓</span><span>Akses terlindungi. Jangan bagikan password akun kepada orang lain.</span></div>
        </div>
        <div class="login-bottom"><span>WEB KASIR MR.DIY · v1.0</span><span>© <?= date('Y') ?></span></div>
    </section>
</main>
<script src="<?= base_url('assets/js/app.js?v=20261210-2') ?>"></script>
</body>
</html>
