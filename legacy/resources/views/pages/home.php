<?php
$tomorrow = date('Y-m-d', strtotime('+1 day'));
$waGeneral = wa_link('Halo Bali Purnama 99, saya ingin bertanya mengenai layanan Anda.');
?>
<section class="hero">
    <div class="hero__media">
        <img src="<?= e(upload_url(setting('hero_image'))) ?>" alt="Armada Bali Purnama 99" fetchpriority="high">
    </div>
    <div class="hero__overlay"></div>
    <div class="container hero__inner">
        <div class="hero__copy">
            <span class="hero__eyebrow"><?= icon('shield') ?> <?= e(setting('hero_eyebrow')) ?></span>
            <h1 class="hero__title"><?= setting('hero_title') ?></h1>
            <p class="hero__sub"><?= e(setting('hero_subtitle')) ?></p>
            <div class="hero__chips">
                <span class="chip"><?= icon('star') ?> 4.8/5 dari pelanggan</span>
                <span class="chip"><?= icon('shield') ?> Izin Trayek AJAP Resmi</span>
                <span class="chip"><?= icon('clock') ?> Antar jemput door-to-door</span>
            </div>
            <div class="hero__stats">
                <div class="hero__stat"><strong>15+</strong><span>Tahun Melayani</span></div>
                <div class="hero__stat"><strong>25rb+</strong><span>Penumpang</span></div>
                <div class="hero__stat"><strong>6</strong><span>Rute Aktif</span></div>
                <div class="hero__stat"><strong>24/7</strong><span>Pemesanan</span></div>
            </div>
        </div>
    </div>
</section>

<div class="container" style="position:relative; z-index:5;">
    <div class="search-card" data-reveal>
        <div class="search-card__head">
            <div class="search-card__title"><?= icon('ticket') ?> Cari & pesan tiket travel</div>
            <span class="search-card__note">Harga transparan · Konfirmasi cepat</span>
        </div>
        <form action="<?= url('/reservasi') ?>" method="get" class="search-card__grid">
            <div class="field">
                <label for="home-origin">Dari</label>
                <select class="select" id="home-origin" name="origin" data-route-source required>
                    <option value="">Pilih kota asal</option>
                    <?php foreach ($origins as $origin): ?>
                        <option value="<?= e($origin) ?>" <?= ($_GET['origin'] ?? '') === $origin ? 'selected' : '' ?>><?= e($origin) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button class="search-card__swap" type="button" aria-label="Tukar asal dan tujuan" title="Tukar asal & tujuan"><?= icon('arrow-right') ?></button>
            <div class="field">
                <label for="home-destination">Ke</label>
                <select class="select" id="home-destination" name="destination" required>
                    <option value="">Pilih kota tujuan</option>
                    <?php foreach ($destinations as $destination): ?>
                        <option value="<?= e($destination) ?>" <?= ($_GET['destination'] ?? '') === $destination ? 'selected' : '' ?>><?= e($destination) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field field--date">
                <label for="home-date">Tanggal</label>
                <input class="input" type="date" id="home-date" name="date" min="<?= date('Y-m-d') ?>" value="<?= e($_GET['date'] ?? $tomorrow) ?>" required>
            </div>
            <div class="field field--passengers">
                <label for="home-passengers">Penumpang</label>
                <select class="select" id="home-passengers" name="passengers">
                    <?php for ($i = 1; $i <= 8; $i++): ?>
                        <option value="<?= $i ?>"><?= $i ?> orang</option>
                    <?php endfor; ?>
                </select>
            </div>
            <button class="btn btn--primary" type="submit"><?= icon('search') ?> Cari Tiket</button>
        </form>
        <div class="trust-bar">
            <div class="trust-item"><?= icon('shield') ?><div><strong>Aman & Berasuransi</strong><span>Armada berizin resmi</span></div></div>
            <div class="trust-item"><?= icon('map-pin') ?><div><strong>Jemput di Alamat</strong><span>Tanpa ke terminal</span></div></div>
            <div class="trust-item"><?= icon('sparkles') ?><div><strong>Fasilitas Premium</strong><span>Makan, snack, selimut</span></div></div>
            <div class="trust-item"><?= icon('phone') ?><div><strong>Layanan 24 Jam</strong><span>Tim siap membantu</span></div></div>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="section-head section-head--center" data-reveal>
            <span class="eyebrow">Layanan Kami</span>
            <h2>Satu solusi untuk setiap perjalanan.</h2>
            <p>Dari tiket travel antar provinsi hingga pengiriman paket kilat, semuanya bisa dipesan dalam satu platform.</p>
        </div>
        <div class="service-grid">
            <a class="service-card" href="<?= url('/reservasi') ?>" data-reveal>
                <img src="<?= asset('assets/images/sliders/hero-travel.jpg') ?>" alt="Tiket travel Bali Purnama 99" loading="lazy">
                <div class="service-card__body">
                    <span class="service-card__tag"><?= icon('ticket') ?> Travel Reguler</span>
                    <h3>Tiket Travel Antar Provinsi</h3>
                    <p>Rute Surabaya–Denpasar, Denpasar–Malang, dan Bali Utara dengan penjemputan langsung ke alamat Anda.</p>
                    <span class="service-card__link">Pesan tiket <?= icon('arrow-right') ?></span>
                </div>
            </a>
            <a class="service-card" href="<?= url('/rute') ?>" data-reveal="2">
                <img src="<?= asset('assets/images/fleet/royal.jpg') ?>" alt="Royal Class Bali Purnama 99" loading="lazy">
                <div class="service-card__body">
                    <span class="service-card__tag"><?= icon('sparkles') ?> Premium</span>
                    <h3>Royal & Signature Class</h3>
                    <p>Kabin lega dengan 9–14 kursi, reclining seat, dan fasilitas lengkap untuk perjalanan yang lebih tenang.</p>
                    <span class="service-card__link">Lihat kelas <?= icon('arrow-right') ?></span>
                </div>
            </a>
            <a class="service-card" href="<?= url('/kirim-paket') ?>" data-reveal="3">
                <img src="<?= asset('assets/images/fleet/express.jpg') ?>" alt="Bali Purnama Express" loading="lazy">
                <div class="service-card__body">
                    <span class="service-card__tag"><?= icon('package') ?> Express</span>
                    <h3>Kirim Paket Satu Malam</h3>
                    <p>Bali Purnama Express mengantar paket Surabaya–Bali dan sebaliknya dengan tracking resi online.</p>
                    <span class="service-card__link">Kirim paket <?= icon('arrow-right') ?></span>
                </div>
            </a>
        </div>
    </div>
</section>

<section class="section section--cream">
    <div class="container">
        <div class="section-head" data-reveal>
            <span class="eyebrow">Armada Kami</span>
            <h2>Kendaraan terbaru, kenyamanan yang terukur.</h2>
            <p>Setiap unit dirawat berkala, dilengkapi izin trayek, KPS, dan asuransi penumpang.</p>
        </div>
        <div class="fleet-grid">
            <?php foreach ($classes as $index => $class): ?>
                <article class="fleet-card" data-reveal="<?= $index + 1 ?>">
                    <div class="fleet-card__media">
                        <img src="<?= e(upload_url($class['image'])) ?>" alt="<?= e($class['name']) ?>" loading="lazy">
                        <span class="fleet-card__tag"><?= e($class['name']) ?></span>
                    </div>
                    <div class="fleet-card__body">
                        <h3><?= e($class['name']) ?></h3>
                        <p><?= e(excerpt_text($class['description'], 150)) ?></p>
                        <div class="fleet-card__meta">
                            <span><?= icon('users') ?> <?= (int) $class['seat_capacity'] ?> kursi</span>
                            <span><?= icon('sparkles') ?> AC ducting</span>
                            <span><?= icon('shield') ?> Asuransi</span>
                        </div>
                        <div class="fleet-card__foot">
                            <div class="fleet-card__price">
                                <small>Mulai dari</small>
                                <strong><?= $class['slug'] === 'royal-class' ? 'Rp 350.000' : ($class['slug'] === 'comfort-class' ? 'Rp 270.000' : 'Rp 150.000') ?></strong>
                            </div>
                            <a class="btn btn--outline btn--sm" href="<?= url('/rute') ?>">Detail <?= icon('arrow-right') ?></a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="split">
            <div class="split__media" data-reveal>
                <img src="<?= asset('assets/images/pages/about.jpg') ?>" alt="Perjalanan bersama Bali Purnama 99" loading="lazy">
                <div class="split__badge">
                    <?= icon('shield') ?>
                    <div><strong>Izin Trayek AJAP</strong><span>SK.516/AJ.204/DJPD/51010</span></div>
                </div>
            </div>
            <div class="split__content" data-reveal="2">
                <span class="eyebrow">Kenapa Memilih Kami</span>
                <h2 class="split__title">Perjalanan yang <em>tenang</em>, dari pintu ke pintu.</h2>
                <p class="split__lead">Kami memahami bahwa waktu dan kenyamanan Anda berharga. Karena itu setiap detail perjalanan kami rancang agar terasa mudah, aman, dan menyenangkan.</p>
                <div class="feature-list">
                    <div class="feature-item">
                        <span class="feature-item__num">01</span>
                        <div><strong>Aman & berasuransi</strong><p>Armada Isuzu Elf dan Hiace terbaru dengan izin trayek lengkap, KPS, serta asuransi penumpang.</p></div>
                    </div>
                    <div class="feature-item">
                        <span class="feature-item__num">02</span>
                        <div><strong>Nyaman sepanjang jalan</strong><p>Reclining seat, AC ducting per seat, selimut, bantal, LED TV, makan malam prasmanan, dan snack box.</p></div>
                    </div>
                    <div class="feature-item">
                        <span class="feature-item__num">03</span>
                        <div><strong>Ekonomis & tepat waktu</strong><p>Penjemputan langsung di alamat Anda dengan harga bersaing dan jadwal yang dapat diandalkan.</p></div>
                    </div>
                </div>
                <a class="btn btn--primary" href="<?= url('/tentang') ?>">Tentang Bali Purnama 99 <?= icon('arrow-right') ?></a>
            </div>
        </div>
    </div>
</section>

<section class="section section--cream">
    <div class="container">
        <div class="section-head" data-reveal>
            <span class="eyebrow">Rute Populer</span>
            <h2>Terhubung ke kota yang Anda tuju.</h2>
            <p>Harga sudah termasuk makan, snack box, dan biaya penyeberangan ferry.</p>
        </div>
        <div class="route-grid">
            <?php foreach ($routes as $index => $route): ?>
                <a class="route-card" href="<?= url('/reservasi?' . http_build_query(['origin' => $route['origin'], 'destination' => $route['destination'], 'date' => $tomorrow])) ?>" data-reveal="<?= ($index % 3) + 1 ?>">
                    <div class="route-card__top">
                        <div class="route-card__route"><?= icon('map-pin') ?> <?= e($route['origin']) ?> → <?= e($route['destination']) ?></div>
                    </div>
                    <div class="route-card__meta">
                        <span><?= icon('clock') ?> ± <?= (int) round(((int) $route['duration_minutes']) / 60) ?> jam</span>
                        <span><?= icon('route') ?> <?= (int) $route['distance_km'] ?> km</span>
                        <span><?= icon('calendar') ?> <?= (int) $route['schedule_count'] ?> jadwal</span>
                    </div>
                    <div class="route-card__foot">
                        <div class="route-card__price">
                            <small>Mulai dari</small>
                            <strong><?= rupiah($route['min_price']) ?></strong>
                            <span>/kursi</span>
                        </div>
                        <span class="route-card__arrow"><?= icon('arrow-right') ?></span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head section-head--center" data-reveal>
            <span class="eyebrow">Fasilitas</span>
            <h2>Semua yang Anda butuhkan di perjalanan.</h2>
        </div>
        <div class="facility-grid">
            <?php foreach ($facilities as $index => [$image, $label]): ?>
                <div class="facility" data-reveal="<?= ($index % 4) + 1 ?>">
                    <img src="<?= asset('assets/images/facilities/' . $image) ?>" alt="<?= e($label) ?>" loading="lazy">
                    <span><?= e($label) ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section--cream">
    <div class="container">
        <div class="section-head section-head--center" data-reveal>
            <span class="eyebrow">Testimoni</span>
            <h2>Cerita dari penumpang kami.</h2>
            <p>Kepercayaan Anda adalah alasan kami terus meningkatkan layanan.</p>
        </div>
        <div class="testimonial-grid">
            <?php foreach ($testimonials as $index => $item): ?>
                <article class="testimonial" data-reveal="<?= ($index % 3) + 1 ?>">
                    <div class="testimonial__quote">“</div>
                    <div class="stars">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <?= icon('star') ?>
                        <?php endfor; ?>
                    </div>
                    <p><?= e($item['content']) ?></p>
                    <div class="testimonial__author">
                        <span class="testimonial__avatar"><?= e(strtoupper(substr($item['name'], 0, 1))) ?></span>
                        <div><strong><?= e($item['name']) ?></strong><span><?= e($item['role']) ?></span></div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head" data-reveal>
            <span class="eyebrow">Informasi</span>
            <h2>Berita & panduan perjalanan.</h2>
        </div>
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
                        <p><?= e(excerpt_text($post['excerpt'] ?: $post['content'], 110)) ?></p>
                        <a class="link-arrow" href="<?= url('/blog/' . $post['slug']) ?>">Baca selengkapnya <?= icon('arrow-right') ?></a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section--cream">
    <div class="container">
        <div class="grid grid--2" style="align-items:start; gap:48px;">
            <div data-reveal>
                <span class="eyebrow">Panduan & Pertanyaan</span>
                <h2 style="font-family:var(--font-display);font-weight:500;font-size:clamp(1.8rem,3vw,2.6rem);">Hal yang sering ditanyakan.</h2>
                <p class="text-muted" style="max-width:420px;">Belum menemukan jawaban? Tim kami siap membantu melalui WhatsApp atau telepon setiap hari.</p>
                <a class="btn btn--primary" href="<?= url('/faq') ?>">Lihat semua FAQ <?= icon('arrow-right') ?></a>
            </div>
            <div class="faq-list" data-reveal="2">
                <?php foreach ($faqs as $faq): ?>
                    <details class="faq-item">
                        <summary><?= e($faq['question']) ?> <?= icon('chevron-down') ?></summary>
                        <div class="faq-item__body"><p><?= e($faq['answer']) ?></p></div>
                    </details>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="cta-band" data-reveal>
            <div>
                <span class="eyebrow" style="color:var(--gold);">Siap Berangkat?</span>
                <h2>Rencanakan perjalanan Anda hari ini.</h2>
                <p>Pesan tiket secara online dalam beberapa menit, atau hubungi tim kami untuk kebutuhan charter dan pengiriman paket.</p>
            </div>
            <div class="cta-band__actions">
                <a class="btn btn--gold btn--lg" href="<?= url('/reservasi') ?>">Pesan Tiket <?= icon('arrow-right') ?></a>
                <a class="btn btn--ghost-light" href="<?= e($waGeneral) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> Chat WhatsApp</a>
            </div>
        </div>
    </div>
</section>
