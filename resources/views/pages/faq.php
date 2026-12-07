<?php
$grouped = [];
foreach ($faqs as $faq) {
    $grouped[$faq['category'] ?: 'Umum'][] = $faq;
}
$wa = wa_link('Halo Bali Purnama 99, saya ingin bertanya.');
?>
<section class="page-hero">
    <div class="container">
        <nav class="breadcrumbs"><a href="<?= url('/') ?>">Beranda</a><?= icon('chevron-right') ?><span>FAQ</span></nav>
        <h1 class="page-hero__title">Panduan & pertanyaan</h1>
        <p class="page-hero__sub">Jawaban untuk hal-hal yang paling sering ditanyakan seputar pemesanan, penjemputan, pembayaran, dan pengiriman.</p>
    </div>
</section>

<section class="section">
    <div class="container container--narrow">
        <?php foreach ($grouped as $category => $items): ?>
            <div style="margin-bottom:38px;" data-reveal>
                <h2 style="font-size:1.2rem; margin-bottom:16px; display:flex; align-items:center; gap:9px;"><span style="width:26px;height:2px;background:var(--gold);display:inline-block;"></span><?= e($category) ?></h2>
                <div class="faq-list">
                    <?php foreach ($items as $faq): ?>
                        <details class="faq-item">
                            <summary><?= e($faq['question']) ?> <?= icon('chevron-down') ?></summary>
                            <div class="faq-item__body"><p><?= nl2br(e($faq['answer'])) ?></p></div>
                        </details>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>

        <div class="cta-band" style="margin-top:20px;" data-reveal>
            <div>
                <h2 style="font-size:1.6rem;">Masih ada pertanyaan?</h2>
                <p>Tim kami tersedia setiap hari untuk membantu perencanaan perjalanan Anda.</p>
            </div>
            <div class="cta-band__actions">
                <a class="btn btn--gold" href="<?= e($wa) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> Chat WhatsApp</a>
            </div>
        </div>
    </div>
</section>
