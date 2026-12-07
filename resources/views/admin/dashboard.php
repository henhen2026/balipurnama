<?php
$today = date('Y-m-d');
?>
<div class="page-head">
    <div>
        <h1>Ringkasan hari ini</h1>
        <p><?= tanggal($today, true) ?> · Selamat datang kembali di dashboard <?= e(setting('site_name')) ?>.</p>
    </div>
    <div class="page-head__actions">
        <a class="btn btn--outline btn--sm" href="<?= url('/admin/reservasi/baru') ?>" style="display:none;"></a>
        <a class="btn btn--outline btn--sm" href="<?= url('/admin/reservasi') ?>"><?= icon('ticket') ?> Reservasi</a>
        <a class="btn btn--primary btn--sm" href="<?= url('/admin/pembayaran') ?>"><?= icon('wallet') ?> Verifikasi Pembayaran</a>
    </div>
</div>

<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-card__top"><span class="stat-card__label">Reservasi Hari Ini</span><span class="stat-card__icon"><?= icon('ticket') ?></span></div>
        <div class="stat-card__value"><?= number_format($stats['today_bookings'], 0, ',', '.') ?></div>
        <div class="stat-card__meta">Total <?= number_format($stats['total_bookings'], 0, ',', '.') ?> reservasi tercatat</div>
    </div>
    <div class="stat-card stat-card--gold">
        <div class="stat-card__top"><span class="stat-card__label">Menunggu Verifikasi</span><span class="stat-card__icon"><?= icon('wallet') ?></span></div>
        <div class="stat-card__value"><?= number_format($stats['pending_payments'], 0, ',', '.') ?></div>
        <div class="stat-card__meta">Bukti pembayaran perlu ditinjau</div>
    </div>
    <div class="stat-card stat-card--info">
        <div class="stat-card__top"><span class="stat-card__label">Pengiriman Aktif</span><span class="stat-card__icon"><?= icon('truck') ?></span></div>
        <div class="stat-card__value"><?= number_format($stats['active_shipments'], 0, ',', '.') ?></div>
        <div class="stat-card__meta">Total <?= number_format($stats['total_shipments'], 0, ',', '.') ?> paket</div>
    </div>
    <div class="stat-card">
        <div class="stat-card__top"><span class="stat-card__label">Pendapatan Bulan Ini</span><span class="stat-card__icon"><?= icon('bank') ?></span></div>
        <div class="stat-card__value" style="font-size:1.35rem;"><?= rupiah($stats['revenue_month']) ?></div>
        <div class="stat-card__meta">Dari reservasi berstatus lunas</div>
    </div>
</div>

<div class="panel-grid">
    <div class="panel">
        <div class="panel__head">
            <div><h2>Reservasi terbaru</h2><p>8 pemesanan terakhir yang masuk</p></div>
            <a class="link-arrow" href="<?= url('/admin/reservasi') ?>">Lihat semua <?= icon('arrow-right') ?></a>
        </div>
        <div class="panel__body panel__body--flush">
            <div class="table-wrap">
                <table class="data-table">
                    <thead><tr><th>Kode / Pelanggan</th><th>Rute</th><th>Tanggal</th><th>Total</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                        <?php if (!$recentBookings): ?>
                            <tr><td colspan="6"><div class="empty-state" style="padding:30px;"><p>Belum ada reservasi.</p></div></td></tr>
                        <?php endif; ?>
                        <?php foreach ($recentBookings as $booking): ?>
                            <tr>
                                <td>
                                    <strong class="cell-mono"><?= e($booking['code']) ?></strong>
                                    <span class="cell-sub"><?= e($booking['passenger_name']) ?></span>
                                </td>
                                <td><?= e($booking['origin']) ?> → <?= e($booking['destination']) ?><span class="cell-sub"><?= e($booking['class_name']) ?> · <?= e(substr($booking['departure_time'], 0, 5)) ?></span></td>
                                <td><?= tanggal($booking['travel_date']) ?></td>
                                <td><strong><?= rupiah($booking['total']) ?></strong></td>
                                <td><?= status_badge($booking['status']) ?><span class="cell-sub"><?= status_badge($booking['payment_status']) ?></span></td>
                                <td style="text-align:right;"><a class="icon-btn" href="<?= url('/admin/reservasi/' . (int) $booking['id']) ?>" aria-label="Detail"><?= icon('eye') ?></a></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div>
        <div class="panel">
            <div class="panel__head">
                <div><h2>Pendapatan 6 bulan</h2><p>Reservasi lunas</p></div>
            </div>
            <div class="panel__body">
                <div class="chart-bars">
                    <?php foreach ($chart as $item):
                        $height = (int) round(($item['value'] / $maxRevenue) * 100);
                        ?>
                        <div class="chart-bar" title="<?= e($item['label']) ?>: <?= rupiah($item['value']) ?>">
                            <span class="chart-bar__value"><?= $item['value'] > 0 ? number_format($item['value'] / 1000, 0, ',', '.') . 'rb' : '—' ?></span>
                            <div class="chart-bar__fill" style="height:<?= max(4, $height) ?>%;"></div>
                            <span class="chart-bar__label"><?= e($item['label']) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="panel">
            <div class="panel__head"><h2>Akses cepat</h2></div>
            <div class="panel__body">
                <div class="quick-links">
                    <a class="quick-link" href="<?= url('/admin/jadwal') ?>"><?= icon('clock') ?> Jadwal</a>
                    <a class="quick-link" href="<?= url('/admin/tarif') ?>"><?= icon('tag') ?> Tarif</a>
                    <a class="quick-link" href="<?= url('/admin/armada') ?>"><?= icon('truck') ?> Armada</a>
                    <a class="quick-link" href="<?= url('/admin/blog') ?>"><?= icon('edit') ?> Artikel</a>
                    <a class="quick-link" href="<?= url('/admin/pesan') ?>"><?= icon('message') ?> Pesan (<?= (int) $stats['new_messages'] ?>)</a>
                    <a class="quick-link" href="<?= url('/admin/pengaturan') ?>"><?= icon('settings') ?> Pengaturan</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="panel-grid">
    <div class="panel">
        <div class="panel__head">
            <div><h2>Pembayaran menunggu</h2><p>Perlu segera diverifikasi</p></div>
            <a class="link-arrow" href="<?= url('/admin/pembayaran?status=waiting') ?>">Semua <?= icon('arrow-right') ?></a>
        </div>
        <div class="panel__body panel__body--flush">
            <div class="table-wrap">
                <table class="data-table">
                    <thead><tr><th>Kode</th><th>Pembayar</th><th>Jumlah</th><th>Metode</th><th>Tanggal</th><th></th></tr></thead>
                    <tbody>
                        <?php if (!$pendingPayments): ?>
                            <tr><td colspan="6"><div class="empty-state" style="padding:30px;"><p>Tidak ada pembayaran menunggu.</p></div></td></tr>
                        <?php endif; ?>
                        <?php foreach ($pendingPayments as $payment): ?>
                            <tr>
                                <td><strong class="cell-mono"><?= e($payment['reference_code']) ?></strong><span class="cell-sub"><?= $payment['reference_type'] === 'booking' ? 'Reservasi' : 'Pengiriman' ?></span></td>
                                <td><?= e($payment['payer_name']) ?><span class="cell-sub"><?= e($payment['payer_phone']) ?></span></td>
                                <td><strong><?= rupiah($payment['amount']) ?></strong></td>
                                <td><?= e(ucfirst($payment['method'])) ?></td>
                                <td><?= tanggal($payment['created_at']) ?></td>
                                <td style="text-align:right;"><a class="btn btn--outline btn--sm" href="<?= url('/admin/pembayaran/' . (int) $payment['id']) ?>">Tinjau</a></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="panel">
        <div class="panel__head">
            <div><h2>Pengiriman aktif</h2><p>Paket dalam proses</p></div>
            <a class="link-arrow" href="<?= url('/admin/pengiriman') ?>">Semua <?= icon('arrow-right') ?></a>
        </div>
        <div class="panel__body panel__body--flush">
            <div class="table-wrap">
                <table class="data-table">
                    <thead><tr><th>Resi</th><th>Tujuan</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                        <?php if (!$activeShipments): ?>
                            <tr><td colspan="4"><div class="empty-state" style="padding:30px;"><p>Tidak ada pengiriman aktif.</p></div></td></tr>
                        <?php endif; ?>
                        <?php foreach ($activeShipments as $shipment): ?>
                            <tr>
                                <td><strong class="cell-mono"><?= e($shipment['tracking_code']) ?></strong><span class="cell-sub"><?= e($shipment['receiver_name']) ?></span></td>
                                <td><?= e($shipment['origin'] ?? '-') ?> → <?= e($shipment['destination'] ?? '-') ?></td>
                                <td><?= status_badge($shipment['status']) ?></td>
                                <td style="text-align:right;"><a class="icon-btn" href="<?= url('/admin/pengiriman/' . (int) $shipment['id']) ?>" aria-label="Detail"><?= icon('eye') ?></a></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
