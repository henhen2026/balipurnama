<?php $tomorrow = date('Y-m-d', strtotime('+1 day')); ?>
<section class="page-hero">
    <div class="container">
        <nav class="breadcrumbs"><a href="<?= url('/') ?>">Beranda</a><?= icon('chevron-right') ?><span>Tarif</span></nav>
        <h1 class="page-hero__title">Tarif yang transparan</h1>
        <p class="page-hero__sub">Harga normal untuk semua rute dan kelas. Harga dapat berubah pada hari raya atau high season — cek harga realtime di halaman reservasi.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="surface" data-reveal>
            <div class="surface__head">
                <div>
                    <h3>Daftar tarif tiket travel</h3>
                    <p class="text-muted" style="font-size:.8rem; margin:4px 0 0;">Termasuk makan 1x, snack box, dan biaya penyeberangan ferry.</p>
                </div>
                <a class="btn btn--primary btn--sm" href="<?= url('/reservasi') ?>">Pesan Tiket <?= icon('arrow-right') ?></a>
            </div>
            <div class="table-wrap">
                <table class="data-table" style="min-width:760px;">
                    <thead>
                        <tr><th>Rute</th><th>Kelas</th><th>Fasilitas</th><th>Tarif</th><th style="text-align:right;">Aksi</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tariffs as $tariff): ?>
                            <tr>
                                <td><strong><?= e($tariff['origin']) ?> → <?= e($tariff['destination']) ?></strong><span class="cell-sub"><?= (int) $tariff['distance_km'] ?> km</span></td>
                                <td><span class="badge badge--info"><?= e($tariff['class_name']) ?></span></td>
                                <td style="max-width:300px; font-size:.76rem; color:var(--muted);"><?= e($tariff['facilities']) ?></td>
                                <td><strong style="font-size:.98rem;"><?= rupiah($tariff['price']) ?></strong><span class="cell-sub">per kursi</span></td>
                                <td>
                                    <div class="table-actions">
                                        <a class="btn btn--outline btn--sm" href="<?= url('/reservasi?' . http_build_query(['origin' => $tariff['origin'], 'destination' => $tariff['destination'], 'class_id' => $tariff['class_id'], 'date' => $tomorrow])) ?>">Pesan</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="grid grid--2 mt-32">
            <div class="notice-box" data-reveal>
                <strong>Yang sudah termasuk dalam harga:</strong>
                <ul style="margin:10px 0 0; padding-left:18px; list-style:disc;">
                    <li style="list-style:disc; margin-bottom:4px;">Makan malam prasmanan 1x</li>
                    <li style="list-style:disc; margin-bottom:4px;">Snack box & air mineral</li>
                    <li style="list-style:disc; margin-bottom:4px;">Biaya penyeberangan kapal ferry</li>
                    <li style="list-style:disc;">Selimut, bantal, dan fasilitas armada</li>
                </ul>
            </div>
            <div class="surface" style="padding:24px;" data-reveal="2">
                <h3 style="font-size:1rem; display:flex; align-items:center; gap:8px;"><?= icon('package') ?> Tarif pengiriman paket</h3>
                <p class="text-muted" style="font-size:.86rem;">Bali Purnama Express melayani pengiriman paket mulai Rp 25.000 + Rp 8.000/kg. Hitung estimasi biaya paket Anda secara instan.</p>
                <a class="btn btn--teal btn--sm" href="<?= url('/kirim-paket') ?>">Hitung biaya paket <?= icon('arrow-right') ?></a>
            </div>
        </div>
    </div>
</section>
