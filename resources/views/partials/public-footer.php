<?php
$year = date('Y');
$menu = [
    ['Beranda', '/'], ['Rute', '/rute'], ['Tarif', '/tarif'], ['Reservasi', '/reservasi'],
    ['Cek Resi', '/tracking'], ['Berita', '/blog'], ['Galeri', '/galeri'], ['Kontak', '/kontak'],
];
$services = [
    ['Tiket Travel', '/reservasi'], ['Kirim Paket', '/kirim-paket'],
    ['Lacak Reservasi', '/lacak'], ['Konfirmasi Pembayaran', '/konfirmasi-pembayaran'],
    ['Tentang Kami', '/tentang'], ['FAQ', '/faq'], ['Syarat & Ketentuan', '/syarat-ketentuan'],
];
?>
<footer class="site-footer">
    <div class="container">
        <div class="footer__grid">
            <div class="footer__brand">
                <a class="brand" href="<?= url('/') ?>">
                    <?php $tagline = 'Travel & Express'; require BASE_PATH . '/resources/views/partials/brand.php'; ?>
                </a>
                <p class="footer__about"><?= e(setting('site_description')) ?></p>
                <div class="footer__social">
                    <?php if (setting('facebook')): ?>
                        <a href="<?= e(setting('facebook')) ?>" target="_blank" rel="noopener" aria-label="Facebook"><?= icon('facebook') ?></a>
                    <?php endif; ?>
                    <?php if (setting('instagram')): ?>
                        <a href="<?= e(setting('instagram')) ?>" target="_blank" rel="noopener" aria-label="Instagram"><?= icon('instagram') ?></a>
                    <?php endif; ?>
                    <a href="<?= e(wa_link('Halo Bali Purnama 99, saya ingin bertanya.')) ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><?= icon('whatsapp') ?></a>
                    <a href="mailto:<?= e(setting('email')) ?>" aria-label="Email"><?= icon('mail') ?></a>
                </div>
            </div>
            <div class="footer__col">
                <h4>Menu</h4>
                <ul>
                    <?php foreach ($menu as [$label, $href]): ?>
                        <li><a href="<?= url($href) ?>"><?= e($label) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="footer__col">
                <h4>Layanan</h4>
                <ul>
                    <?php foreach ($services as [$label, $href]): ?>
                        <li><a href="<?= url($href) ?>"><?= e($label) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="footer__col footer__col--contact">
                <h4>Kantor Kami</h4>
                <div class="footer__contact">
                    <strong>Kantor Pusat Denpasar</strong>
                    <?= e(setting('address_denpasar')) ?><br>
                    <a href="tel:<?= e(setting('phone_primary')) ?>"><?= e(setting('phone_primary')) ?></a> ·
                    <a href="tel:<?= e(setting('phone_secondary')) ?>"><?= e(setting('phone_secondary')) ?></a>
                </div>
                <div class="footer__contact">
                    <strong>Kantor Perwakilan Surabaya</strong>
                    <?= e(setting('address_surabaya')) ?><br>
                    <a href="<?= e(wa_link('Halo Bali Purnama 99, saya ingin bertanya.')) ?>" target="_blank" rel="noopener">Chat WhatsApp</a>
                </div>
            </div>
        </div>
        <div class="footer__bottom">
            <span>© <?= $year ?> <?= e(setting('site_name')) ?>. <?= e(setting('footer_note')) ?></span>
            <div class="footer__legal">
                <a href="<?= url('/syarat-ketentuan') ?>">Syarat & Ketentuan</a>
                <a href="<?= url('/faq') ?>">Pusat Bantuan</a>
                <a href="<?= url('/admin/login') ?>">Admin</a>
            </div>
        </div>
    </div>
</footer>
<a class="wa-float" href="<?= e(wa_link('Halo Bali Purnama 99, saya ingin bertanya.')) ?>" target="_blank" rel="noopener" aria-label="Chat WhatsApp">
    <?= icon('whatsapp') ?>
</a>
