<?php
$hasSecondBank = setting('bank2_name') && setting('bank2_number');
$methodOld = old('method', 'transfer');
?>
<section class="page-hero">
    <div class="container">
        <nav class="breadcrumbs"><a href="<?= url('/') ?>">Beranda</a><?= icon('chevron-right') ?><span>Konfirmasi Pembayaran</span></nav>
        <h1 class="page-hero__title">Konfirmasi pembayaran</h1>
        <p class="page-hero__sub">Sudah transfer? Unggah bukti pembayaran Anda agar reservasi tiket atau pengiriman paket segera kami verifikasi.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="payment-layout">
            <div>
                <div class="bank-card" data-reveal>
                    <div class="bank-card__label">Transfer ke rekening</div>
                    <div class="bank-card__name"><?= e(setting('bank_name', 'BCA')) ?></div>
                    <div class="bank-card__number"><?= e(setting('bank_number')) ?></div>
                    <div class="bank-card__holder">a.n. <?= e(setting('bank_holder')) ?></div>
                    <?php if ($hasSecondBank): ?>
                        <div style="margin-top:20px; padding-top:16px; border-top:1px solid rgba(255,255,255,.14);">
                            <div class="bank-card__name"><?= e(setting('bank2_name')) ?></div>
                            <div class="bank-card__number" style="font-size:1.3rem;"><?= e(setting('bank2_number')) ?></div>
                            <div class="bank-card__holder">a.n. <?= e(setting('bank2_holder')) ?></div>
                        </div>
                    <?php endif; ?>
                    <div class="bank-card__note"><?= e(setting('payment_note')) ?></div>
                </div>

                <div class="surface" style="margin-top:20px;" data-reveal="2">
                    <div class="surface__head"><h3><?= icon('info') ?> Panduan pembayaran</h3></div>
                    <div class="surface__body">
                        <ol class="legal-list">
                            <li>Transfer sesuai nominal total ke rekening di samping. Cantumkan kode reservasi/resi pada berita transfer bila memungkinkan.</li>
                            <li>Isi formulir konfirmasi dengan kode reservasi atau resi yang benar, lalu unggah bukti transfer (foto atau PDF).</li>
                            <li>Tim kami akan memverifikasi maksimal 1×24 jam pada hari kerja. Status dapat Anda pantau melalui halaman lacak.</li>
                            <li>Simpan bukti transfer sampai perjalanan atau pengiriman selesai sebagai cadangan.</li>
                        </ol>
                    </div>
                </div>
            </div>

            <div class="surface" data-reveal="2">
                <div class="surface__head">
                    <div>
                        <h3>Formulir konfirmasi</h3>
                        <p class="text-muted" style="font-size:.78rem; margin:4px 0 0;">Isi data sesuai bukti transfer Anda.</p>
                    </div>
                </div>
                <div class="surface__body">
                    <?php if ($reference): ?>
                        <div class="notice-box" style="margin-bottom:20px;">
                            <strong><?= e($reference['label']) ?></strong><br>
                            Total tagihan: <strong><?= rupiah($reference['total']) ?></strong>
                        </div>
                    <?php elseif ($code !== ''): ?>
                        <div class="alert alert--warning" style="margin-bottom:20px;">
                            <?= icon('alert') ?>
                            <div>Kode <strong><?= e($code) ?></strong> belum ditemukan. Periksa kembali atau tetap isi formulir &mdash; admin akan mencocokkan secara manual.</div>
                        </div>
                    <?php endif; ?>

                    <form action="<?= url('/konfirmasi-pembayaran') ?>" method="post" enctype="multipart/form-data" class="form-grid">
                        <?= csrf_field() ?>
                        <div class="field <?= error_for('code') ? 'has-error' : '' ?>">
                            <label for="pay-code">Kode reservasi / resi *</label>
                            <input class="input" type="text" id="pay-code" name="code" value="<?= e(old('code', $code ?: ($reference['code'] ?? ''))) ?>" placeholder="BP-240101-A1B2C3 / BPE-240101-A1B2C3" required maxlength="40" autocomplete="off">
                            <?php if (error_for('code')): ?><span class="field-error"><?= e(error_for('code')) ?></span><?php endif; ?>
                        </div>
                        <div class="form-grid form-grid--2">
                            <div class="field <?= error_for('payer_name') ? 'has-error' : '' ?>">
                                <label for="pay-name">Nama pemilik rekening *</label>
                                <input class="input" type="text" id="pay-name" name="payer_name" value="<?= e(old('payer_name')) ?>" required maxlength="120">
                                <?php if (error_for('payer_name')): ?><span class="field-error"><?= e(error_for('payer_name')) ?></span><?php endif; ?>
                            </div>
                            <div class="field <?= error_for('payer_phone') ? 'has-error' : '' ?>">
                                <label for="pay-phone">Nomor WhatsApp *</label>
                                <input class="input" type="tel" id="pay-phone" name="payer_phone" value="<?= e(old('payer_phone')) ?>" required maxlength="30">
                                <?php if (error_for('payer_phone')): ?><span class="field-error"><?= e(error_for('payer_phone')) ?></span><?php endif; ?>
                            </div>
                        </div>
                        <div class="form-grid form-grid--2">
                            <div class="field <?= error_for('amount') ? 'has-error' : '' ?>">
                                <label for="pay-amount">Jumlah transfer (Rp) *</label>
                                <input class="input" type="number" id="pay-amount" name="amount" value="<?= e(old('amount', $reference['total'] ?? '')) ?>" min="1" required>
                                <?php if (error_for('amount')): ?><span class="field-error"><?= e(error_for('amount')) ?></span><?php endif; ?>
                            </div>
                            <div class="field <?= error_for('method') ? 'has-error' : '' ?>">
                                <label for="pay-method">Metode *</label>
                                <select class="select" id="pay-method" name="method" required>
                                    <option value="transfer" <?= $methodOld === 'transfer' ? 'selected' : '' ?>>Transfer bank</option>
                                    <option value="ewallet" <?= $methodOld === 'ewallet' ? 'selected' : '' ?>>E-wallet</option>
                                    <option value="cash" <?= $methodOld === 'cash' ? 'selected' : '' ?>>Tunai</option>
                                </select>
                            </div>
                        </div>
                        <div class="field <?= error_for('proof') ? 'has-error' : '' ?>">
                            <label for="pay-proof">Bukti pembayaran (JPG, PNG, WEBP, PDF &mdash; maks. 5 MB)</label>
                            <input class="input" type="file" id="pay-proof" name="proof" accept="image/jpeg,image/png,image/webp,application/pdf">
                            <span class="hint">Untuk metode tunai, unggah tanda terima bila ada. Untuk transfer, bukti wajib dilampirkan.</span>
                            <?php if (error_for('proof')): ?><span class="field-error"><?= e(error_for('proof')) ?></span><?php endif; ?>
                        </div>
                        <div class="field">
                            <label for="pay-note">Catatan tambahan</label>
                            <textarea class="textarea" id="pay-note" name="note" rows="3" maxlength="500"><?= e(old('note')) ?></textarea>
                        </div>
                        <button class="btn btn--primary btn--block" type="submit"><?= icon('upload') ?> Kirim Konfirmasi</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
