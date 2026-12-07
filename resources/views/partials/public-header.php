<?php
$activeNav = $activeNav ?? '';
$navItems = [
    ['href' => '/', 'label' => 'Beranda', 'match' => '/'],
    ['href' => '/rute', 'label' => 'Rute', 'match' => '/rute'],
    ['href' => '/tarif', 'label' => 'Tarif', 'match' => '/tarif'],
    ['href' => '/kirim-paket', 'label' => 'Kirim Paket', 'match' => '/kirim-paket'],
    ['href' => '/tracking', 'label' => 'Cek Resi', 'match' => '/tracking'],
    ['href' => '/blog', 'label' => 'Blog', 'match' => '/blog'],
    ['href' => '/kontak', 'label' => 'Kontak', 'match' => '/kontak'],
];
?>
<div class="topbar">
    <div class="container topbar__inner">
        <div class="topbar__left">
            <a href="mailto:<?= e(setting('email')) ?>"><?= icon('mail') ?> <?= e(setting('email')) ?></a>
            <span class="topbar__divider"></span>
            <a href="tel:<?= e(setting('phone_primary')) ?>"><?= icon('phone') ?> <?= e(setting('phone_primary')) ?></a>
        </div>
        <div class="topbar__right">
            <a href="<?= url('/reservasi') ?>">Reservasi Online</a>
            <span class="topbar__divider"></span>
            <a href="<?= url('/konfirmasi-pembayaran') ?>">Konfirmasi Pembayaran</a>
            <?php if (setting('instagram')): ?>
                <span class="topbar__divider"></span>
                <a href="<?= e(setting('instagram')) ?>" target="_blank" rel="noopener" aria-label="Instagram"><?= icon('instagram') ?></a>
            <?php endif; ?>
            <?php if (setting('facebook')): ?>
                <a href="<?= e(setting('facebook')) ?>" target="_blank" rel="noopener" aria-label="Facebook"><?= icon('facebook') ?></a>
            <?php endif; ?>
        </div>
    </div>
</div>
<header class="site-header" id="siteHeader">
    <div class="container header__inner">
        <a class="brand brand--logo" href="<?= url('/') ?>" aria-label="<?= e(setting('site_name')) ?> — Travel &amp; Express">
            <img
                class="brand__logo"
                src="<?= asset('assets/images/brand/logo.png') ?>"
                alt="<?= e(setting('site_name')) ?>"
                width="212"
                height="100"
                decoding="async"
            >
        </a>
        <div class="header__actions">
            <button class="nav-toggle" type="button" aria-label="Buka menu" aria-expanded="false" aria-controls="mainNav"><?= icon('menu') ?></button>
        </div>
    </div>
</header>
<nav class="nav" id="mainNav" aria-label="Navigasi utama">
    <button class="nav-close" type="button" aria-label="Tutup menu"><?= icon('x') ?></button>
    <div class="nav__label">Menu</div>
    <?php foreach ($navItems as $item): ?>
        <a class="nav__link <?= $activeNav === $item['match'] ? 'is-active' : '' ?>" href="<?= url($item['href']) ?>"><?= e($item['label']) ?></a>
    <?php endforeach; ?>
    <div class="nav__cta">
        <a class="btn btn--outline btn--block" href="<?= e(wa_link('Halo Bali Purnama 99, saya ingin bertanya.')) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> WhatsApp</a>
        <a class="btn btn--outline btn--block" href="<?= url('/lacak') ?>"><?= icon('ticket') ?> Lacak Tiket</a>
        <a class="btn btn--primary btn--block" href="<?= url('/reservasi') ?>"><?= icon('ticket') ?> Pesan Tiket</a>
    </div>
</nav>
<div class="nav-backdrop"></div>
