<?php
$statusCode = (int) ($statusCode ?? 500);
$isAdminError = str_starts_with(request_path(), '/admin');
?>
<section class="section" style="min-height:60vh; display:grid; place-items:center;">
    <div class="container">
        <div class="surface" style="max-width:640px; margin:0 auto; text-align:center; padding:56px 32px;">
            <div style="font-family:var(--font-display); font-size:clamp(4rem,12vw,6rem); line-height:1; color:var(--navy); font-weight:500; letter-spacing:-.04em;"><?= $statusCode ?></div>
            <h1 style="font-size:1.5rem; margin:14px 0 10px;"><?= $statusCode === 404 ? 'Halaman tidak ditemukan' : ($statusCode === 403 ? 'Akses ditolak' : ($statusCode === 419 ? 'Sesi kedaluwarsa' : 'Terjadi kesalahan')) ?></h1>
            <p class="text-muted" style="font-size:.92rem; max-width:440px; margin:0 auto 26px;"><?= e($message ?? 'Terjadi kesalahan. Silakan coba beberapa saat lagi.') ?></p>
            <div style="display:flex; gap:10px; justify-content:center; flex-wrap:wrap;">
                <?php if ($isAdminError): ?>
                    <a class="btn btn--primary" href="<?= url('/admin') ?>">Kembali ke Dashboard</a>
                    <a class="btn btn--outline" href="<?= url('/') ?>">Lihat Website</a>
                <?php else: ?>
                    <a class="btn btn--primary" href="<?= url('/') ?>">Kembali ke Beranda <?= icon('arrow-right') ?></a>
                    <a class="btn btn--outline" href="<?= url('/kontak') ?>">Hubungi Kami</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
