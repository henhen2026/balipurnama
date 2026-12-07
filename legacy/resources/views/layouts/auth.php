<?php
$title = $title ?? ('Masuk — ' . setting('site_name'));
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
<body class="auth-body">
    <?php require BASE_PATH . '/resources/views/partials/flash.php'; ?>
    <?= $content ?>
    <script src="<?= asset('assets/js/app.js') ?>" defer></script>
</body>
</html>
