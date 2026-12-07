<?php
$columns = $config['list'] ?? [];
$canSearch = !empty($config['search']);
$base = '/admin/' . $resource;

$renderCell = static function (array $column, array $row): string {
    $key = (string) ($column['key'] ?? '');
    $format = $column['format'] ?? 'text';
    $value = $row[$key] ?? null;

    switch ($format) {
        case 'image':
            if (!$value) {
                return '<span class="cell-sub">—</span>';
            }
            return '<img class="data-table__thumb" src="' . e(upload_url((string) $value)) . '" alt="" loading="lazy">';

        case 'bool':
            return !empty($value) ? status_badge('active') : status_badge('inactive');

        case 'badge':
            return $value !== null && $value !== '' ? status_badge((string) $value) : '<span class="cell-sub">—</span>';

        case 'money':
            return $value !== null && $value !== '' && (float) $value > 0
                ? '<strong>' . e(rupiah($value)) . '</strong>'
                : '<span class="cell-sub">—</span>';

        case 'km':
            return $value !== null && $value !== '' ? e(number_format((float) $value, 0, ',', '.')) . ' km' : '<span class="cell-sub">—</span>';

        case 'minutes':
            if ($value === null || $value === '') {
                return '<span class="cell-sub">—</span>';
            }
            $minutes = (int) $value;
            $hours = intdiv($minutes, 60);
            $rest = $minutes % 60;
            $label = $hours > 0 ? $hours . ' j' . ($rest > 0 ? ' ' . $rest . ' m' : '') : $minutes . ' m';
            return e($label);

        case 'kg':
            return $value !== null && $value !== '' ? e(rtrim(rtrim(number_format((float) $value, 2, ',', '.'), '0'), ',')) . ' kg' : '<span class="cell-sub">—</span>';

        case 'datetime':
            return e(tanggal_waktu($value !== null && $value !== '' ? (string) $value : null));

        case 'rating':
            $rating = (int) $value;
            $stars = '';
            for ($i = 1; $i <= 5; $i++) {
                $stars .= '<span style="color:' . ($i <= $rating ? '#d5a253' : '#dbe3e8') . ';">★</span>';
            }
            return $stars . ' <span class="cell-sub">' . $rating . '/5</span>';

        default:
            if ($value === null || $value === '') {
                return '<span class="cell-sub">—</span>';
            }
            return e((string) $value);
    }
};
?>
<div class="page-head">
    <div>
        <h1><?= e($config['title']) ?></h1>
        <p><?= e($config['description'] ?? '') ?> · <?= number_format($total, 0, ',', '.') ?> data.</p>
    </div>
    <div class="page-head__actions">
        <a class="btn btn--primary btn--sm" href="<?= url($base . '/baru') ?>"><?= icon('plus') ?> Tambah <?= e($config['singular']) ?></a>
    </div>
</div>

<?php if ($canSearch): ?>
    <div class="panel">
        <div class="panel__body">
            <form class="filter-bar" action="<?= url($base) ?>" method="get">
                <div class="field field--grow">
                    <label for="f-q">Cari</label>
                    <input class="input" type="text" id="f-q" name="q" value="<?= e($q) ?>" placeholder="Cari <?= e(strtolower($config['singular'])) ?>...">
                </div>
                <button class="btn btn--primary" type="submit"><?= icon('search') ?> Cari</button>
                <?php if ($q !== ''): ?>
                    <a class="btn btn--outline" href="<?= url($base) ?>">Reset</a>
                <?php endif; ?>
            </form>
        </div>
    </div>
<?php endif; ?>

<div class="panel" style="margin-top:<?= $canSearch ? '20px' : '0' ?>;">
    <div class="panel__body panel__body--flush">
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <?php foreach ($columns as $column): ?>
                            <th><?= e($column['label'] ?? $column['key']) ?></th>
                        <?php endforeach; ?>
                        <th style="text-align:right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!$rows): ?>
                        <tr>
                            <td colspan="<?= count($columns) + 1 ?>">
                                <div class="empty-state">
                                    <h3><?= $q !== '' ? 'Tidak ditemukan' : 'Belum ada data' ?></h3>
                                    <p><?= $q !== '' ? 'Coba kata kunci lain atau reset pencarian.' : 'Tambahkan ' . e(strtolower($config['singular'])) . ' pertama untuk mulai.' ?></p>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <?php foreach ($columns as $column): ?>
                                <td><?= $renderCell($column, $row) ?></td>
                            <?php endforeach; ?>
                            <td>
                                <div style="display:flex; gap:6px; justify-content:flex-end; align-items:center;">
                                    <a class="icon-btn" href="<?= url($base . '/' . (int) $row['id'] . '/edit') ?>" aria-label="Edit"><?= icon('edit') ?></a>
                                    <form action="<?= url($base . '/' . (int) $row['id'] . '/hapus') ?>" method="post" data-confirm="Hapus <?= e(strtolower($config['singular'])) ?> ini? Tindakan ini tidak dapat dibatalkan.">
                                        <?= csrf_field() ?>
                                        <button class="icon-btn icon-btn--danger" type="submit" aria-label="Hapus"><?= icon('trash') ?></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php require BASE_PATH . '/resources/views/partials/pagination.php'; ?>
    </div>
</div>
