<?php $filters = array_merge(['Semua'], $categories); ?>
<section class="page-hero">
    <div class="container">
        <nav class="breadcrumbs"><a href="<?= url('/') ?>">Beranda</a><?= icon('chevron-right') ?><span>Galeri</span></nav>
        <h1 class="page-hero__title">Galeri perjalanan</h1>
        <p class="page-hero__sub">Potret armada, fasilitas, dan momen perjalanan bersama Bali Purnama 99.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="filter-pills" data-reveal>
            <?php foreach ($filters as $index => $category): ?>
                <button class="filter-pill <?= $index === 0 ? 'is-active' : '' ?>" type="button" data-gallery-filter="<?= $index === 0 ? 'all' : e($category) ?>"><?= e($category) ?></button>
            <?php endforeach; ?>
        </div>
        <div class="gallery-grid">
            <?php foreach ($images as $index => $image): ?>
                <a class="gallery-item" href="<?= e(upload_url($image['image'])) ?>" target="_blank" rel="noopener" data-gallery-item="<?= e($image['category']) ?>" data-reveal="<?= ($index % 3) + 1 ?>">
                    <img src="<?= e(upload_url($image['image'])) ?>" alt="<?= e($image['title']) ?>" loading="lazy">
                    <span class="gallery-item__label"><?= e($image['title']) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
        <?php if (!$images): ?>
            <div class="empty-state"><h3>Belum ada foto</h3><p>Galeri akan segera diperbarui.</p></div>
        <?php endif; ?>
    </div>
</section>
