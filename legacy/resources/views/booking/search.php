<?php $tomorrow = date('Y-m-d', strtotime('+1 day')); ?>
<section class="page-hero">
    <div class="container">
        <nav class="breadcrumbs"><a href="<?= url('/') ?>">Beranda</a><?= icon('chevron-right') ?><span>Reservasi</span></nav>
        <h1 class="page-hero__title">Pesan tiket travel</h1>
        <p class="page-hero__sub">Pilih rute, tanggal, dan kelas perjalanan. Kursi favorit Anda bisa dipilih pada langkah berikutnya.</p>
    </div>
</section>

<section class="section" style="padding-top:44px;">
    <div class="container">
        <div class="steps">
            <span class="step is-active"><span class="step__dot">1</span> Pilih jadwal</span>
            <span class="step__line"></span>
            <span class="step"><span class="step__dot">2</span> Pilih kursi</span>
            <span class="step__line"></span>
            <span class="step"><span class="step__dot">3</span> Data penumpang</span>
            <span class="step__line"></span>
            <span class="step"><span class="step__dot">4</span> Selesai</span>
        </div>

        <div class="search-panel">
            <form action="<?= url('/reservasi') ?>" method="get" class="search-panel__grid">
                <div class="field">
                    <label for="book-origin">Dari</label>
                    <select class="select" id="book-origin" name="origin" data-route-source required>
                        <option value="">Pilih kota asal</option>
                        <?php foreach ($origins as $item): ?>
                            <option value="<?= e($item) ?>" <?= $origin === $item ? 'selected' : '' ?>><?= e($item) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label for="book-destination">Ke</label>
                    <select class="select" id="book-destination" name="destination" required>
                        <option value="">Pilih kota tujuan</option>
                        <?php foreach ($destinations as $item): ?>
                            <option value="<?= e($item) ?>" <?= $destination === $item ? 'selected' : '' ?>><?= e($item) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label for="book-date">Tanggal berangkat</label>
                    <input class="input" type="date" id="book-date" name="date" min="<?= date('Y-m-d') ?>" value="<?= e($date ?: $tomorrow) ?>" required>
                </div>
                <div class="field">
                    <label for="book-passengers">Penumpang</label>
                    <select class="select" id="book-passengers" name="passengers">
                        <?php for ($i = 1; $i <= 10; $i++): ?>
                            <option value="<?= $i ?>" <?= (int) $passengers === $i ? 'selected' : '' ?>><?= $i ?> orang</option>
                        <?php endfor; ?>
                    </select>
                </div>
                <button class="btn btn--primary" type="submit"><?= icon('search') ?> Cari</button>
                <?php if ($classId > 0): ?>
                    <input type="hidden" name="class_id" value="<?= (int) $classId ?>">
                <?php endif; ?>
            </form>
            <?php if ($classes): ?>
                <div class="filter-pills" style="margin:16px 0 0;">
                    <?php
                    $currentQuery = ['origin' => $origin, 'destination' => $destination, 'date' => $date, 'passengers' => $passengers];
                    ?>
                    <a class="filter-pill <?= $classId === 0 ? 'is-active' : '' ?>" href="<?= url('/reservasi?' . http_build_query($currentQuery)) ?>">Semua kelas</a>
                    <?php foreach ($classes as $class): ?>
                        <a class="filter-pill <?= $classId === (int) $class['id'] ? 'is-active' : '' ?>" href="<?= url('/reservasi?' . http_build_query($currentQuery + ['class_id' => (int) $class['id']])) ?>"><?= e($class['name']) ?></a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <?php if ($searched): ?>
            <?php $availableCount = count(array_filter($results, fn ($r) => !$r['sold_out'])); ?>
            <div class="results-head">
                <div>
                    <h2><?= e($origin) ?> → <?= e($destination) ?></h2>
                    <p><?= tanggal($date, true) ?> · <?= (int) $passengers ?> penumpang · <?= $availableCount ?> jadwal tersedia</p>
                </div>
                <a class="link-arrow" href="<?= url('/rute') ?>">Lihat semua rute <?= icon('arrow-right') ?></a>
            </div>

            <?php if (!$results): ?>
                <div class="surface">
                    <div class="empty-state">
                        <?= icon('calendar') ?>
                        <h3>Tidak ada jadwal untuk rute ini</h3>
                        <p>Belum ada jadwal aktif untuk rute dan tanggal yang dipilih. Silakan coba tanggal lain atau hubungi tim kami untuk bantuan.</p>
                        <div style="display:flex; gap:10px; justify-content:center; flex-wrap:wrap; margin-top:16px;">
                            <a class="btn btn--outline btn--sm" href="<?= url('/reservasi') ?>">Ubah Pencarian</a>
                            <a class="btn btn--primary btn--sm" href="<?= e(wa_link('Halo Bali Purnama 99, saya ingin menanyakan jadwal travel.')) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> Tanya Jadwal</a>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="schedule-list">
                    <?php foreach ($results as $index => $schedule): ?>
                        <article class="schedule-card <?= !$schedule['enough'] ? 'is-disabled' : '' ?>" data-reveal="<?= ($index % 3) + 1 ?>">
                            <div class="schedule-card__time">
                                <strong><?= e(substr($schedule['departure_time'], 0, 5)) ?></strong>
                                <span>Berangkat</span>
                                <?php if ($schedule['arrival_time']): ?>
                                    <div style="margin-top:8px; font-size:.78rem; color:var(--muted);">Tiba ± <?= e(substr($schedule['arrival_time'], 0, 5)) ?></div>
                                <?php endif; ?>
                            </div>
                            <div class="schedule-card__body">
                                <div class="schedule-card__route">
                                    <?= icon('map-pin') ?> <?= e($schedule['origin']) ?> <span style="color:var(--muted-2); font-weight:500;">→</span> <?= e($schedule['destination']) ?>
                                </div>
                                <div style="font-size:.82rem; color:var(--muted);"><?= e($schedule['class_name']) ?> · <?= e($schedule['fleet_name']) ?> (<?= e($schedule['plate_number']) ?>)</div>
                                <div class="schedule-card__meta">
                                    <span><?= icon('clock') ?> ± <?= (int) round(((int) $schedule['duration_minutes']) / 60) ?> jam</span>
                                    <span><?= icon('route') ?> <?= (int) $schedule['distance_km'] ?> km</span>
                                    <span><?= icon('users') ?> <?= (int) $schedule['capacity'] ?> kursi</span>
                                    <?php if ($schedule['sold_out']): ?>
                                        <span class="low"><?= icon('alert') ?> Kursi habis</span>
                                    <?php elseif (!$schedule['enough']): ?>
                                        <span class="low"><?= icon('alert') ?> Sisa <?= (int) $schedule['remaining'] ?> kursi</span>
                                    <?php else: ?>
                                        <span><?= icon('check') ?> Sisa <?= (int) $schedule['remaining'] ?> kursi</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="schedule-card__action">
                                <div class="schedule-card__price">
                                    <strong><?= rupiah($schedule['price']) ?></strong>
                                    <span>/kursi</span>
                                </div>
                                <?php if ($schedule['enough']): ?>
                                    <a class="btn btn--primary btn--sm" href="<?= url('/reservasi/kursi?' . http_build_query(['schedule_id' => (int) $schedule['id'], 'date' => $date, 'passengers' => $passengers])) ?>">Pilih Kursi <?= icon('arrow-right') ?></a>
                                <?php else: ?>
                                    <button class="btn btn--outline btn--sm" type="button" disabled style="opacity:.6; cursor:not-allowed;">Tidak tersedia</button>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="grid grid--3" style="margin-top:8px;">
                <div class="surface" style="padding:24px;" data-reveal>
                    <span style="width:42px;height:42px;border-radius:11px;background:var(--teal-soft);color:var(--teal);display:grid;place-items:center;margin-bottom:14px;"><?= icon('search') ?></span>
                    <h3 style="font-size:1rem;">1. Cari jadwal</h3>
                    <p class="text-muted" style="font-size:.85rem; margin:0;">Pilih kota asal, tujuan, dan tanggal keberangkatan Anda.</p>
                </div>
                <div class="surface" style="padding:24px;" data-reveal="2">
                    <span style="width:42px;height:42px;border-radius:11px;background:var(--gold-soft);color:var(--gold-dark);display:grid;place-items:center;margin-bottom:14px;"><?= icon('ticket') ?></span>
                    <h3 style="font-size:1rem;">2. Pilih kursi</h3>
                    <p class="text-muted" style="font-size:.85rem; margin:0;">Tentukan nomor kursi favorit Anda pada denah kendaraan.</p>
                </div>
                <div class="surface" style="padding:24px;" data-reveal="3">
                    <span style="width:42px;height:42px;border-radius:11px;background:var(--info-soft);color:var(--info);display:grid;place-items:center;margin-bottom:14px;"><?= icon('check') ?></span>
                    <h3 style="font-size:1rem;">3. Konfirmasi</h3>
                    <p class="text-muted" style="font-size:.85rem; margin:0;">Lengkapi data penumpang dan selesaikan pembayaran.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
