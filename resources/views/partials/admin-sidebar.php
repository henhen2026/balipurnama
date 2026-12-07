<?php
use App\Core\Auth;
use App\Core\Database;

$path = request_path();
$user = Auth::user();
$pendingPayments = (int) Database::scalar("SELECT COUNT(*) FROM payments WHERE status = 'waiting'");
$newMessages = (int) Database::scalar("SELECT COUNT(*) FROM messages WHERE status = 'new'");
$todayBookings = (int) Database::scalar('SELECT COUNT(*) FROM bookings WHERE travel_date = ?', [date('Y-m-d')]);

$link = function (string $href, string $label, string $iconName, int $badge = 0) use ($path): string {
    $isActive = $href === '/admin' ? $path === '/admin' : str_starts_with($path, $href);
    $badgeHtml = $badge > 0 ? '<span class="badge">' . $badge . '</span>' : '';
    return '<a class="sidebar__link ' . ($isActive ? 'is-active' : '') . '" href="' . url($href) . '">'
        . icon($iconName) . '<span>' . e($label) . '</span>' . $badgeHtml . '</a>';
};
?>
<aside class="sidebar" id="adminSidebar">
    <div class="sidebar__head">
        <a class="brand" href="<?= url('/admin') ?>">
            <?php $tagline = 'Admin Panel'; require BASE_PATH . '/resources/views/partials/brand.php'; ?>
        </a>
    </div>
    <div class="sidebar__body">
        <div class="sidebar__group">
            <div class="sidebar__label">Ringkasan</div>
            <?= $link('/admin', 'Dashboard', 'dashboard') ?>
            <?= $link('/admin/reservasi', 'Reservasi', 'ticket', $todayBookings) ?>
            <?= $link('/admin/pembayaran', 'Pembayaran', 'wallet', $pendingPayments) ?>
            <?= $link('/admin/pengiriman', 'Pengiriman', 'truck') ?>
            <?= $link('/admin/pelanggan', 'Pelanggan', 'users') ?>
            <?= $link('/admin/pesan', 'Pesan Masuk', 'message', $newMessages) ?>
        </div>
        <div class="sidebar__group">
            <div class="sidebar__label">Katalog</div>
            <?= $link('/admin/rute', 'Rute', 'route') ?>
            <?= $link('/admin/kelas', 'Kelas Armada', 'sparkles') ?>
            <?= $link('/admin/armada', 'Armada', 'truck') ?>
            <?= $link('/admin/jadwal', 'Jadwal', 'clock') ?>
            <?= $link('/admin/tarif', 'Tarif Tiket', 'tag') ?>
            <?= $link('/admin/tarif-paket', 'Tarif Paket', 'package') ?>
        </div>
        <div class="sidebar__group">
            <div class="sidebar__label">Konten</div>
            <?= $link('/admin/blog', 'Artikel & Berita', 'edit') ?>
            <?= $link('/admin/galeri', 'Galeri', 'image') ?>
            <?= $link('/admin/faq', 'FAQ', 'info') ?>
            <?= $link('/admin/testimoni', 'Testimoni', 'star') ?>
        </div>
        <div class="sidebar__group">
            <div class="sidebar__label">Sistem</div>
            <?= $link('/admin/pengaturan', 'Pengaturan', 'settings') ?>
            <?php if (($user['role'] ?? '') === 'superadmin'): ?>
                <?= $link('/admin/akun', 'Akun Admin', 'shield') ?>
            <?php endif; ?>
            <?= $link('/admin/profil', 'Profil Saya', 'user') ?>
        </div>
    </div>
    <div class="sidebar__foot">
        <div class="sidebar__user">
            <span class="sidebar__avatar"><?= e(strtoupper(substr((string) ($user['name'] ?? 'A'), 0, 1))) ?></span>
            <div style="min-width:0;">
                <strong><?= e($user['name'] ?? 'Admin') ?></strong>
                <span><?= e(ucfirst($user['role'] ?? 'admin')) ?></span>
            </div>
        </div>
    </div>
</aside>
