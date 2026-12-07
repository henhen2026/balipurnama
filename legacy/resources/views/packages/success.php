<?php $paymentLink = url('/konfirmasi-pembayaran?code=' . urlencode($shipment['tracking_code'])); ?>
<section class="section" style="padding-top:44px;">
    <div class="container">
        <div class="success-card">
            <div class="success-card__head">
                <div class="success-icon"><?= icon('check') ?></div>
                <h1>Pengiriman berhasil dibuat</h1>
                <p>Terima kasih. Simpan nomor resi Anda dan selesaikan pembayaran agar paket segera diproses.</p>
            </div>
            <div class="success-card__body">
                <div class="code-box">
                    <div>
                        <small>Nomor resi</small>
                        <strong><?= e($shipment['tracking_code']) ?></strong>
                    </div>
                    <button type="button" data-copy="<?= e($shipment['tracking_code']) ?>"><?= icon('download') ?> Salin resi</button>
                </div>

                <div class="info-list">
                    <div class="info-row"><span>Rute</span><strong><?= e($shipment['origin'] ?? '-') ?> → <?= e($shipment['destination'] ?? '-') ?></strong></div>
                    <div class="info-row"><span>Layanan</span><strong><?= $shipment['service'] === 'express' ? 'Express' : 'Reguler' ?></strong></div>
                    <div class="info-row"><span>Berat</span><strong><?= rtrim(rtrim(number_format((float) $shipment['weight_kg'], 2, ',', '.'), '0'), ',') ?> kg</strong></div>
                    <div class="info-row"><span>Barang</span><strong><?= e($shipment['item_description']) ?></strong></div>
                    <div class="info-row"><span>Pengirim</span><strong><?= e($shipment['sender_name']) ?></strong></div>
                    <div class="info-row"><span>Penerima</span><strong><?= e($shipment['receiver_name']) ?> · <?= e($shipment['receiver_phone']) ?></strong></div>
                    <div class="info-row"><span>Alamat penerima</span><strong style="max-width:60%;"><?= e($shipment['receiver_address']) ?></strong></div>
                    <div class="info-row"><span>Status</span><strong><?= status_badge($shipment['status']) ?></strong></div>
                    <div class="info-row"><span>Total biaya</span><strong><?= rupiah($shipment['cost']) ?></strong></div>
                </div>

                <div class="payment-instructions">
                    <h3><?= icon('wallet') ?> Instruksi pembayaran</h3>
                    <p class="text-muted" style="font-size:.86rem;">Transfer sebesar <strong style="color:var(--navy);"><?= rupiah($shipment['cost']) ?></strong> ke rekening berikut, lalu unggah bukti pembayaran.</p>
                    <div class="bank-line">
                        <div>
                            <strong><?= e(setting('bank_name', 'BCA')) ?> · <?= e(setting('bank_number')) ?></strong><br>
                            <span class="text-muted" style="font-size:.78rem;">a.n. <?= e(setting('bank_holder')) ?></span>
                        </div>
                        <button class="btn btn--outline btn--sm" type="button" data-copy="<?= e(setting('bank_number')) ?>">Salin</button>
                    </div>
                    <p class="text-muted" style="font-size:.78rem; margin:12px 0 0;">Cantumkan resi <strong><?= e($shipment['tracking_code']) ?></strong> pada berita transfer.</p>
                </div>

                <div class="success-actions">
                    <a class="btn btn--primary" href="<?= e($paymentLink) ?>">Konfirmasi Pembayaran <?= icon('arrow-right') ?></a>
                    <a class="btn btn--outline" href="<?= e(wa_link($waMessage)) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> Kirim ke WhatsApp</a>
                    <button class="btn btn--outline" type="button" data-print><?= icon('print') ?> Cetak</button>
                </div>

                <div class="notice-box no-print" style="margin-top:20px;">
                    Pantau status paket kapan saja melalui halaman <a href="<?= url('/tracking?code=' . urlencode($shipment['tracking_code'])) ?>" style="color:var(--teal); font-weight:700;">Cek Resi</a>. Simpan nomor resi ini sampai paket diterima.
                </div>
            </div>
        </div>

        <div style="display:flex; gap:10px; justify-content:center; flex-wrap:wrap; margin-top:24px;" class="no-print;">
            <a class="btn btn--outline btn--sm" href="<?= url('/tracking?code=' . urlencode($shipment['tracking_code'])) ?>">Cek Resi</a>
            <a class="btn btn--outline btn--sm" href="<?= url('/kirim-paket') ?>">Kirim Paket Lain</a>
            <a class="btn btn--outline btn--sm" href="<?= url('/') ?>">Kembali ke Beranda</a>
        </div>
    </div>
</section>
