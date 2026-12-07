<?php
$statusOptions = ['' => 'Semua status', 'waiting' => 'Menunggu verifikasi', 'verified' => 'Terverifikasi', 'rejected' => 'Ditolak'];
?>
<div class="page-head">
    <div>
        <h1>Pembayaran</h1>
        <p><?= number_format($total, 0, ',', '.') ?> pembayaran ditemukan.</p>
    </div>
</div>

<div class="panel">
    <div class="panel__body">
        <form class="filter-bar" action="<?= url('/admin/pembayaran') ?>" method="get">
            <div class="field field--grow">
                <label for="f-q">Cari</label>
                <input class="input" type="text" id="f-q" name="q" value="<?= e($q) ?>" placeholder="Kode referensi, nama, atau telepon">
            </div>
            <div class="field">
                <label for="f-status">Status</label>
                <select class="select" id="f-status" name="status">
                    <?php foreach ($statusOptions as $value => $label): ?>
                        <option value="<?= e($value) ?>" <?= $status === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button class="btn btn--primary" type="submit"><?= icon('filter') ?> Filter</button>
            <?php if ($q !== '' || $status !== ''): ?><a class="btn btn--outline" href="<?= url('/admin/pembayaran') ?>">Reset</a><?php endif; ?>
        </form>
    </div>
</div>

<div class="panel" style="margin-top:20px;">
    <div class="panel__body panel__body--flush">
        <div class="table-wrap">
            <table class="data-table">
                <thead><tr><th>Kode referensi</th><th>Pembayar</th><th>Jumlah</th><th>Metode</th><th>Bukti</th><th>Status</th><th>Tanggal</th><th></th></tr></thead>
                <tbody>
                    <?php if (!$payments): ?>
                        <tr><td colspan="8"><div class="empty-state"><p>Tidak ada pembayaran yang sesuai filter.</p></div></td></tr>
                    <?php endif; ?>
                    <?php foreach ($payments as $payment): ?>
                        <tr>
                            <td><strong class="cell-mono"><?= e($payment['reference_code']) ?></strong><span class="cell-sub"><?= $payment['reference_type'] === 'booking' ? 'Reservasi tiket' : 'Pengiriman paket' ?></span></td>
                            <td><?= e($payment['payer_name']) ?><span class="cell-sub"><?= e($payment['payer_phone']) ?></span></td>
                            <td><strong><?= rupiah($payment['amount']) ?></strong></td>
                            <td><?= e(ucfirst($payment['method'])) ?></td>
                            <td>
                                <?php if ($payment['proof_file']): ?>
                                    <a class="badge badge--info" href="<?= e(upload_url($payment['proof_file'])) ?>" target="_blank" rel="noopener"><?= icon('eye') ?> Lihat</a>
                                <?php else: ?>
                                    <span class="text-muted" style="font-size:.76rem;">-</span>
                                <?php endif; ?>
                            </td>
                            <td><?= status_badge($payment['status']) ?><?= $payment['verifier'] ? '<span class="cell-sub">oleh ' . e($payment['verifier']) . '</span>' : '' ?></td>
                            <td><?= tanggal_waktu($payment['created_at']) ?></td>
                            <td style="text-align:right;"><a class="btn btn--outline btn--sm" href="<?= url('/admin/pembayaran/' . (int) $payment['id']) ?>">Tinjau</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php require BASE_PATH . '/resources/views/partials/pagination.php'; ?>
    </div>
</div>
