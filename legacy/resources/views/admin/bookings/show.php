<?php
$isClosed = in_array($booking['status'], ['cancelled', 'expired', 'completed'], true);
?>
<div class="page-head">
    <div>
        <a class="link-arrow" href="<?= url('/admin/reservasi') ?>" style="margin-bottom:8px;"><?= icon('chevron-left') ?> Semua reservasi</a>
        <h1 style="font-size:1.35rem;"><?= e($booking['code']) ?></h1>
        <p><?= e($booking['passenger_name']) ?> · dibuat <?= tanggal_waktu($booking['created_at']) ?></p>
    </div>
    <div class="page-head__actions">
        <?= status_badge($booking['status']) ?>
        <?= status_badge($booking['payment_status']) ?>
        <a class="btn btn--outline btn--sm" href="<?= e(wa_link($waMessage, $booking['passenger_phone'])) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> WhatsApp</a>
        <button class="btn btn--outline btn--sm" type="button" data-print><?= icon('print') ?> Cetak</button>
    </div>
</div>

<div class="detail-grid">
    <div>
        <div class="panel">
            <div class="panel__head"><h2>Detail perjalanan</h2></div>
            <div class="panel__body">
                <div class="detail-list">
                    <div class="detail-row"><span>Rute</span><strong><?= e($booking['origin']) ?> → <?= e($booking['destination']) ?></strong></div>
                    <div class="detail-row"><span>Tanggal</span><strong><?= tanggal($booking['travel_date'], true) ?></strong></div>
                    <div class="detail-row"><span>Jam berangkat</span><strong><?= e(substr($booking['departure_time'], 0, 5)) ?><?= $booking['arrival_time'] ? ' · tiba ± ' . e(substr($booking['arrival_time'], 0, 5)) : '' ?></strong></div>
                    <div class="detail-row"><span>Kelas</span><strong><?= e($booking['class_name']) ?></strong></div>
                    <div class="detail-row"><span>Armada</span><strong><?= e($booking['fleet_name']) ?> (<?= e($booking['plate_number']) ?>)</strong></div>
                    <div class="detail-row"><span>Kursi</span><strong><?= e($booking['seat_numbers']) ?> · <?= (int) $booking['seats_count'] ?> kursi</strong></div>
                    <div class="detail-row"><span>Harga / kursi</span><strong><?= rupiah($booking['price_per_seat']) ?></strong></div>
                    <div class="detail-row"><span>Total</span><strong><?= rupiah($booking['total']) ?></strong></div>
                </div>
            </div>
        </div>

        <div class="panel">
            <div class="panel__head"><h2>Data penumpang</h2></div>
            <div class="panel__body">
                <div class="detail-list">
                    <div class="detail-row"><span>Nama</span><strong><?= e($booking['passenger_name']) ?></strong></div>
                    <div class="detail-row"><span>Telepon / WhatsApp</span><strong><?= e($booking['passenger_phone']) ?></strong></div>
                    <div class="detail-row"><span>Email</span><strong><?= e($booking['passenger_email'] ?: '-') ?></strong></div>
                    <div class="detail-row"><span>Pelanggan sejak</span><strong><?= $booking['customer_since'] ? tanggal($booking['customer_since']) : '-' ?></strong></div>
                    <div class="detail-row"><span>Penjemputan</span><strong style="max-width:60%;"><?= e($booking['pickup_address'] ?: '-') ?></strong></div>
                    <div class="detail-row"><span>Pengantaran</span><strong style="max-width:60%;"><?= e($booking['dropoff_address'] ?: '-') ?></strong></div>
                    <div class="detail-row"><span>Catatan</span><strong style="max-width:60%;"><?= e($booking['notes'] ?: '-') ?></strong></div>
                </div>
            </div>
        </div>

        <div class="panel">
            <div class="panel__head">
                <div><h2>Riwayat pembayaran</h2><p><?= count($payments) ?> entri</p></div>
            </div>
            <div class="panel__body panel__body--flush">
                <div class="table-wrap">
                    <table class="data-table">
                        <thead><tr><th>Tanggal</th><th>Pembayar</th><th>Jumlah</th><th>Metode</th><th>Status</th><th></th></tr></thead>
                        <tbody>
                            <?php if (!$payments): ?>
                                <tr><td colspan="6"><div class="empty-state" style="padding:26px;"><p>Belum ada pembayaran dikirim.</p></div></td></tr>
                            <?php endif; ?>
                            <?php foreach ($payments as $payment): ?>
                                <tr>
                                    <td><?= tanggal_waktu($payment['created_at']) ?></td>
                                    <td><?= e($payment['payer_name']) ?><span class="cell-sub"><?= e($payment['payer_phone']) ?></span></td>
                                    <td><strong><?= rupiah($payment['amount']) ?></strong></td>
                                    <td><?= e(ucfirst($payment['method'])) ?></td>
                                    <td><?= status_badge($payment['status']) ?><?= $payment['verifier'] ? '<span class="cell-sub">oleh ' . e($payment['verifier']) . '</span>' : '' ?></td>
                                    <td style="text-align:right;"><a class="icon-btn" href="<?= url('/admin/pembayaran/' . (int) $payment['id']) ?>" aria-label="Tinjau"><?= icon('eye') ?></a></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div>
        <div class="panel">
            <div class="panel__head"><h2>Tindakan</h2></div>
            <div class="panel__body">
                <div class="action-stack">
                    <?php if ($booking['status'] === 'pending'): ?>
                        <form action="<?= url('/admin/reservasi/' . (int) $booking['id'] . '/status') ?>" method="post">
                            <?= csrf_field() ?><input type="hidden" name="action" value="confirm">
                            <button class="btn btn--teal btn--block" type="submit"><?= icon('check') ?> Konfirmasi Reservasi</button>
                        </form>
                    <?php endif; ?>
                    <?php if ($booking['payment_status'] !== 'paid'): ?>
                        <form action="<?= url('/admin/reservasi/' . (int) $booking['id'] . '/status') ?>" method="post">
                            <?= csrf_field() ?><input type="hidden" name="action" value="mark_paid">
                            <button class="btn btn--outline btn--block" type="submit"><?= icon('wallet') ?> Tandai Sudah Dibayar</button>
                        </form>
                    <?php endif; ?>
                    <?php if ($booking['status'] === 'confirmed'): ?>
                        <form action="<?= url('/admin/reservasi/' . (int) $booking['id'] . '/status') ?>" method="post">
                            <?= csrf_field() ?><input type="hidden" name="action" value="complete">
                            <button class="btn btn--outline btn--block" type="submit"><?= icon('check') ?> Tandai Selesai</button>
                        </form>
                    <?php endif; ?>
                    <?php if (!$isClosed): ?>
                        <form action="<?= url('/admin/reservasi/' . (int) $booking['id'] . '/status') ?>" method="post" data-confirm="Batalkan reservasi ini? Kursi akan dilepas kembali.">
                            <?= csrf_field() ?><input type="hidden" name="action" value="cancel">
                            <button class="btn btn--danger btn--block" type="submit"><?= icon('x') ?> Batalkan Reservasi</button>
                        </form>
                        <form action="<?= url('/admin/reservasi/' . (int) $booking['id'] . '/status') ?>" method="post" data-confirm="Tandai reservasi ini kedaluwarsa? Kursi akan dilepas.">
                            <?= csrf_field() ?><input type="hidden" name="action" value="expire">
                            <button class="btn btn--outline btn--block" type="submit"><?= icon('clock') ?> Tandai Kedaluwarsa</button>
                        </form>
                    <?php endif; ?>
                    <?php if ($booking['payment_status'] === 'paid'): ?>
                        <form action="<?= url('/admin/reservasi/' . (int) $booking['id'] . '/status') ?>" method="post" data-confirm="Batalkan dan tandai dana dikembalikan?">
                            <?= csrf_field() ?><input type="hidden" name="action" value="refund">
                            <button class="btn btn--outline btn--block" type="submit"><?= icon('bank') ?> Batalkan & Refund</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="panel">
            <div class="panel__head"><h2>Ringkasan</h2></div>
            <div class="panel__body">
                <div class="detail-list">
                    <div class="detail-row"><span>Kode</span><strong class="cell-mono"><?= e($booking['code']) ?></strong></div>
                    <div class="detail-row"><span>Status</span><strong><?= status_badge($booking['status']) ?></strong></div>
                    <div class="detail-row"><span>Pembayaran</span><strong><?= status_badge($booking['payment_status']) ?></strong></div>
                    <div class="detail-row"><span>Total</span><strong><?= rupiah($booking['total']) ?></strong></div>
                    <div class="detail-row"><span>Dibuat</span><strong><?= tanggal_waktu($booking['created_at']) ?></strong></div>
                    <div class="detail-row"><span>Diperbarui</span><strong><?= tanggal_waktu($booking['updated_at']) ?></strong></div>
                </div>
                <div class="notice-box" style="margin-top:16px; font-size:.78rem;">
                    Menandai reservasi sebagai dibatalkan atau kedaluwarsa akan melepaskan kursi sehingga dapat dipesan pelanggan lain.
                </div>
            </div>
        </div>
    </div>
</div>
