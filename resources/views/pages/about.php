<?php $wa = wa_link('Halo Bali Purnama 99, saya ingin bertanya tentang perusahaan.'); ?>
<section class="page-hero">
    <div class="container">
        <nav class="breadcrumbs"><a href="<?= url('/') ?>">Beranda</a><?= icon('chevron-right') ?><span>Tentang Kami</span></nav>
        <h1 class="page-hero__title">Tentang Bali Purnama 99</h1>
        <p class="page-hero__sub">Melayani perjalanan antar provinsi sejak 2009 dengan standar keselamatan, kenyamanan, dan ketepatan waktu.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="split">
            <div class="split__media" data-reveal>
                <img src="<?= asset('assets/images/pages/about.jpg') ?>" alt="Bali Purnama 99" loading="lazy">
                <div class="split__badge">
                    <?= icon('shield') ?>
                    <div><strong>Izin Trayek AJAP</strong><span>Dirjen Perhubungan Darat</span></div>
                </div>
            </div>
            <div class="split__content" data-reveal="2">
                <span class="eyebrow">Sejak 2009</span>
                <h2 class="split__title"><?= setting('about_title') ?></h2>
                <p class="split__lead"><?= e(setting('about_text')) ?></p>
                <p style="font-size:.9rem; color:var(--muted); line-height:1.8;"><?= e(setting('about_text_2')) ?></p>
                <div class="about-stats" style="margin-top:28px;">
                    <div class="about-stat"><strong>15+</strong><span>Tahun pengalaman</span></div>
                    <div class="about-stat"><strong>25rb+</strong><span>Penumpang</span></div>
                    <div class="about-stat"><strong>6</strong><span>Rute aktif</span></div>
                    <div class="about-stat"><strong>24/7</strong><span>Layanan</span></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section section--cream">
    <div class="container">
        <div class="section-head section-head--center" data-reveal>
            <span class="eyebrow">Armada</span>
            <h2>Pilihan kelas untuk setiap kebutuhan.</h2>
        </div>
        <div class="fleet-grid">
            <?php foreach ($classes as $index => $class): ?>
                <article class="fleet-card" data-reveal="<?= $index + 1 ?>">
                    <div class="fleet-card__media">
                        <img src="<?= e(upload_url($class['image'])) ?>" alt="<?= e($class['name']) ?>" loading="lazy">
                        <span class="fleet-card__tag"><?= (int) $class['seat_capacity'] ?> kursi</span>
                    </div>
                    <div class="fleet-card__body">
                        <h3><?= e($class['name']) ?></h3>
                        <p><?= e($class['description']) ?></p>
                        <div class="fleet-card__meta">
                            <?php foreach (array_slice(array_filter(array_map('trim', explode(',', (string) $class['facilities']))), 0, 4) as $facility): ?>
                                <span><?= icon('check') ?> <?= e($facility) ?></span>
                            <?php endforeach; ?>
                        </div>
                        <div class="fleet-card__foot">
                            <a class="link-arrow" href="<?= url('/reservasi') ?>">Pesan kelas ini <?= icon('arrow-right') ?></a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container container--narrow">
        <div class="section-head section-head--center" data-reveal>
            <span class="eyebrow">Legalitas</span>
            <h2>Beroperasi dengan izin resmi.</h2>
        </div>
        <div class="surface" style="padding:30px;" data-reveal>
            <blockquote style="margin:0; font-family:var(--font-display); font-size:1.15rem; line-height:1.65; color:var(--navy); font-style:italic;">
                “Berdasarkan Surat Keputusan Direktur Jenderal Perhubungan Darat nomor SK.516/AJ.204/DJPD/51010, PT. Bali Purnama Sembilan Sembilan dilengkapi Izin Trayek AJAP (Antar Jemput Antar Provinsi). Setiap unit kendaraan dilengkapi Kartu Pengawasan (KPS) dari Dirjen Perhubungan Darat.”
            </blockquote>
            <div class="grid grid--3 mt-32">
                <div class="contact-line"><?= icon('shield') ?><div><strong>Izin Trayek</strong>AJAP Resmi</div></div>
                <div class="contact-line"><?= icon('check') ?><div><strong>KPS</strong>Kartu Pengawasan</div></div>
                <div class="contact-line"><?= icon('users') ?><div><strong>Asuransi</strong>Perlindungan penumpang</div></div>
            </div>
        </div>
        <div class="center mt-32">
            <a class="btn btn--primary" href="<?= e($wa) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> Hubungi Tim Kami</a>
        </div>
    </div>
</section>
