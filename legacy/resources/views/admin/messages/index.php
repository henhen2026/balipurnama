<?php
$statusOptions = ['' => 'Semua status', 'new' => 'Baru', 'read' => 'Dibaca', 'replied' => 'Dibalas'];
?>
<div class="page-head">
    <div>
        <h1>Pesan masuk</h1>
        <p><?= number_format($total, 0, ',', '.') ?> pesan ditemukan.</p>
    </div>
</div>

<div class="panel">
    <div class="panel__body">
        <form class="filter-bar" action="<?= url('/admin/pesan') ?>" method="get">
            <div class="field field--grow">
                <label for="f-q">Cari</label>
                <input class="input" type="text" id="f-q" name="q" value="<?= e($q) ?>" placeholder="Nama, email, telepon, atau subjek">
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
            <?php if ($q !== '' || $status !== ''): ?><a class="btn btn--outline" href="<?= url('/admin/pesan') ?>">Reset</a><?php endif; ?>
        </form>
    </div>
</div>

<div class="panel" style="margin-top:20px;">
    <div class="panel__body panel__body--flush">
        <div class="table-wrap">
            <table class="data-table">
                <thead><tr><th>Pengirim</th><th>Subjek</th><th>Pesan</th><th>Status</th><th>Tanggal</th><th></th></tr></thead>
                <tbody>
                    <?php if (!$messages): ?>
                        <tr><td colspan="6"><div class="empty-state"><p>Tidak ada pesan yang sesuai filter.</p></div></td></tr>
                    <?php endif; ?>
                    <?php foreach ($messages as $message): ?>
                        <tr>
                            <td>
                                <strong><?= e($message['name']) ?></strong>
                                <span class="cell-sub"><?= e($message['email'] ?: $message['phone']) ?></span>
                            </td>
                            <td><?= e($message['subject'] ?: '-') ?></td>
                            <td style="max-width:320px;"><?= e(excerpt_text($message['message'], 80)) ?></td>
                            <td><?= status_badge($message['status']) ?></td>
                            <td><?= tanggal_waktu($message['created_at']) ?></td>
                            <td style="text-align:right;"><a class="btn btn--outline btn--sm" href="<?= url('/admin/pesan/' . (int) $message['id']) ?>">Buka</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php require BASE_PATH . '/resources/views/partials/pagination.php'; ?>
    </div>
</div>
