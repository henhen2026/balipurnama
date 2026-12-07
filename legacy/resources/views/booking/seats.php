<?php
$baseUrl = url('/reservasi/data?' . http_build_query(['schedule_id' => (int) $schedule['id'], 'date' => $date, 'passengers' => $passengers]));
$bookedLookup = array_flip(array_map('strval', $bookedSeats));
?>
<section class="page-hero">
    <div class="container">
        <nav class="breadcrumbs"><a href="<?= url('/') ?>">Beranda</a><?= icon('chevron-right') ?><a href="<?= url('/reservasi') ?>">Reservasi</a><?= icon('chevron-right') ?><span>Pilih Kursi</span></nav>
        <h1 class="page-hero__title">Pilih kursi Anda</h1>
        <p class="page-hero__sub">Pilih <?= (int) $passengers ?> kursi pada denah di bawah. Kursi yang sudah terisi tidak dapat dipilih.</p>
    </div>
</section>

<section class="section" style="padding-top:44px;">
    <div class="container">
        <div class="steps">
            <span class="step is-done"><span class="step__dot"><?= icon('check') ?></span> Pilih jadwal</span>
            <span class="step__line"></span>
            <span class="step is-active"><span class="step__dot">2</span> Pilih kursi</span>
            <span class="step__line"></span>
            <span class="step"><span class="step__dot">3</span> Data penumpang</span>
            <span class="step__line"></span>
            <span class="step"><span class="step__dot">4</span> Selesai</span>
        </div>

        <div class="seat-layout">
            <div>
                <div class="surface" style="margin-bottom:20px;">
                    <div class="surface__body" style="display:flex; align-items:center; justify-content:space-between; gap:16px; flex-wrap:wrap;">
                        <div>
                            <strong style="font-size:1rem; color:var(--navy);"><?= e($schedule['origin']) ?> → <?= e($schedule['destination']) ?></strong>
                            <div class="text-muted" style="font-size:.82rem; margin-top:3px;"><?= tanggal($date, true) ?> · <?= e(substr($schedule['departure_time'], 0, 5)) ?> · <?= e($schedule['class_name']) ?></div>
                        </div>
                        <div style="text-align:right;">
                            <span class="badge badge--info"><?= e($schedule['fleet_name']) ?></span>
                            <div class="text-muted" style="font-size:.76rem; margin-top:4px;"><?= e($schedule['plate_number']) ?> · <?= (int) $schedule['capacity'] ?> kursi</div>
                        </div>
                    </div>
                </div>

                <div class="bus" data-seat-map data-required="<?= (int) $passengers ?>" data-price="<?= (int) $schedule['price'] ?>" data-schedule="<?= (int) $schedule['id'] ?>" data-date="<?= e($date) ?>">
                    <div class="bus__front">
                        <span class="bus__driver"><?= icon('user') ?> Driver</span>
                        <span class="bus__door">Pintu</span>
                        <span class="bus__wheel"><?= icon('settings') ?></span>
                    </div>
                    <div class="bus__rows">
                        <?php foreach ($seatGroups as $group): ?>
                            <div class="bus__row">
                                <div class="bus__side">
                                    <?php foreach ($group['left'] as $seat): ?>
                                        <?php $isBooked = isset($bookedLookup[$seat]); ?>
                                        <button class="seat <?= $isBooked ? 'is-booked' : '' ?>" type="button" data-seat="<?= e($seat) ?>" <?= $isBooked ? 'disabled aria-disabled="true"' : 'aria-pressed="false"' ?> aria-label="Kursi <?= e($seat) ?><?= $isBooked ? ' sudah terisi' : '' ?>"><?= e($seat) ?></button>
                                    <?php endforeach; ?>
                                </div>
                                <span class="bus__aisle"></span>
                                <div class="bus__side">
                                    <?php foreach ($group['right'] as $seat): ?>
                                        <?php $isBooked = isset($bookedLookup[$seat]); ?>
                                        <button class="seat <?= $isBooked ? 'is-booked' : '' ?>" type="button" data-seat="<?= e($seat) ?>" <?= $isBooked ? 'disabled aria-disabled="true"' : 'aria-pressed="false"' ?> aria-label="Kursi <?= e($seat) ?><?= $isBooked ? ' sudah terisi' : '' ?>"><?= e($seat) ?></button>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="seat-legend">
                        <span><i></i> Tersedia</span>
                        <span><i class="is-selected"></i> Dipilih</span>
                        <span><i class="is-booked"></i> Terisi</span>
                    </div>
                    <p class="selection-note" id="seatNote">Pilih <strong><?= (int) $passengers ?></strong> kursi untuk melanjutkan.</p>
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
                            <div class="info-row"><span>Tanggal</span><strong><?= tanggal($date) ?></strong></div>
                            <div class="info-row"><span>Kelas</span><strong><?= e($schedule['class_name']) ?></strong></div>
                            <div class="info-row"><span>Kursi dipilih</span><strong id="selectedSeats">Belum dipilih</strong></div>
                            <div class="info-row"><span>Jumlah</span><strong><span id="seatCount">0</span> kursi</strong></div>
                            <div class="info-row"><span>Harga / kursi</span><strong><?= rupiah($schedule['price']) ?></strong></div>
                        </div>
                    </div>
                    <div class="summary-card__foot">
                        <div class="summary-total">
                            <span>Total sementara</span>
                            <strong id="summaryTotal">Rp 0</strong>
                        </div>
                    </div>
                </div>

                <div class="summary-card">
                    <div class="summary-card__body">
                        <a class="btn btn--primary btn--block is-disabled" id="continueBooking" href="#" data-base="<?= e($baseUrl) ?>" aria-disabled="true" style="opacity:.6;">Lanjut Isi Data <?= icon('arrow-right') ?></a>
                        <a class="btn btn--outline btn--block" href="<?= url('/reservasi?' . http_build_query(['origin' => $schedule['origin'], 'destination' => $schedule['destination'], 'date' => $date, 'passengers' => $passengers, 'class_id' => (int) $schedule['class_id']])) ?>" style="margin-top:10px;"><?= icon('chevron-left') ?> Ubah Jadwal</a>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</section>
