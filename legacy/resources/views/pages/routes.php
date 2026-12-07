<?php $tomorrow = date('Y-m-d', strtotime('+1 day')); ?>
<section class="page-hero">
    <div class="container">
        <nav class="breadcrumbs"><a href="<?= url('/') ?>">Beranda</a><?= icon('chevron-right') ?><span>Rute</span></nav>
        <h1 class="page-hero__title">Rute & jadwal perjalanan</h1>
        <p class="page-hero__sub">Pilih rute, kelas, dan jadwal yang paling sesuai. Semua harga sudah termasuk makan malam, snack box, dan biaya penyeberangan ferry.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head" data-reveal>
            <span class="eyebrow">Rute Aktif</span>
            <h2>Terhubung langsung, tanpa repot.</h2>
            <p>Penjemputan dilakukan di alamat Anda. Daftar area di halaman reservasi hanya patokan waktu, bukan titik naik wajib.</p>
        </div>

        <div style="display:flex; flex-direction:column; gap:24px;">
            <?php foreach ($routes as $index => $route):
                $tariffs = $tariffsByRoute[(int) $route['id']] ?? [];
                $times = $scheduleMap[(int) $route['id']] ?? [];
                ?>
                <article class="surface" data-reveal="<?= ($index % 3) + 1 ?>">
                    <div style="padding:24px 26px; border-bottom:1px solid var(--line); display:flex; align-items:flex-start; justify-content:space-between; gap:20px; flex-wrap:wrap;">
                        <div>
                            <div class="route-card__route" style="font-size:1.2rem; margin-bottom:6px;"><?= icon('map-pin') ?> <?= e($route['origin']) ?> <span style="color:var(--muted-2); font-weight:500;">→</span> <?= e($route['destination']) ?></div>
                            <div class="route-card__meta">
                                <span><?= icon('clock') ?> ± <?= (int) round(((int) $route['duration_minutes']) / 60) ?> jam</span>
                                <span><?= icon('route') ?> <?= (int) $route['distance_km'] ?> km</span>
                                <span><?= icon('calendar') ?> <?= count($times) ?> jadwal tersedia</span>
                            </div>
                            <?php if ($route['description']): ?><p class="text-muted" style="font-size:.88rem; margin:12px 0 0; max-width:620px;"><?= e($route['description']) ?></p><?php endif; ?>
                        </div>
                        <a class="btn btn--primary btn--sm" href="<?= url('/reservasi?' . http_build_query(['origin' => $route['origin'], 'destination' => $route['destination'], 'date' => $tomorrow])) ?>">Cari jadwal <?= icon('arrow-right') ?></a>
                    </div>
                    <div class="surface__body">
                        <div class="grid grid--2" style="gap:16px;">
                            <?php foreach ($tariffs as $tariff): ?>
                                <div style="border:1px solid var(--line); border-radius:var(--radius-sm); padding:18px; background:#fbfcfd;">
                                    <div style="display:flex; align-items:flex-start; justify-content:space-between; gap:14px; flex-wrap:wrap;">
                                        <div>
                                            <span class="badge badge--info"><?= e($tariff['class_name']) ?></span>
                                            <div style="font-size:1.35rem; font-weight:800; color:var(--navy); margin-top:10px; letter-spacing:-.02em;"><?= rupiah($tariff['price']) ?> <span style="font-size:.74rem; color:var(--muted-2); font-weight:500;">/kursi</span></div>
                                        </div>
                                        <a class="btn btn--outline btn--sm" href="<?= url('/reservasi?' . http_build_query(['origin' => $route['origin'], 'destination' => $route['destination'], 'class_id' => $tariff['class_id'], 'date' => $tomorrow])) ?>">Pesan</a>
                                    </div>
                                    <div style="display:flex; flex-wrap:wrap; gap:6px; margin-top:12px;">
                                        <?php foreach (array_filter(array_map('trim', explode(',', (string) $tariff['facilities']))) as $facility): ?>
                                            <span style="font-size:.7rem; color:#547083; background:#eef3f5; border-radius:5px; padding:3px 8px;"><?= e($facility) ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                    <?php if ($times): ?>
                                        <div style="margin-top:12px; padding-top:12px; border-top:1px dashed var(--line); font-size:.74rem; color:var(--muted);">
                                            <strong style="color:var(--navy);">Jam berangkat:</strong> <?= e(implode(' · ', $times)) ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section--cream">
    <div class="container">
        <div class="grid grid--3">
            <div class="surface" style="padding:26px;" data-reveal>
                <span style="width:44px;height:44px;border-radius:12px;background:var(--teal-soft);color:var(--teal);display:grid;place-items:center;margin-bottom:16px;"><?= icon('map-pin') ?></span>
                <h3 style="font-size:1.05rem;">Door to door</h3>
                <p class="text-muted" style="font-size:.87rem; margin:0;">Dijemput dan diantar langsung di alamat Anda, tanpa perlu ke terminal.</p>
            </div>
            <div class="surface" style="padding:26px;" data-reveal="2">
                <span style="width:44px;height:44px;border-radius:12px;background:var(--gold-soft);color:var(--gold-dark);display:grid;place-items:center;margin-bottom:16px;"><?= icon('clock') ?></span>
                <h3 style="font-size:1.05rem;">Jadwal malam</h3>
                <p class="text-muted" style="font-size:.87rem; margin:0;">Berangkat sore–malam agar Anda tiba di tujuan dengan waktu yang efisien.</p>
            </div>
            <div class="surface" style="padding:26px;" data-reveal="3">
                <span style="width:44px;height:44px;border-radius:12px;background:var(--info-soft);color:var(--info);display:grid;place-items:center;margin-bottom:16px;"><?= icon('shield') ?></span>
                <h3 style="font-size:1.05rem;">Aman & berizin</h3>
                <p class="text-muted" style="font-size:.87rem; margin:0;">Armada memiliki izin trayek AJAP, KPS, dan asuransi penumpang.</p>
            </div>
        </div>
    </div>
</section>
