<?php
$statusLabels = [
    'received' => 'Diterima di kantor',
    'in_transit' => 'Dalam perjalanan',
    'arrived' => 'Tiba di tujuan',
    'out_for_delivery' => 'Sedang diantar',
    'delivered' => 'Terkirim',
    'cancelled' => 'Dibatalkan',
];
?>
<div class="page-head">
    <div>
        <a class="link-arrow" href="<?= url('/admin/pengiriman') ?>" style="margin-bottom:8px;"><?= icon('chevron-left') ?> Semua pengiriman</a>
        <h1 style="font-size:1.35rem;"><?= e($shipment['tracking_code']) ?></h1>
        <p><?= e($shipment['sender_name']) ?> → <?= e($shipment['receiver_name']) ?> · <?= tanggal_waktu($shipment['created_at']) ?></p>
    </div>
    <div class="page-head__actions">
        <?= status_badge($shipment['status']) ?>
        <?= status_badge($shipment['payment_status']) ?>
        <a class="btn btn--outline btn--sm" href="<?= url('/tracking?code=' . urlencode($shipment['tracking_code'])) ?>" target="_blank" rel="noopener"><?= icon('eye') ?> Halaman Tracking</a>
        <a class="btn btn--outline btn--sm" href="<?= e(wa_link($waMessage, $shipment['receiver_phone'])) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> WhatsApp</a>
    </div>
</div>

<div class="detail-grid">
    <div>
        <div class="panel">
            <div class="panel__head"><h2>Detail paket</h2></div>
            <div class="panel__body">
                <div class="detail-list">
                    <div class="detail-row"><span>Resi</span><strong class="cell-mono"><?= e($shipment['tracking_code']) ?></strong></div>
                    <div class="detail-row"><span>Rute</span><strong><?= e($shipment['origin'] ?? '-') ?> → <?= e($shipment['destination'] ?? '-') ?></strong></div>
                    <div class="detail-row"><span>Layanan</span><strong><?= $shipment['service'] === 'express' ? 'Express (+50%)' : 'Reguler' ?></strong></div>
                    <div class="detail-row"><span>Berat</span><strong><?= rtrim(rtrim(number_format((float) $shipment['weight_kg'], 2, ',', '.'), '0'), ',') ?> kg</strong></div>
                    <div class="detail-row"><span>Barang</span><strong style="max-width:60%;"><?= e($shipment['item_description']) ?></strong></div>
                    <div class="detail-row"><span>Nilai barang</span><strong><?= $shipment['declared_value'] ? rupiah($shipment['declared_value']) : '-' ?></strong></div>
                    <div class="detail-row"><span>Biaya</span><strong><?= rupiah($shipment['cost']) ?></strong></div>
                    <div class="detail-row"><span>Catatan</span><strong style="max-width:60%;"><?= e($shipment['notes'] ?: '-') ?></strong></div>
                </div>
            </div>
        </div>

        <div class="panel">
            <div class="panel__head"><h2>Pengirim & penerima</h2></div>
            <div class="panel__body">
                <div class="grid grid--2" style="gap:24px;">
                    <div>
                        <div class="label" style="margin-bottom:10px;">Pengirim</div>
                        <div class="detail-list">
                            <div class="detail-row"><span>Nama</span><strong><?= e($shipment['sender_name']) ?></strong></div>
                            <div class="detail-row"><span>Telepon</span><strong><?= e($shipment['sender_phone']) ?></strong></div>
                            <div class="detail-row"><span>Alamat</span><strong style="max-width:60%;"><?= e($shipment['sender_address'] ?: '-') ?></strong></div>
                        </div>
                    </div>
                    <div>
                        <div class="label" style="margin-bottom:10px;">Penerima</div>
                        <div class="detail-list">
                            <div class="detail-row"><span>Nama</span><strong><?= e($shipment['receiver_name']) ?></strong></div>
                            <div class="detail-row"><span>Telepon</span><strong><?= e($shipment['receiver_phone']) ?></strong></div>
                            <div class="detail-row"><span>Alamat</span><strong style="max-width:60%;"><?= e($shipment['receiver_address'] ?: '-') ?></strong></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="panel">
            <div class="panel__head">
                <div><h2>Riwayat perjalanan</h2><p><?= count($events) ?> pembaruan status</p></div>
            </div>
            <div class="panel__body">
                <?php if ($events): ?>
                    <div class="timeline">
                        <?php foreach ($events as $index => $event): ?>
                            <div class="timeline-item <?= $index === 0 ? 'is-active' : 'is-done' ?>">
                                <strong><?= e($statusLabels[$event['status']] ?? ucfirst(str_replace('_', ' ', $event['status']))) ?></strong>
                                <span><?= tanggal_waktu($event['occurred_at']) ?><?= $event['location'] ? ' · ' . e($event['location']) : '' ?><?= $event['admin_name'] ? ' · oleh ' . e($event['admin_name']) : '' ?></span>
                                <?php if ($event['description']): ?><p><?= e($event['description']) ?></p><?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state" style="padding:26px;"><p>Belum ada riwayat.</p></div>
                <?php endif; ?>
            </div>
        </div>

        <div class="panel">
            <div class="panel__head"><h2>Pembayaran</h2></div>
            <div class="panel__body panel__body--flush">
                <div class="table-wrap">
                    <table class="data-table">
                        <thead><tr><th>Tanggal</th><th>Pembayar</th><th>Jumlah</th><th>Status</th><th></th></tr></thead>
                        <tbody>
                            <?php if (!$payments): ?>
                                <tr><td colspan="5"><div class="empty-state" style="padding:26px;"><p>Belum ada pembayaran.</p></div></td></tr>
                            <?php endif; ?>
                            <?php foreach ($payments as $payment): ?>
                                <tr>
                                    <td><?= tanggal_waktu($payment['created_at']) ?></td>
                                    <td><?= e($payment['payer_name']) ?><span class="cell-sub"><?= e(ucfirst($payment['method'])) ?></span></td>
                                    <td><strong><?= rupiah($payment['amount']) ?></strong></td>
                                    <td><?= status_badge($payment['status']) ?></td>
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
            <div class="panel__head"><h2>Perbarui status</h2></div>
            <div class="panel__body">
                <form action="<?= url('/admin/pengiriman/' . (int) $shipment['id'] . '/event') ?>" method="post" class="form-grid">
                    <?= csrf_field() ?>
                    <div class="field">
                        <label for="ev-status">Status baru *</label>
                        <select class="select" id="ev-status" name="status" required>
                            <?php foreach ($statuses as $status): ?>
                                <option value="<?= e($status) ?>" <?= $shipment['status'] === $status ? 'selected' : '' ?>><?= e($statusLabels[$status] ?? ucfirst($status)) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field">
                        <label for="ev-location">Lokasi</label>
                        <input class="input" type="text" id="ev-location" name="location" value="<?= e(old('location', $shipment['destination'] ?? '')) ?>" maxlength="160" placeholder="Contoh: Kantor Denpasar">
                    </div>
                    <div class="field">
                        <label for="ev-description">Keterangan *</label>
                        <textarea class="textarea" id="ev-description" name="description" rows="3" required maxlength="500" placeholder="Contoh: Paket tiba di kantor tujuan dan siap diantar."><?= e(old('description')) ?></textarea>
                    </div>
                    <div class="field">
                        <label for="ev-time">Waktu kejadian</label>
                        <input class="input" type="datetime-local" id="ev-time" name="occurred_at" value="<?= e(date('Y-m-d\TH:i')) ?>">
                    </div>
                    <button class="btn btn--teal btn--block" type="submit"><?= icon('check') ?> Simpan Status</button>
                </form>
            </div>
        </div>

        <div class="panel">
            <div class="panel__head"><h2>Edit data paket</h2></div>
            <div class="panel__body">
                <form action="<?= url('/admin/pengiriman/' . (int) $shipment['id'] . '/update') ?>" method="post" class="form-grid">
                    <?= csrf_field() ?>
                    <div class="field">
                        <label for="ed-receiver">Nama penerima *</label>
                        <input class="input" type="text" id="ed-receiver" name="receiver_name" value="<?= e(old('receiver_name', $shipment['receiver_name'])) ?>" required maxlength="120">
                    </div>
                    <div class="field">
                        <label for="ed-phone">Telepon penerima *</label>
                        <input class="input" type="tel" id="ed-phone" name="receiver_phone" value="<?= e(old('receiver_phone', $shipment['receiver_phone'])) ?>" required maxlength="30">
                    </div>
                    <div class="field">
                        <label for="ed-address">Alamat penerima *</label>
                        <textarea class="textarea" id="ed-address" name="receiver_address" rows="2" required maxlength="400"><?= e(old('receiver_address', $shipment['receiver_address'])) ?></textarea>
                    </div>
                    <div class="field">
                        <label for="ed-item">Deskripsi barang *</label>
                        <textarea class="textarea" id="ed-item" name="item_description" rows="2" required maxlength="400"><?= e(old('item_description', $shipment['item_description'])) ?></textarea>
                    </div>
                    <div class="form-grid form-grid--2">
                        <div class="field">
                            <label for="ed-weight">Berat (kg) *</label>
                            <input class="input" type="number" id="ed-weight" name="weight_kg" value="<?= e(old('weight_kg', $shipment['weight_kg'])) ?>" min="0.1" max="100" step="0.1" required>
                        </div>
                        <div class="field">
                            <label for="ed-cost">Biaya (Rp) *</label>
                            <input class="input" type="number" id="ed-cost" name="cost" value="<?= e(old('cost', $shipment['cost'])) ?>" min="0" required>
                        </div>
                    </div>
                    <div class="field">
                        <label for="ed-notes">Catatan</label>
                        <textarea class="textarea" id="ed-notes" name="notes" rows="2" maxlength="500"><?= e(old('notes', $shipment['notes'])) ?></textarea>
                    </div>
                    <button class="btn btn--primary btn--block" type="submit"><?= icon('edit') ?> Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </div>
</div>
