<?php
$statusOptions = ['' => 'Semua status', 'received' => 'Diterima', 'in_transit' => 'Dalam perjalanan', 'arrived' => 'Tiba', 'out_for_delivery' => 'Sedang diantar', 'delivered' => 'Terkirim', 'cancelled' => 'Dibatalkan'];
$paymentOptions = ['' => 'Semua pembayaran', 'unpaid' => 'Belum dibayar', 'waiting' => 'Menunggu verifikasi', 'paid' => 'Lunas'];
?>
<div class="page-head">
    <div>
        <h1>Pengiriman paket</h1>
        <p><?= number_format($total, 0, ',', '.') ?> pengiriman ditemukan.</p>
    </div>
</div>

<div class="panel">
    <div class="panel__body">
        <form class="filter-bar" action="<?= url('/admin/pengiriman') ?>" method="get">
            <div class="field field--grow">
                <label for="f-q">Cari</label>
                <input class="input" type="text" id="f-q" name="q" value="<?= e($q) ?>" placeholder="Resi, pengirim, penerima, atau telepon">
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
            <button class="btn btn--primary" type="submit"><?= icon('filter') ?> Filter</button>
            <?php if ($q !== '' || $status !== '' || $payment !== ''): ?><a class="btn btn--outline" href="<?= url('/admin/pengiriman') ?>">Reset</a><?php endif; ?>
        </form>
    </div>
</div>

<div class="panel" style="margin-top:20px;">
    <div class="panel__body panel__body--flush">
        <div class="table-wrap">
            <table class="data-table">
                <thead><tr><th>Resi / Penerima</th><th>Rute</th><th>Berat</th><th>Biaya</th><th>Status</th><th>Dibuat</th><th></th></tr></thead>
                <tbody>
                    <?php if (!$shipments): ?>
                        <tr><td colspan="7"><div class="empty-state"><p>Tidak ada pengiriman yang sesuai filter.</p></div></td></tr>
                    <?php endif; ?>
                    <?php foreach ($shipments as $shipment): ?>
                        <tr>
                            <td>
                                <strong class="cell-mono"><?= e($shipment['tracking_code']) ?></strong>
                                <span class="cell-sub"><?= e($shipment['receiver_name']) ?> · <?= e($shipment['receiver_phone']) ?></span>
                            </td>
                            <td><?= e($shipment['origin'] ?? '-') ?> → <?= e($shipment['destination'] ?? '-') ?><span class="cell-sub"><?= e($shipment['service'] === 'express' ? 'Express' : 'Reguler') ?></span></td>
                            <td><?= rtrim(rtrim(number_format((float) $shipment['weight_kg'], 2, ',', '.'), '0'), ',') ?> kg</td>
                            <td><strong><?= rupiah($shipment['cost']) ?></strong><span class="cell-sub"><?= status_badge($shipment['payment_status']) ?></span></td>
                            <td><?= status_badge($shipment['status']) ?></td>
                            <td><?= tanggal($shipment['created_at']) ?></td>
                            <td style="text-align:right;"><a class="icon-btn" href="<?= url('/admin/pengiriman/' . (int) $shipment['id']) ?>" aria-label="Detail pengiriman"><?= icon('eye') ?></a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php require BASE_PATH . '/resources/views/partials/pagination.php'; ?>
    </div>
</div>
