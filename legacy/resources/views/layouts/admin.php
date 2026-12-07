<?php
$title = $title ?? ('Dashboard — ' . setting('site_name'));
$topbarTitle = explode(' — ', $title)[0];
$path = request_path();
$segments = array_values(array_filter(explode('/', $path)));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?></title>
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#0b1f2e">
    <link rel="icon" type="image/svg+xml" href="<?= asset('assets/images/brand/favicon.svg') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="<?= asset('assets/css/app.css') ?>">
</head>
<body class="admin-body">
    <div class="admin-shell">
        <?php require BASE_PATH . '/resources/views/partials/admin-sidebar.php'; ?>
        <div class="admin-main">
            <div class="admin-topbar">
                <div class="admin-topbar__left">
                    <button class="admin-menu-toggle" type="button" aria-label="Buka menu admin"><?= icon('menu') ?></button>
                    <div>
                        <h1 class="admin-topbar__title"><?= e($topbarTitle) ?></h1>
                        <div class="admin-topbar__crumb">Dashboard / <?= e(implode(' / ', array_map('ucfirst', array_slice($segments, 1)))) ?></div>
                    </div>
                </div>
                <div class="admin-topbar__actions">
                    <a class="btn btn--outline btn--sm" href="<?= url('/') ?>" target="_blank" rel="noopener"><?= icon('globe') ?> Lihat Website</a>
                    <a class="icon-btn" href="<?= url('/admin/profil') ?>" aria-label="Profil"><?= icon('user') ?></a>
                    <form action="<?= url('/admin/logout') ?>" method="post" style="margin:0;">
                        <?= csrf_field() ?>
                        <button class="icon-btn icon-btn--danger" type="submit" aria-label="Keluar" title="Keluar"><?= icon('logout') ?></button>
                    </form>
                </div>
            </div>
            <div class="admin-content">
                <?php require BASE_PATH . '/resources/views/partials/flash.php'; ?>
                <?= $content ?>
            </div>
        </div>
    </div>
    <div class="admin-sidebar-backdrop"></div>
    <script src="<?= asset('assets/js/app.js') ?>" defer></script>
</body>
</html>
