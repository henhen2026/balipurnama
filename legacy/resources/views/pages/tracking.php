<?php
$wa = wa_link('Halo Bali Purnama Express, saya ingin menanyakan paket dengan resi ' . ($code ?: ''));
$statusSteps = [
    'received'         => 'Diterima di kantor',
    'in_transit'       => 'Dalam perjalanan',
    'arrived'          => 'Tiba di kota tujuan',
    'out_for_delivery' => 'Sedang diantar',
    'delivered'        => 'Terkirim',
];
?>
<section class="page-hero">
    <div class="container">
        <nav class="breadcrumbs"><a href="<?= url('/') ?>">Beranda</a><?= icon('chevron-right') ?><span>Cek Resi</span></nav>
        <h1 class="page-hero__title">Lacak paket Anda</h1>
        <p class="page-hero__sub">Masukkan kode resi Bali Purnama Express untuk melihat posisi dan status pengiriman secara real-time.</p>
    </div>
</section>

<div class="container">
    <div class="tracking-box">
        <form class="tracking-form" action="<?= url('/tracking') ?>" method="get">
            <div class="input-group" style="flex:1;">
                <?= icon('package') ?>
                <input class="input" type="text" name="code" value="<?= e($code) ?>" placeholder="Contoh: BPE-240101-A1B2C3" aria-label="Kode resi" autocomplete="off" required>
            </div>
            <button class="btn btn--primary" type="submit"><?= icon('search') ?> Lacak</button>
        </form>
        <p class="text-muted" style="font-size:.76rem; margin:12px 0 0;">Kode resi tercantum pada bukti pengiriman yang Anda terima setelah membuat pesanan.</p>
    </div>
</div>

<section class="section" style="padding-top:56px;">
    <div class="container">
        <?php if ($notFound): ?>
            <div class="surface" style="max-width:620px; margin:0 auto;">
                <div class="empty-state">
                    <?= icon('package') ?>
                    <h3>Resi tidak ditemukan</h3>
                    <p>Kami tidak menemukan paket dengan kode <strong><?= e($code) ?></strong>. Periksa kembali kode resi Anda atau hubungi tim kami.</p>
                    <div style="display:flex; gap:10px; justify-content:center; flex-wrap:wrap; margin-top:18px;">
                        <a class="btn btn--outline btn--sm" href="<?= url('/kirim-paket') ?>">Kirim Paket</a>
                        <a class="btn btn--primary btn--sm" href="<?= e($wa) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> Hubungi Kami</a>
                    </div>
                </div>
            </div>
        <?php elseif ($shipment): ?>
            <div class="tracking-result">
                <div class="surface" style="overflow:hidden;">
                    <div class="tracking-number">
                        <div>
                            <small>Nomor Resi</small>
                            <strong><?= e($shipment['tracking_code']) ?></strong>
                        </div>
                        <div style="display:flex; gap:8px; align-items:center;">
                            <?= status_badge($shipment['status']) ?>
                            <button class="btn btn--ghost-light btn--sm" type="button" data-copy="<?= e($shipment['tracking_code']) ?>">Salin</button>
                        </div>
                    </div>
                    <div class="tracking-meta">
                        <div class="info-row"><span>Rute</span><strong><?= e($shipment['origin'] ?? '-') ?> → <?= e($shipment['destination'] ?? '-') ?></strong></div>
                        <div class="info-row"><span>Layanan</span><strong><?= $shipment['service'] === 'express' ? 'Express (+50%)' : 'Reguler' ?></strong></div>
                        <div class="info-row"><span>Berat</span><strong><?= rtrim(rtrim(number_format((float) $shipment['weight_kg'], 2, ',', '.'), '0'), ',') ?> kg</strong></div>
                        <div class="info-row"><span>Biaya</span><strong><?= rupiah($shipment['cost']) ?></strong></div>
                        <div class="info-row"><span>Pembayaran</span><strong><?= status_badge($shipment['payment_status']) ?></strong></div>
                        <div class="info-row"><span>Tanggal kirim</span><strong><?= tanggal($shipment['created_at']) ?></strong></div>
                    </div>
                    <div style="padding:0 22px 22px;">
                        <div class="notice-box">
                            <strong>Barang:</strong> <?= e($shipment['item_description']) ?><br>
                            <strong>Penerima:</strong> <?= e($shipment['receiver_name']) ?> · <?= e($shipment['receiver_phone']) ?><br>
                            <?= e($shipment['receiver_address']) ?>
                        </div>
                    </div>
                </div>

                <div class="surface">
                    <div class="surface__head"><h3>Riwayat pengiriman</h3></div>
                    <div class="surface__body">
                        <?php if ($events): ?>
                            <div class="timeline">
                                <?php foreach ($events as $index => $event): ?>
                                    <div class="timeline-item <?= $index === 0 ? 'is-active' : 'is-done' ?>">
                                        <strong><?= e($statusSteps[$event['status']] ?? ucfirst(str_replace('_', ' ', $event['status']))) ?></strong>
                                        <span><?= tanggal_waktu($event['occurred_at']) ?><?= $event['location'] ? ' · ' . e($event['location']) : '' ?></span>
                                        <?php if ($event['description']): ?><p><?= e($event['description']) ?></p><?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <p class="text-muted" style="font-size:.86rem; margin:0;">Belum ada riwayat perjalanan untuk paket ini.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div style="display:flex; gap:10px; flex-wrap:wrap; justify-content:center; margin-top:26px;">
                <a class="btn btn--outline" href="<?= url('/konfirmasi-pembayaran?code=' . urlencode($shipment['tracking_code'])) ?>"><?= icon('wallet') ?> Konfirmasi Pembayaran</a>
                <a class="btn btn--primary" href="<?= e($wa) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> Tanya via WhatsApp</a>
            </div>
        <?php else: ?>
            <div class="grid grid--3">
                <div class="surface" style="padding:24px;" data-reveal>
                    <span style="width:42px;height:42px;border-radius:11px;background:var(--teal-soft);color:var(--teal);display:grid;place-items:center;margin-bottom:14px;"><?= icon('package') ?></span>
                    <h3 style="font-size:1rem;">Resi unik</h3>
                    <p class="text-muted" style="font-size:.85rem; margin:0;">Setiap paket mendapat kode resi unik yang dapat dilacak kapan saja.</p>
                </div>
                <div class="surface" style="padding:24px;" data-reveal="2">
                    <span style="width:42px;height:42px;border-radius:11px;background:var(--gold-soft);color:var(--gold-dark);display:grid;place-items:center;margin-bottom:14px;"><?= icon('truck') ?></span>
                    <h3 style="font-size:1rem;">Update berkala</h3>
                    <p class="text-muted" style="font-size:.85rem; margin:0;">Status diperbarui oleh petugas di setiap titik perjalanan paket Anda.</p>
                </div>
                <div class="surface" style="padding:24px;" data-reveal="3">
                    <span style="width:42px;height:42px;border-radius:11px;background:var(--info-soft);color:var(--info);display:grid;place-items:center;margin-bottom:14px;"><?= icon('shield') ?></span>
                    <h3 style="font-size:1rem;">Aman & terpantau</h3>
                    <p class="text-muted" style="font-size:.85rem; margin:0;">Paket ditangani tim berpengalaman dengan pencatatan serah-terima.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
