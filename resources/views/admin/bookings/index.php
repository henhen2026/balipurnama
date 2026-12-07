<?php
$statusOptions = ['' => 'Semua status', 'pending' => 'Menunggu', 'confirmed' => 'Terkonfirmasi', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan', 'expired' => 'Kedaluwarsa'];
$paymentOptions = ['' => 'Semua pembayaran', 'unpaid' => 'Belum dibayar', 'waiting' => 'Menunggu verifikasi', 'paid' => 'Lunas', 'refunded' => 'Dikembalikan'];
?>
<div class="page-head">
    <div>
        <h1>Reservasi tiket</h1>
        <p><?= number_format($total, 0, ',', '.') ?> reservasi ditemukan.</p>
    </div>
</div>

<div class="panel">
    <div class="panel__body">
        <form class="filter-bar" action="<?= url('/admin/reservasi') ?>" method="get">
            <div class="field field--grow">
                <label for="f-q">Cari</label>
                <input class="input" type="text" id="f-q" name="q" value="<?= e($q) ?>" placeholder="Kode, nama, atau nomor telepon">
            </div>
            <div class="field">
                <label for="f-status">Status</label>
                <select class="select" id="f-status" name="status">
                    <?php foreach ($statusOptions as $value => $label): ?>
                        <option value="<?= e($value) ?>" <?= $status === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label for="f-payment">Pembayaran</label>
                <select class="select" id="f-payment" name="payment">
                    <?php foreach ($paymentOptions as $value => $label): ?>
                        <option value="<?= e($value) ?>" <?= $payment === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label for="f-date">Tanggal</label>
                <input class="input" type="date" id="f-date" name="date" value="<?= e($date) ?>">
            </div>
            <button class="btn btn--primary" type="submit"><?= icon('filter') ?> Filter</button>
            <?php if ($q !== '' || $status !== '' || $payment !== '' || $date !== ''): ?>
                <a class="btn btn--outline" href="<?= url('/admin/reservasi') ?>">Reset</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<div class="panel" style="margin-top:20px;">
    <div class="panel__body panel__body--flush">
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr><th>Kode / Pelanggan</th><th>Rute & jadwal</th><th>Kursi</th><th>Total</th><th>Status</th><th>Dibuat</th><th></th></tr>
                </thead>
                <tbody>
                    <?php if (!$bookings): ?>
                        <tr><td colspan="7"><div class="empty-state"><p>Tidak ada reservasi yang sesuai filter.</p></div></td></tr>
                    <?php endif; ?>
                    <?php foreach ($bookings as $booking): ?>
                        <tr>
                            <td>
                                <strong class="cell-mono"><?= e($booking['code']) ?></strong>
                                <span class="cell-sub"><?= e($booking['passenger_name']) ?> · <?= e($booking['passenger_phone']) ?></span>
                            </td>
                            <td>
                                <?= e($booking['origin']) ?> → <?= e($booking['destination']) ?>
                                <span class="cell-sub"><?= tanggal($booking['travel_date'], true) ?> · <?= e(substr($booking['departure_time'], 0, 5)) ?> · <?= e($booking['class_name']) ?></span>
                            </td>
                            <td><?= (int) $booking['seats_count'] ?><span class="cell-sub"><?= e($booking['seat_numbers']) ?></span></td>
                            <td><strong><?= rupiah($booking['total']) ?></strong></td>
                            <td><?= status_badge($booking['status']) ?><span class="cell-sub"><?= status_badge($booking['payment_status']) ?></span></td>
                            <td><?= tanggal($booking['created_at']) ?></td>
                            <td style="text-align:right;"><a class="icon-btn" href="<?= url('/admin/reservasi/' . (int) $booking['id']) ?>" aria-label="Detail reservasi"><?= icon('eye') ?></a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php require BASE_PATH . '/resources/views/partials/pagination.php'; ?>
    </div>
</div>
