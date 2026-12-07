<?php
use App\Core\Flash;
$messages = Flash::pull();
if ($messages): ?>
<div class="flash-stack" role="status" aria-live="polite">
    <?php foreach ($messages as $message):
        $type = in_array($message['type'], ['success', 'error', 'info'], true) ? $message['type'] : 'info';
        $iconName = $type === 'success' ? 'check' : ($type === 'error' ? 'alert' : 'info');
        ?>
        <div class="flash flash--<?= e($type) ?>">
            <span class="flash__icon"><?= icon($iconName) ?></span>
            <span><?= e($message['message']) ?></span>
            <button type="button" class="flash__close" aria-label="Tutup notifikasi"><?= icon('x') ?></button>
        </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>
