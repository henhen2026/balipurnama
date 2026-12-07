<?php $wa = wa_link('Halo, terima kasih telah menggunakan layanan Bali Purnama 99.'); ?>
<div class="page-head">
    <div>
        <h1>Pelanggan</h1>
        <p><?= number_format($total, 0, ',', '.') ?> pelanggan terdaftar dari reservasi.</p>
    </div>
</div>

<div class="panel">
    <div class="panel__body">
        <form class="filter-bar" action="<?= url('/admin/pelanggan') ?>" method="get">
            <div class="field field--grow">
                <label for="f-q">Cari pelanggan</label>
                <input class="input" type="text" id="f-q" name="q" value="<?= e($q) ?>" placeholder="Nama, telepon, atau email">
            </div>
            <button class="btn btn--primary" type="submit"><?= icon('search') ?> Cari</button>
            <?php if ($q !== ''): ?><a class="btn btn--outline" href="<?= url('/admin/pelanggan') ?>">Reset</a><?php endif; ?>
        </form>
    </div>
</div>

<div class="panel" style="margin-top:20px;">
    <div class="panel__body panel__body--flush">
        <div class="table-wrap">
            <table class="data-table">
                <thead><tr><th>Pelanggan</th><th>Kontak</th><th>Alamat</th><th>Reservasi</th><th>Total belanja</th><th>Perjalanan terakhir</th><th>Bergabung</th><th></th></tr></thead>
                <tbody>
                    <?php if (!$customers): ?>
                        <tr><td colspan="8"><div class="empty-state"><p>Belum ada pelanggan.</p></div></td></tr>
                    <?php endif; ?>
                    <?php foreach ($customers as $customer): ?>
                        <tr>
                            <td>
                                <strong><?= e($customer['name']) ?></strong>
                                <span class="cell-sub">#<?= (int) $customer['id'] ?></span>
                            </td>
                            <td>
                                <?= e($customer['phone']) ?>
                                <span class="cell-sub"><?= e($customer['email'] ?: '-') ?></span>
                            </td>
                            <td style="max-width:240px;"><?= e(excerpt_text($customer['address'], 60) ?: '-') ?></td>
                            <td><strong><?= (int) $customer['booking_count'] ?></strong> reservasi</td>
                            <td><strong><?= rupiah($customer['total_spend']) ?></strong></td>
                            <td><?= $customer['last_trip'] ? tanggal($customer['last_trip']) : '-' ?></td>
                            <td><?= tanggal($customer['created_at']) ?></td>
                            <td style="text-align:right;">
                                <a class="icon-btn" href="<?= e(wa_link('Halo ' . $customer['name'] . ', kami dari Bali Purnama 99.')) ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><?= icon('whatsapp') ?></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php require BASE_PATH . '/resources/views/partials/pagination.php'; ?>
    </div>
</div>
