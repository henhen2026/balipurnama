<?php
$seatList = implode(', ', $seats);
$wa = wa_link('Halo Bali Purnama 99, saya butuh bantuan mengisi data reservasi.');
?>
<section class="page-hero">
    <div class="container">
        <nav class="breadcrumbs"><a href="<?= url('/') ?>">Beranda</a><?= icon('chevron-right') ?><a href="<?= url('/reservasi') ?>">Reservasi</a><?= icon('chevron-right') ?><span>Data Penumpang</span></nav>
        <h1 class="page-hero__title">Data penumpang</h1>
        <p class="page-hero__sub">Lengkapi data dengan benar. Informasi penjemputan dan konfirmasi akan dikirim melalui WhatsApp.</p>
    </div>
</section>

<section class="section" style="padding-top:44px;">
    <div class="container">
        <div class="steps">
            <span class="step is-done"><span class="step__dot"><?= icon('check') ?></span> Pilih jadwal</span>
            <span class="step__line"></span>
            <span class="step is-done"><span class="step__dot"><?= icon('check') ?></span> Pilih kursi</span>
            <span class="step__line"></span>
            <span class="step is-active"><span class="step__dot">3</span> Data penumpang</span>
            <span class="step__line"></span>
            <span class="step"><span class="step__dot">4</span> Selesai</span>
        </div>

        <div class="booking-layout">
            <div>
                <div class="surface">
                    <div class="surface__head">
                        <div>
                            <h3>Informasi kontak & penjemputan</h3>
                            <p class="text-muted" style="font-size:.78rem; margin:4px 0 0;">Kolom bertanda * wajib diisi.</p>
                        </div>
                    </div>
                    <div class="surface__body">
                        <form action="<?= url('/reservasi') ?>" method="post" class="form-grid" id="bookingForm">
                            <?= csrf_field() ?>
                            <input type="hidden" name="schedule_id" value="<?= (int) $schedule['id'] ?>">
                            <input type="hidden" name="travel_date" value="<?= e($date) ?>">
                            <input type="hidden" name="seats" value="<?= e(implode(',', $seats)) ?>">

                            <div class="form-section">
                                <h3>Data penumpang utama</h3>
                                <p>Nama sesuai identitas yang akan digunakan saat perjalanan.</p>
                                <div class="form-grid">
                                    <div class="field <?= error_for('passenger_name') ? 'has-error' : '' ?>">
                                        <label for="passenger-name">Nama lengkap *</label>
                                        <input class="input" type="text" id="passenger-name" name="passenger_name" value="<?= e(old('passenger_name')) ?>" required maxlength="120" autocomplete="name">
                                        <?php if (error_for('passenger_name')): ?><span class="field-error"><?= e(error_for('passenger_name')) ?></span><?php endif; ?>
                                    </div>
                                    <div class="form-grid form-grid--2">
                                        <div class="field <?= error_for('passenger_phone') ? 'has-error' : '' ?>">
                                            <label for="passenger-phone">Nomor WhatsApp *</label>
                                            <input class="input" type="tel" id="passenger-phone" name="passenger_phone" value="<?= e(old('passenger_phone')) ?>" required maxlength="30" autocomplete="tel" placeholder="08xxxxxxxxxx">
                                            <?php if (error_for('passenger_phone')): ?><span class="field-error"><?= e(error_for('passenger_phone')) ?></span><?php endif; ?>
                                        </div>
                                        <div class="field <?= error_for('passenger_email') ? 'has-error' : '' ?>">
                                            <label for="passenger-email">Email (opsional)</label>
                                            <input class="input" type="email" id="passenger-email" name="passenger_email" value="<?= e(old('passenger_email')) ?>" maxlength="160" autocomplete="email">
                                            <?php if (error_for('passenger_email')): ?><span class="field-error"><?= e(error_for('passenger_email')) ?></span><?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-section">
                                <h3>Alamat penjemputan & pengantaran</h3>
                                <p>Sebutkan alamat selengkap mungkin beserta patokan agar kru mudah menemukan lokasi.</p>
                                <div class="form-grid">
                                    <div class="field <?= error_for('pickup_address') ? 'has-error' : '' ?>">
                                        <label for="pickup-address">Alamat penjemputan *</label>
                                        <textarea class="textarea" id="pickup-address" name="pickup_address" rows="3" required maxlength="400"><?= e(old('pickup_address')) ?></textarea>
                                        <?php if (error_for('pickup_address')): ?><span class="field-error"><?= e(error_for('pickup_address')) ?></span><?php endif; ?>
                                    </div>
                                    <div class="field <?= error_for('dropoff_address') ? 'has-error' : '' ?>">
                                        <label for="dropoff-address">Alamat pengantaran *</label>
                                        <textarea class="textarea" id="dropoff-address" name="dropoff_address" rows="3" required maxlength="400"><?= e(old('dropoff_address')) ?></textarea>
                                        <?php if (error_for('dropoff_address')): ?><span class="field-error"><?= e(error_for('dropoff_address')) ?></span><?php endif; ?>
                                    </div>
                                    <div class="field">
                                        <label for="booking-notes">Catatan tambahan</label>
                                        <textarea class="textarea" id="booking-notes" name="notes" rows="2" maxlength="500" placeholder="Contoh: membawa anak kecil, kursi roda, atau permintaan khusus."><?= e(old('notes')) ?></textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="form-section">
                                <label class="checkbox <?= error_for('agree') ? 'has-error' : '' ?>">
                                    <input type="checkbox" name="agree" value="1" <?= old('agree') ? 'checked' : '' ?> required>
                                    <span>Saya telah membaca dan menyetujui <a href="<?= url('/syarat-ketentuan') ?>" target="_blank" rel="noopener" style="color:var(--teal); font-weight:700;">syarat & ketentuan</a> serta kebijakan pembatalan Bali Purnama 99. Data yang saya isi benar dan dapat dipertanggungjawabkan.</span>
                                </label>
                                <?php if (error_for('agree')): ?><span class="field-error"><?= e(error_for('agree')) ?></span><?php endif; ?>
                            </div>

                            <div class="form-actions">
                                <button class="btn btn--primary btn--lg" type="submit">Buat Reservasi <?= icon('arrow-right') ?></button>
                                <a class="btn btn--outline" href="<?= url('/reservasi/kursi?' . http_build_query(['schedule_id' => (int) $schedule['id'], 'date' => $date, 'passengers' => count($seats)])) ?>"><?= icon('chevron-left') ?> Ubah Kursi</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <aside class="booking-sidebar">
                <div class="summary-card">
                    <div class="summary-card__head"><h3>Ringkasan perjalanan</h3></div>
                    <div class="summary-card__body">
                        <div class="summary-route">
                            <span class="summary-route__dot"></span>
                            <div>
                                <strong><?= e($schedule['origin']) ?></strong>
                                <small>Berangkat <?= e(substr($schedule['departure_time'], 0, 5)) ?></small>
                            </div>
                            <span class="summary-route__line"></span>
                            <span class="summary-route__dot"></span>
                            <div style="text-align:right;">
                                <strong><?= e($schedule['destination']) ?></strong>
                                <small><?= $schedule['arrival_time'] ? 'Tiba ± ' . e(substr($schedule['arrival_time'], 0, 5)) : 'Estimasi menyusul' ?></small>
                            </div>
                        </div>
                        <div class="info-list">
                            <div class="info-row"><span>Tanggal</span><strong><?= tanggal($date, true) ?></strong></div>
                            <div class="info-row"><span>Kelas</span><strong><?= e($schedule['class_name']) ?></strong></div>
                            <div class="info-row"><span>Armada</span><strong><?= e($schedule['fleet_name']) ?></strong></div>
                            <div class="info-row"><span>Kursi</span><strong><?= e($seatList) ?></strong></div>
                            <div class="info-row"><span>Harga / kursi</span><strong><?= rupiah($schedule['price']) ?></strong></div>
                            <div class="info-row"><span>Jumlah kursi</span><strong><?= count($seats) ?> kursi</strong></div>
                        </div>
                    </div>
                    <div class="summary-card__foot">
                        <div class="summary-total">
                            <span>Total pembayaran</span>
                            <strong><?= rupiah($total) ?></strong>
                        </div>
                        <p class="text-muted" style="font-size:.72rem; margin:10px 0 0;">Harga sudah termasuk makan, snack, dan biaya ferry.</p>
                    </div>
                </div>
                <div class="notice-box" style="font-size:.8rem;">
                    Reservasi akan berstatus <strong>menunggu pembayaran</strong>. Selesaikan pembayaran dan unggah bukti transfer agar kursi Anda terkonfirmasi.
                </div>
            </aside>
        </div>
    </div>
</section>
