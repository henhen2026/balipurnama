<?php
$hasSecondBank = setting('bank2_name') && setting('bank2_number');
$paymentLink = url('/konfirmasi-pembayaran?code=' . urlencode($booking['code']));
?>
<section class="section" style="padding-top:44px;">
    <div class="container">
        <div class="success-card">
            <div class="success-card__head">
                <div class="success-icon"><?= icon('check') ?></div>
                <h1>Reservasi berhasil dibuat</h1>
                <p>Terima kasih, <?= e($booking['passenger_name']) ?>. Simpan kode reservasi Anda dan selesaikan pembayaran.</p>
            </div>
            <div class="success-card__body">
                <div class="code-box">
                    <div>
                        <small>Kode reservasi</small>
                        <strong><?= e($booking['code']) ?></strong>
                    </div>
                    <button type="button" data-copy="<?= e($booking['code']) ?>"><?= icon('download') ?> Salin kode</button>
                </div>

                <div class="info-list">
                    <div class="info-row"><span>Status reservasi</span><strong><?= status_badge($booking['status']) ?></strong></div>
                    <div class="info-row"><span>Status pembayaran</span><strong><?= status_badge($booking['payment_status']) ?></strong></div>
                    <div class="info-row"><span>Rute</span><strong><?= e($booking['origin']) ?> → <?= e($booking['destination']) ?></strong></div>
                    <div class="info-row"><span>Keberangkatan</span><strong><?= tanggal($booking['travel_date'], true) ?> · <?= e(substr($booking['departure_time'], 0, 5)) ?></strong></div>
                    <div class="info-row"><span>Kelas & armada</span><strong><?= e($booking['class_name']) ?> · <?= e($booking['fleet_name']) ?></strong></div>
                    <div class="info-row"><span>Kursi</span><strong><?= e($booking['seat_numbers']) ?> (<?= (int) $booking['seats_count'] ?> kursi)</strong></div>
                    <div class="info-row"><span>Total pembayaran</span><strong><?= rupiah($booking['total']) ?></strong></div>
                    <div class="info-row"><span>Penjemputan</span><strong style="max-width:60%;"><?= e($booking['pickup_address']) ?></strong></div>
                    <div class="info-row"><span>Pengantaran</span><strong style="max-width:60%;"><?= e($booking['dropoff_address']) ?></strong></div>
                </div>

                <div class="payment-instructions">
                    <h3><?= icon('wallet') ?> Instruksi pembayaran</h3>
                    <p class="text-muted" style="font-size:.86rem;">Silakan transfer sebesar <strong style="color:var(--navy);"><?= rupiah($booking['total']) ?></strong> ke rekening berikut, lalu unggah bukti pembayaran.</p>
                    <div class="bank-line">
                        <div>
                            <strong><?= e(setting('bank_name', 'BCA')) ?> · <?= e(setting('bank_number')) ?></strong><br>
                            <span class="text-muted" style="font-size:.78rem;">a.n. <?= e(setting('bank_holder')) ?></span>
                        </div>
                        <button class="btn btn--outline btn--sm" type="button" data-copy="<?= e(setting('bank_number')) ?>">Salin</button>
                    </div>
                    <?php if ($hasSecondBank): ?>
                        <div class="bank-line" style="border-top:1px dashed var(--line);">
                            <div>
                                <strong><?= e(setting('bank2_name')) ?> · <?= e(setting('bank2_number')) ?></strong><br>
                                <span class="text-muted" style="font-size:.78rem;">a.n. <?= e(setting('bank2_holder')) ?></span>
                            </div>
                            <button class="btn btn--outline btn--sm" type="button" data-copy="<?= e(setting('bank2_number')) ?>">Salin</button>
                        </div>
                    <?php endif; ?>
                    <p class="text-muted" style="font-size:.78rem; margin:12px 0 0;">Cantumkan kode <strong><?= e($booking['code']) ?></strong> pada berita transfer agar proses verifikasi lebih cepat.</p>
                </div>

                <div class="success-actions">
                    <a class="btn btn--primary" href="<?= e($paymentLink) ?>">Konfirmasi Pembayaran <?= icon('arrow-right') ?></a>
                    <a class="btn btn--outline" href="<?= e(wa_link($waMessage)) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> Kirim ke WhatsApp</a>
                    <button class="btn btn--outline" type="button" data-print><?= icon('print') ?> Cetak</button>
                </div>

                <div class="notice-box no-print" style="margin-top:20px;">
                    <strong>Penting:</strong> Kursi Anda ditahan sementara. Jika pembayaran tidak dikonfirmasi dalam batas waktu yang ditentukan, reservasi dapat dibatalkan otomatis. Pantau status melalui halaman <a href="<?= url('/lacak?code=' . urlencode($booking['code'])) ?>" style="color:var(--teal); font-weight:700;">Lacak Reservasi</a>.
                </div>
            </div>
        </div>

        <div style="display:flex; gap:10px; justify-content:center; flex-wrap:wrap; margin-top:24px;" class="no-print;">
            <a class="btn btn--outline btn--sm" href="<?= url('/lacak?code=' . urlencode($booking['code'])) ?>">Lacak Reservasi</a>
            <a class="btn btn--outline btn--sm" href="<?= url('/reservasi') ?>">Pesan Tiket Lain</a>
            <a class="btn btn--outline btn--sm" href="<?= url('/') ?>">Kembali ke Beranda</a>
        </div>
    </div>
</section>
