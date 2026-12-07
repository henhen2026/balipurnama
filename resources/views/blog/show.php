<?php
$shareUrl = url('/blog/' . $post['slug']);
$shareText = rawurlencode($post['title'] . ' — ' . setting('site_name'));
$waShare = 'https://wa.me/?text=' . $shareText . '%20' . rawurlencode($shareUrl);
?>
<section class="page-hero">
    <div class="container container--narrow">
        <nav class="breadcrumbs"><a href="<?= url('/') ?>">Beranda</a><?= icon('chevron-right') ?><a href="<?= url('/blog') ?>">Blog</a><?= icon('chevron-right') ?><span><?= e(excerpt_text($post['title'], 40)) ?></span></nav>
        <span class="badge badge--info" style="margin-bottom:14px;"><?= e($post['category'] ?: 'Artikel') ?></span>
        <h1 class="page-hero__title" style="font-size:clamp(1.9rem,3.6vw,2.9rem);"><?= e($post['title']) ?></h1>
        <p class="page-hero__sub" style="display:flex; align-items:center; gap:14px; flex-wrap:wrap;">
            <span><?= icon('calendar') ?> <?= tanggal($post['published_at']) ?></span>
            <span><?= icon('user') ?> <?= e($post['author'] ?: 'Admin') ?></span>
        </p>
    </div>
</section>

<section class="section">
    <div class="container container--narrow">
        <?php if ($post['image']): ?>
            <img src="<?= e(upload_url($post['image'])) ?>" alt="<?= e($post['title']) ?>" style="width:100%; border-radius:var(--radius-lg); margin-bottom:32px; aspect-ratio:16/9; object-fit:cover;" fetchpriority="high">
        <?php endif; ?>

        <div class="surface">
            <div class="surface__body prose">
                <?php if ($post['excerpt']): ?>
                    <p style="font-size:1.08rem; color:var(--navy); font-weight:500; line-height:1.7;"><?= e($post['excerpt']) ?></p>
                    <hr>
                <?php endif; ?>
                <?= $post['content'] ?>
            </div>
        </div>

        <div style="display:flex; align-items:center; justify-content:space-between; gap:14px; flex-wrap:wrap; margin-top:24px;">
            <a class="btn btn--outline btn--sm" href="<?= url('/blog') ?>"><?= icon('chevron-left') ?> Semua Artikel</a>
            <div style="display:flex; gap:8px; align-items:center;">
                <span class="text-muted" style="font-size:.8rem;">Bagikan:</span>
                <a class="icon-btn" href="<?= e($waShare) ?>" target="_blank" rel="noopener" aria-label="Bagikan via WhatsApp"><?= icon('whatsapp') ?></a>
                <button class="icon-btn" type="button" data-copy="<?= e($shareUrl) ?>" aria-label="Salin tautan"><?= icon('download') ?></button>
            </div>
        </div>

        <?php if ($related): ?>
            <div style="margin-top:56px;">
                <h2 style="font-size:1.4rem; margin-bottom:20px;">Artikel lainnya</h2>
                <div class="blog-grid">
                    <?php foreach ($related as $index => $item): ?>
                        <article class="post-card" data-reveal="<?= ($index % 3) + 1 ?>">
                            <a class="post-card__media" href="<?= url('/blog/' . $item['slug']) ?>">
                                <img src="<?= e(upload_url($item['image'])) ?>" alt="<?= e($item['title']) ?>" loading="lazy">
                            </a>
                            <div class="post-card__body">
                                <div class="post-card__meta">
                                    <span class="badge badge--info"><?= e($item['category'] ?: 'Artikel') ?></span>
                                    <span><?= tanggal($item['published_at']) ?></span>
                                </div>
                                <h3><a href="<?= url('/blog/' . $item['slug']) ?>"><?= e($item['title']) ?></a></h3>
                                <a class="link-arrow" href="<?= url('/blog/' . $item['slug']) ?>">Baca <?= icon('arrow-right') ?></a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
