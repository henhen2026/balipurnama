<?php
$title = $title ?? (setting('site_name') . ' — ' . setting('site_tagline'));
$metaDescription = $metaDescription ?? setting('site_description');
$activeNav = $activeNav ?? '';
$bodyClass = $bodyClass ?? '';
$canonical = url(request_path());
$ogImage = upload_url(setting('hero_image'));
$structuredData = [
    '@context' => 'https://schema.org',
    '@type' => 'TravelAgency',
    'name' => setting('site_name'),
    'description' => setting('site_description'),
    'url' => url('/'),
    'telephone' => setting('phone_primary'),
    'email' => setting('email'),
    'image' => $ogImage,
    'priceRange' => 'Rp150.000 - Rp450.000',
    'address' => [
        '@type' => 'PostalAddress',
        'streetAddress' => setting('address_denpasar'),
        'addressLocality' => 'Denpasar',
        'addressRegion' => 'Bali',
        'addressCountry' => 'ID',
    ],
    'sameAs' => array_values(array_filter([setting('facebook'), setting('instagram')])),
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?></title>
    <meta name="description" content="<?= e($metaDescription) ?>">
    <meta name="keywords" content="<?= e(setting('meta_keywords')) ?>">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="<?= e($canonical) ?>">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= e(setting('site_name')) ?>">
    <meta property="og:title" content="<?= e($title) ?>">
    <meta property="og:description" content="<?= e($metaDescription) ?>">
    <meta property="og:image" content="<?= e($ogImage) ?>">
    <meta property="og:url" content="<?= e($canonical) ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="theme-color" content="#0b1f2e">
    <link rel="icon" type="image/svg+xml" href="<?= asset('assets/images/brand/favicon.svg') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="<?= asset('assets/css/app.css') ?>">
    <script type="application/ld+json"><?= json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
</head>
<body class="<?= e($bodyClass) ?>">
    <?php require BASE_PATH . '/resources/views/partials/public-header.php'; ?>
    <?php require BASE_PATH . '/resources/views/partials/flash.php'; ?>
    <main>
        <?= $content ?>
    </main>
    <?php require BASE_PATH . '/resources/views/partials/public-footer.php'; ?>
    <script src="<?= asset('assets/js/app.js') ?>" defer></script>
</body>
</html>
