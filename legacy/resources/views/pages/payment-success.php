<?php $wa = wa_link('Halo Bali Purnama 99, saya sudah mengirim konfirmasi pembayaran untuk kode ' . ($code ?: '') . '.'); ?>
<section class="section">
    <div class="container">
        <div class="success-card">
            <div class="success-card__head">
                <div class="success-icon"><?= icon('check') ?></div>
                <h1>Konfirmasi terkirim</h1>
                <p>Terima kasih. Bukti pembayaran Anda sudah kami terima dan akan diverifikasi oleh admin.</p>
            </div>
            <div class="success-card__body">
                <?php if ($code): ?>
                    <div class="code-box">
                        <div>
                            <small>Kode reservasi / resi</small>
                            <strong><?= e($code) ?></strong>
                        </div>
                        <button type="button" data-copy="<?= e($code) ?>"><?= icon('download') ?> Salin kode</button>
                    </div>
                <?php endif; ?>

                <div class="alert alert--info">
                    <?= icon('info') ?>
                    <div>Proses verifikasi maksimal <strong>1×24 jam</strong> pada hari kerja. Anda akan dihubungi melalui WhatsApp setelah pembayaran diverifikasi.</div>
                </div>

                <div class="notice-box" style="margin-top:16px;">
                    <strong>Apa selanjutnya?</strong><br>
                    Pantau status reservasi melalui halaman <a href="<?= url('/lacak') ?>" style="color:var(--teal);font-weight:700;">Lacak Reservasi</a>, atau cek status paket di <a href="<?= url('/tracking') ?>" style="color:var(--teal);font-weight:700;">Cek Resi</a>. Simpan bukti transfer Anda sampai perjalanan selesai.
                </div>

                <div class="success-actions">
                    <a class="btn btn--primary" href="<?= url('/lacak' . ($code ? '?code=' . urlencode($code) : '')) ?>">Lacak Status <?= icon('arrow-right') ?></a>
                    <a class="btn btn--outline" href="<?= e($wa) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> Tanya Admin</a>
                    <a class="btn btn--outline" href="<?= url('/') ?>">Kembali ke Beranda</a>
                </div>
            </div>
        </div>
    </div>
</section>
