<?php
$isEdit = $record !== null;
$base = '/admin/' . $resource;
$action = $isEdit ? $base . '/' . (int) $record['id'] : $base . '/simpan';
?>
<div class="page-head">
    <div>
        <a class="link-arrow" href="<?= url($base) ?>" style="margin-bottom:8px;"><?= icon('chevron-left') ?> Semua <?= e($config['title']) ?></a>
        <h1 style="font-size:1.35rem;"><?= $isEdit ? 'Edit' : 'Tambah' ?> <?= e($config['singular']) ?></h1>
        <p><?= e($config['description'] ?? '') ?></p>
    </div>
    <?php if ($isEdit): ?>
        <div class="page-head__actions">
            <span class="cell-sub">ID #<?= (int) $record['id'] ?></span>
        </div>
    <?php endif; ?>
</div>

<form class="admin-form" action="<?= url($action) ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>

    <div class="panel">
        <div class="panel__body">
            <div class="form-section">
                <div class="form-grid form-grid--2">
                    <?php foreach ($fields as $field):
                        $name = (string) $field['name'];
                        $type = (string) ($field['type'] ?? 'text');
                        $label = (string) ($field['label'] ?? $name);
                        $value = $field['value'] ?? '';
                        $error = (string) ($field['error'] ?? '');
                        $hint = (string) ($field['hint'] ?? '');
                        $required = str_contains((string) ($field['rules'] ?? ''), 'required') || !empty($field['required_on_create']) && !$isEdit;
                        $full = in_array($type, ['textarea', 'image'], true) || $name === 'content' || $name === 'answer';
                        $id = 'f_' . $name;
                        $describedBy = $hint !== '' ? $id . '_hint' : '';
                        ?>
                        <div class="field <?= $full ? 'field--full' : '' ?> <?= $error !== '' ? 'has-error' : '' ?>">
                            <?php if ($type === 'checkbox'): ?>
                                <label class="switch">
                                    <input type="checkbox" id="<?= e($id) ?>" name="<?= e($name) ?>" value="1" <?= !empty($value) ? 'checked' : '' ?>>
                                    <span class="switch__track"></span>
                                    <span><?= e($label) ?></span>
                                </label>
                            <?php else: ?>
                                <label for="<?= e($id) ?>"><?= e($label) ?><?= $required ? ' <span style="color:var(--danger);">*</span>' : '' ?></label>

                                <?php if ($type === 'textarea'): ?>
                                    <textarea class="textarea" id="<?= e($id) ?>" name="<?= e($name) ?>" rows="<?= (int) ($field['rows'] ?? 4) ?>" <?= $required ? 'required' : '' ?>><?= e((string) $value) ?></textarea>

                                <?php elseif ($type === 'select'): ?>
                                    <select class="select" id="<?= e($id) ?>" name="<?= e($name) ?>" <?= $required ? 'required' : '' ?>>
                                        <?php if (empty($field['required'])): ?><option value="">— Pilih <?= e(strtolower($label)) ?> —</option><?php endif; ?>
                                        <?php foreach (($field['options'] ?? []) as $optionValue => $optionLabel): ?>
                                            <option value="<?= e((string) $optionValue) ?>" <?= (string) $optionValue === (string) $value ? 'selected' : '' ?>><?= e((string) $optionLabel) ?></option>
                                        <?php endforeach; ?>
                                    </select>

                                <?php elseif ($type === 'image'): ?>
                                    <div style="display:flex; align-items:center; gap:16px; flex-wrap:wrap;">
                                        <?php $current = $isEdit ? ($record[$name] ?? '') : ''; ?>
                                        <img src="<?= e(upload_url($current)) ?>" alt="Pratinjau <?= e($label) ?>" style="width:150px; height:100px; object-fit:cover; border-radius:10px; border:1px solid var(--line);">
                                        <div style="flex:1; min-width:220px;">
                                            <input class="input" type="file" id="<?= e($id) ?>" name="<?= e($name) ?>" accept="image/jpeg,image/png,image/webp,image/gif">
                                            <?php if ($isEdit): ?><span class="hint">Biarkan kosong jika tidak ingin mengganti gambar.</span><?php endif; ?>
                                        </div>
                                    </div>

                                <?php elseif ($type === 'password'): ?>
                                    <input class="input" type="password" id="<?= e($id) ?>" name="<?= e($name) ?>" value="" autocomplete="new-password" <?= !$isEdit ? 'required minlength="8"' : '' ?>>

                                <?php elseif ($type === 'number'): ?>
                                    <input class="input" type="number" id="<?= e($id) ?>" name="<?= e($name) ?>" value="<?= e((string) $value) ?>" <?= $required ? 'required' : '' ?>>

                                <?php elseif ($type === 'time'): ?>
                                    <input class="input" type="time" id="<?= e($id) ?>" name="<?= e($name) ?>" value="<?= e(substr((string) $value, 0, 5)) ?>" <?= $required ? 'required' : '' ?>>

                                <?php elseif ($type === 'datetime'): ?>
                                    <input class="input" type="datetime-local" id="<?= e($id) ?>" name="<?= e($name) ?>" value="<?= e((string) $value) ?>" <?= $required ? 'required' : '' ?>>

                                <?php else: ?>
                                    <input class="input" type="text" id="<?= e($id) ?>" name="<?= e($name) ?>" value="<?= e((string) $value) ?>" <?= $required ? 'required' : '' ?> <?= !empty($field['auto_from']) ? 'data-slug-source="' . e((string) $field['auto_from']) . '"' : '' ?>>
                                <?php endif; ?>
                            <?php endif; ?>

                            <?php if ($hint !== ''): ?>
                                <span class="hint" id="<?= e($id) ?>_hint"><?= $hint /* trusted admin copy */ ?></span>
                            <?php endif; ?>
                            <?php if ($error !== ''): ?>
                                <span class="field-error"><?= e($error) ?></span>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <div style="display:flex; gap:12px; margin-top:24px; flex-wrap:wrap;">
        <button class="btn btn--primary" type="submit"><?= icon('check') ?> <?= $isEdit ? 'Simpan Perubahan' : 'Simpan ' . e($config['singular']) ?></button>
        <a class="btn btn--outline" href="<?= url($base) ?>">Batal</a>
        <?php if ($isEdit): ?>
            <button class="btn btn--danger" type="submit" form="deleteForm" style="margin-left:auto;"><?= icon('trash') ?> Hapus</button>
        <?php endif; ?>
    </div>
</form>

<?php if ($isEdit): ?>
    <form id="deleteForm" action="<?= url($base . '/' . (int) $record['id'] . '/hapus') ?>" method="post" data-confirm="Hapus <?= e(strtolower($config['singular'])) ?> ini? Tindakan ini tidak dapat dibatalkan." style="display:none;">
        <?= csrf_field() ?>
    </form>
<?php endif; ?>
