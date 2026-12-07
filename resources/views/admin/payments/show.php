<?php
$isImage = $payment['proof_file'] && preg_match('/\.(jpg|jpeg|png|webp|gif)$/i', (string) $payment['proof_file']);
$isBooking = $payment['reference_type'] === 'booking';
?>
<div class="page-head">
    <div>
        <a class="link-arrow" href="<?= url('/admin/pembayaran') ?>" style="margin-bottom:8px;"><?= icon('chevron-left') ?> Semua pembayaran</a>
        <h1 style="font-size:1.35rem;"><?= e($payment['reference_code']) ?></h1>
        <p>Dikirim <?= tanggal_waktu($payment['created_at']) ?> oleh <?= e($payment['payer_name']) ?></p>
    </div>
    <div class="page-head__actions">
        <?= status_badge($payment['status']) ?>
        <?php if ($reference): ?>
            <a class="btn btn--outline btn--sm" href="<?= url('/admin/' . ($isBooking ? 'reservasi' : 'pengiriman') . '/' . (int) $reference['id']) ?>">Lihat <?= $isBooking ? 'Reservasi' : 'Pengiriman' ?></a>
        <?php endif; ?>
    </div>
</div>

<div class="detail-grid">
    <div>
        <div class="panel">
            <div class="panel__head"><h2>Detail pembayaran</h2></div>
            <div class="panel__body">
                <div class="detail-list">
                    <div class="detail-row"><span>Kode referensi</span><strong class="cell-mono"><?= e($payment['reference_code']) ?></strong></div>
                    <div class="detail-row"><span>Jenis</span><strong><?= $isBooking ? 'Reservasi tiket' : 'Pengiriman paket' ?></strong></div>
                    <div class="detail-row"><span>Nama pembayar</span><strong><?= e($payment['payer_name']) ?></strong></div>
                    <div class="detail-row"><span>Telepon</span><strong><?= e($payment['payer_phone']) ?></strong></div>
                    <div class="detail-row"><span>Jumlah transfer</span><strong><?= rupiah($payment['amount']) ?></strong></div>
                    <div class="detail-row"><span>Metode</span><strong><?= e(ucfirst($payment['method'])) ?></strong></div>
                    <div class="detail-row"><span>Status</span><strong><?= status_badge($payment['status']) ?></strong></div>
                    <?php if ($payment['verifier']): ?>
                        <div class="detail-row"><span>Diverifikasi oleh</span><strong><?= e($payment['verifier']) ?> · <?= tanggal_waktu($payment['verified_at']) ?></strong></div>
                    <?php endif; ?>
                    <?php if ($payment['admin_note']): ?>
                        <div class="detail-row"><span>Catatan admin</span><strong style="max-width:60%;"><?= e($payment['admin_note']) ?></strong></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="panel">
            <div class="panel__head">
                <div><h2>Bukti pembayaran</h2><p>Periksa kesesuaian nominal dan rekening tujuan.</p></div>
                <?php if ($payment['proof_file']): ?>
                    <a class="btn btn--outline btn--sm" href="<?= e(upload_url($payment['proof_file'])) ?>" target="_blank" rel="noopener"><?= icon('download') ?> Buka berkas</a>
                <?php endif; ?>
            </div>
            <div class="panel__body">
                <?php if (!$payment['proof_file']): ?>
                    <div class="empty-state" style="padding:30px;">
                        <?= icon('image') ?>
                        <p>Pembayaran ini tidak menyertakan bukti berkas (mis. tunai).</p>
                    </div>
                <?php elseif ($isImage): ?>
                    <a href="<?= e(upload_url($payment['proof_file'])) ?>" target="_blank" rel="noopener">
                        <img src="<?= e(upload_url($payment['proof_file'])) ?>" alt="Bukti pembayaran <?= e($payment['reference_code']) ?>" style="width:100%; border-radius:var(--radius-sm); border:1px solid var(--line); max-height:600px; object-fit:contain; background:#f7f9fa;">
                    </a>
                <?php else: ?>
                    <div class="notice-box">Bukti pembayaran berupa dokumen PDF. Klik tombol &ldquo;Buka berkas&rdquo; di atas untuk melihatnya.</div>
                <?php endif; ?>
            </div>
        </div>

        <?php if ($reference): ?>
            <div class="panel">
                <div class="panel__head"><h2>Referensi terkait</h2></div>
                <div class="panel__body">
                    <div class="detail-list">
                        <?php if ($isBooking): ?>
                            <div class="detail-row"><span>Rute</span><strong><?= e($reference['origin']) ?> → <?= e($reference['destination']) ?></strong></div>
                            <div class="detail-row"><span>Penumpang</span><strong><?= e($reference['passenger_name']) ?></strong></div>
                            <div class="detail-row"><span>Keberangkatan</span><strong><?= tanggal($reference['travel_date'], true) ?> · <?= e(substr($reference['departure_time'], 0, 5)) ?></strong></div>
                            <div class="detail-row"><span>Kursi</span><strong><?= e($reference['seat_numbers']) ?></strong></div>
                            <div class="detail-row"><span>Total tagihan</span><strong><?= rupiah($reference['total']) ?></strong></div>
                        <?php else: ?>
                            <div class="detail-row"><span>Rute</span><strong><?= e($reference['origin'] ?? '-') ?> → <?= e($reference['destination'] ?? '-') ?></strong></div>
                            <div class="detail-row"><span>Pengirim</span><strong><?= e($reference['sender_name']) ?></strong></div>
                            <div class="detail-row"><span>Penerima</span><strong><?= e($reference['receiver_name']) ?> · <?= e($reference['receiver_phone']) ?></strong></div>
                            <div class="detail-row"><span>Berat</span><strong><?= rtrim(rtrim(number_format((float) $reference['weight_kg'], 2, ',', '.'), '0'), ',') ?> kg</strong></div>
                            <div class="detail-row"><span>Total tagihan</span><strong><?= rupiah($reference['cost']) ?></strong></div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <div>
        <?php if ($payment['status'] === 'waiting'): ?>
            <div class="panel">
                <div class="panel__head"><h2>Verifikasi</h2></div>
                <div class="panel__body">
                    <p class="text-muted" style="font-size:.82rem;">Pastikan dana sudah masuk sebelum memverifikasi. Verifikasi akan menandai reservasi lunas dan terkonfirmasi.</p>
                    <form action="<?= url('/admin/pembayaran/' . (int) $payment['id'] . '/verifikasi') ?>" method="post" data-confirm="Verifikasi pembayaran ini sebagai sah?" style="margin-bottom:12px;">
                        <?= csrf_field() ?>
                        <button class="btn btn--teal btn--block" type="submit"><?= icon('check') ?> Verifikasi Pembayaran</button>
                    </form>
                    <form action="<?= url('/admin/pembayaran/' . (int) $payment['id'] . '/tolak') ?>" method="post" data-confirm="Tolak pembayaran ini?">
                        <?= csrf_field() ?>
                        <div class="field" style="margin-bottom:10px;">
                            <label for="admin-note">Alasan penolakan</label>
                            <textarea class="textarea" id="admin-note" name="admin_note" rows="3" maxlength="500" placeholder="Contoh: nominal tidak sesuai, bukti tidak terbaca."></textarea>
                        </div>
                        <button class="btn btn--danger btn--block" type="submit"><?= icon('x') ?> Tolak Pembayaran</button>
                    </form>
                </div>
            </div>
        <?php else: ?>
            <div class="panel">
                <div class="panel__head"><h2>Status peninjauan</h2></div>
                <div class="panel__body">
                    <p class="text-muted" style="font-size:.84rem;">Pembayaran ini telah <?= $payment['status'] === 'verified' ? 'diverifikasi' : 'ditolak' ?><?= $payment['verifier'] ? ' oleh ' . e($payment['verifier']) : '' ?>.</p>
                    <?php if ($payment['status'] === 'rejected'): ?>
                        <div class="alert alert--danger" style="font-size:.8rem;"><?= icon('alert') ?><div>Pelanggan dapat mengirim ulang bukti pembayaran baru.</div></div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

        <div class="panel">
            <div class="panel__head"><h2>Informasi</h2></div>
            <div class="panel__body">
                <div class="detail-list">
                    <div class="detail-row"><span>Dibuat</span><strong><?= tanggal_waktu($payment['created_at']) ?></strong></div>
                    <div class="detail-row"><span>ID pembayaran</span><strong>#<?= (int) $payment['id'] ?></strong></div>
                </div>
            </div>
        </div>
    </div>
</div>
