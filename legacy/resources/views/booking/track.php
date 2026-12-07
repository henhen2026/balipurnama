<?php
$stepOrder = ['pending', 'confirmed', 'completed'];
$currentIndex = $booking ? array_search($booking['status'], $stepOrder, true) : false;
$currentIndex = $currentIndex === false ? -1 : $currentIndex;
?>
<section class="page-hero">
    <div class="container">
        <nav class="breadcrumbs"><a href="<?= url('/') ?>">Beranda</a><?= icon('chevron-right') ?><span>Lacak Reservasi</span></nav>
        <h1 class="page-hero__title">Lacak reservasi</h1>
        <p class="page-hero__sub">Masukkan kode reservasi yang Anda terima saat pemesanan untuk melihat status dan detail perjalanan.</p>
    </div>
</section>

<div class="container">
    <div class="tracking-box">
        <form class="tracking-form" action="<?= url('/lacak') ?>" method="get">
            <div class="input-group" style="flex:1;">
                <?= icon('ticket') ?>
                <input class="input" type="text" name="code" value="<?= e($code) ?>" placeholder="Contoh: BP-240101-A1B2C3" aria-label="Kode reservasi" autocomplete="off" required>
            </div>
            <button class="btn btn--primary" type="submit"><?= icon('search') ?> Lacak</button>
        </form>
        <p class="text-muted" style="font-size:.76rem; margin:12px 0 0;">Kode reservasi tercantum pada halaman sukses pemesanan dan dapat Anda simpan atau cetak.</p>
    </div>
</div>

<section class="section" style="padding-top:56px;">
    <div class="container">
        <?php if ($notFound): ?>
            <div class="surface" style="max-width:620px; margin:0 auto;">
                <div class="empty-state">
                    <?= icon('ticket') ?>
                    <h3>Reservasi tidak ditemukan</h3>
                    <p>Kami tidak menemukan reservasi dengan kode <strong><?= e($code) ?></strong>. Periksa kembali kode Anda atau hubungi tim kami.</p>
                    <div style="display:flex; gap:10px; justify-content:center; flex-wrap:wrap; margin-top:18px;">
                        <a class="btn btn--outline btn--sm" href="<?= url('/reservasi') ?>">Pesan Tiket</a>
                        <a class="btn btn--primary btn--sm" href="<?= e(wa_link('Halo Bali Purnama 99, saya ingin menanyakan reservasi saya.')) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> Hubungi Kami</a>
                    </div>
                </div>
            </div>
        <?php elseif ($booking): ?>
            <div class="tracking-result">
                <div class="surface" style="overflow:hidden;">
                    <div class="tracking-number">
                        <div>
                            <small>Kode reservasi</small>
                            <strong><?= e($booking['code']) ?></strong>
                        </div>
                        <div style="display:flex; gap:8px; align-items:center;">
                            <?= status_badge($booking['status']) ?>
                            <button class="btn btn--ghost-light btn--sm" type="button" data-copy="<?= e($booking['code']) ?>">Salin</button>
                        </div>
                    </div>
                    <div class="tracking-meta">
                        <div class="info-row"><span>Rute</span><strong><?= e($booking['origin']) ?> → <?= e($booking['destination']) ?></strong></div>
                        <div class="info-row"><span>Keberangkatan</span><strong><?= tanggal($booking['travel_date'], true) ?> · <?= e(substr($booking['departure_time'], 0, 5)) ?></strong></div>
                        <div class="info-row"><span>Kelas</span><strong><?= e($booking['class_name']) ?></strong></div>
                        <div class="info-row"><span>Armada</span><strong><?= e($booking['fleet_name']) ?> (<?= e($booking['plate_number']) ?>)</strong></div>
                        <div class="info-row"><span>Kursi</span><strong><?= e($booking['seat_numbers']) ?></strong></div>
                        <div class="info-row"><span>Pembayaran</span><strong><?= status_badge($booking['payment_status']) ?></strong></div>
                        <div class="info-row"><span>Total</span><strong><?= rupiah($booking['total']) ?></strong></div>
                        <div class="info-row"><span>Penumpang</span><strong><?= e($booking['passenger_name']) ?></strong></div>
                    </div>
                    <div style="padding:0 22px 22px;">
                        <div class="notice-box">
                            <strong>Penjemputan:</strong> <?= e($booking['pickup_address'] ?: '-') ?><br>
                            <strong>Pengantaran:</strong> <?= e($booking['dropoff_address'] ?: '-') ?>
                        </div>
                    </div>
                </div>

                <aside style="display:flex; flex-direction:column; gap:18px;">
                    <div class="surface">
                        <div class="surface__head"><h3>Status perjalanan</h3></div>
                        <div class="surface__body">
                            <div class="timeline">
                                <?php
                                $steps = [
                                    ['label' => 'Reservasi dibuat', 'desc' => 'Kursi ditahan, menunggu pembayaran.', 'state' => 0],
                                    ['label' => 'Terkonfirmasi', 'desc' => 'Pembayaran terverifikasi, kursi dikunci.', 'state' => 1],
                                    ['label' => 'Perjalanan selesai', 'desc' => 'Anda telah tiba di tujuan.', 'state' => 2],
                                ];
                                foreach ($steps as $step):
                                    $state = $step['state'];
                                    if ($booking['status'] === 'cancelled' || $booking['status'] === 'expired') {
                                        $cls = $state === 0 ? 'is-done' : '';
                                    } else {
                                        $cls = $state < $currentIndex ? 'is-done' : ($state === $currentIndex ? 'is-active' : '');
                                    }
                                    ?>
                                    <div class="timeline-item <?= $cls ?>">
                                        <strong><?= e($step['label']) ?></strong>
                                        <p><?= e($step['desc']) ?></p>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <?php if ($booking['status'] === 'cancelled' || $booking['status'] === 'expired'): ?>
                                <div class="alert alert--danger" style="margin-top:14px; font-size:.8rem;"><?= icon('alert') ?><div>Reservasi ini telah <?= $booking['status'] === 'cancelled' ? 'dibatalkan' : 'kedaluwarsa' ?>.</div></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php if ($booking['payment_status'] === 'unpaid' || $booking['payment_status'] === 'waiting'): ?>
                        <div class="summary-card">
                            <div class="summary-card__body">
                                <?php if ($booking['payment_status'] === 'unpaid'): ?>
                                    <p style="font-size:.84rem; margin:0 0 12px;">Selesaikan pembayaran sebesar <strong><?= rupiah($booking['total']) ?></strong> untuk mengunci kursi Anda.</p>
                                <?php else: ?>
                                    <p style="font-size:.84rem; margin:0 0 12px;">Bukti pembayaran sedang menunggu verifikasi admin.</p>
                                <?php endif; ?>
                                <a class="btn btn--primary btn--block" href="<?= url('/konfirmasi-pembayaran?code=' . urlencode($booking['code'])) ?>">Konfirmasi Pembayaran</a>
                            </div>
                        </div>
                    <?php endif; ?>

                    <a class="btn btn--outline btn--block" href="<?= e(wa_link('Halo Bali Purnama 99, saya ingin menanyakan reservasi ' . $booking['code'] . '.')) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> Hubungi Admin</a>
                </aside>
            </div>

            <div style="display:flex; gap:10px; flex-wrap:wrap; justify-content:center; margin-top:26px;">
                <a class="btn btn--outline btn--sm" href="<?= url('/reservasi') ?>">Pesan Tiket Lagi</a>
                <a class="btn btn--outline btn--sm" href="<?= url('/tracking') ?>">Cek Resi Paket</a>
            </div>
        <?php else: ?>
            <div class="grid grid--3">
                <div class="surface" style="padding:24px;" data-reveal>
                    <span style="width:42px;height:42px;border-radius:11px;background:var(--teal-soft);color:var(--teal);display:grid;place-items:center;margin-bottom:14px;"><?= icon('ticket') ?></span>
                    <h3 style="font-size:1rem;">Kode unik</h3>
                    <p class="text-muted" style="font-size:.85rem; margin:0;">Setiap reservasi memiliki kode unik yang dapat dilacak kapan saja.</p>
                </div>
                <div class="surface" style="padding:24px;" data-reveal="2">
                    <span style="width:42px;height:42px;border-radius:11px;background:var(--gold-soft);color:var(--gold-dark);display:grid;place-items:center;margin-bottom:14px;"><?= icon('wallet') ?></span>
                    <h3 style="font-size:1rem;">Status pembayaran</h3>
                    <p class="text-muted" style="font-size:.85rem; margin:0;">Pantau apakah pembayaran Anda sudah diverifikasi oleh admin.</p>
                </div>
                <div class="surface" style="padding:24px;" data-reveal="3">
                    <span style="width:42px;height:42px;border-radius:11px;background:var(--info-soft);color:var(--info);display:grid;place-items:center;margin-bottom:14px;"><?= icon('clock') ?></span>
                    <h3 style="font-size:1rem;">Detail perjalanan</h3>
                    <p class="text-muted" style="font-size:.85rem; margin:0;">Lihat jadwal, kelas, armada, dan kursi yang Anda pesan.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
