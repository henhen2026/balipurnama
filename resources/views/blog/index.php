<?php
$featured = $posts[0] ?? null;
$rest = array_slice($posts, 1);
?>
<section class="page-hero">
    <div class="container">
        <nav class="breadcrumbs"><a href="<?= url('/') ?>">Beranda</a><?= icon('chevron-right') ?><span>Blog</span></nav>
        <h1 class="page-hero__title">Berita & panduan perjalanan</h1>
        <p class="page-hero__sub">Informasi layanan, tips perjalanan lintas pulau, dan kabar terbaru dari Bali Purnama 99.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if (!$posts): ?>
            <div class="surface">
                <div class="empty-state">
                    <?= icon('edit') ?>
                    <h3>Belum ada artikel</h3>
                    <p>Artikel dan berita akan segera hadir. Sementara itu, silakan jelajahi layanan kami.</p>
                    <a class="btn btn--primary btn--sm" href="<?= url('/reservasi') ?>" style="margin-top:16px;">Pesan Tiket</a>
                </div>
            </div>
        <?php else: ?>
            <div class="blog-grid">
                <?php foreach ($posts as $index => $post): ?>
                    <article class="post-card" data-reveal="<?= ($index % 3) + 1 ?>">
                        <a class="post-card__media" href="<?= url('/blog/' . $post['slug']) ?>">
                            <img src="<?= e(upload_url($post['image'])) ?>" alt="<?= e($post['title']) ?>" loading="lazy">
                        </a>
                        <div class="post-card__body">
                            <div class="post-card__meta">
                                <span class="badge badge--info"><?= e($post['category'] ?: 'Artikel') ?></span>
                                <span><?= tanggal($post['published_at']) ?></span>
                            </div>
                            <h3><a href="<?= url('/blog/' . $post['slug']) ?>"><?= e($post['title']) ?></a></h3>
                            <p><?= e(excerpt_text($post['excerpt'] ?: $post['content'], 120)) ?></p>
                            <a class="link-arrow" href="<?= url('/blog/' . $post['slug']) ?>">Baca selengkapnya <?= icon('arrow-right') ?></a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <?php require BASE_PATH . '/resources/views/partials/pagination.php'; ?>
        <?php endif; ?>
    </div>
</section>

<section class="section section--cream section--tight">
    <div class="container">
        <div class="cta-band">
            <div>
                <span class="eyebrow" style="color:var(--gold);">Siap Berangkat?</span>
                <h2>Rencanakan perjalanan Anda.</h2>
                <p>Pesan tiket travel antar provinsi secara online, atau kirim paket dengan tracking resi.</p>
            </div>
            <div class="cta-band__actions">
                <a class="btn btn--gold" href="<?= url('/reservasi') ?>">Pesan Tiket <?= icon('arrow-right') ?></a>
                <a class="btn btn--ghost-light" href="<?= url('/kirim-paket') ?>"><?= icon('package') ?> Kirim Paket</a>
            </div>
        </div>
    </div>
</section>
