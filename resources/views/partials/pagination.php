<?php
/** @var int $page */
/** @var int $pages */
if (($pages ?? 1) <= 1) {
    return;
}
$window = 2;
$start = max(1, $page - $window);
$end = min($pages, $page + $window);
?>
<div class="pagination">
    <span class="pagination__info">Halaman <?= (int) $page ?> dari <?= (int) $pages ?></span>
    <div class="pagination__links">
        <?php if ($page > 1): ?>
            <a class="page-link" href="<?= e(page_url($page - 1)) ?>" aria-label="Sebelumnya"><?= icon('chevron-left') ?></a>
        <?php endif; ?>
        <?php if ($start > 1): ?>
            <a class="page-link" href="<?= e(page_url(1)) ?>">1</a>
            <?php if ($start > 2): ?><span class="page-link" style="border:0;background:none;">…</span><?php endif; ?>
        <?php endif; ?>
        <?php for ($i = $start; $i <= $end; $i++): ?>
            <a class="page-link <?= $i === $page ? 'is-active' : '' ?>" href="<?= e(page_url($i)) ?>"><?= $i ?></a>
        <?php endfor; ?>
        <?php if ($end < $pages): ?>
            <?php if ($end < $pages - 1): ?><span class="page-link" style="border:0;background:none;">…</span><?php endif; ?>
            <a class="page-link" href="<?= e(page_url($pages)) ?>"><?= $pages ?></a>
        <?php endif; ?>
        <?php if ($page < $pages): ?>
            <a class="page-link" href="<?= e(page_url($page + 1)) ?>" aria-label="Berikutnya"><?= icon('chevron-right') ?></a>
        <?php endif; ?>
    </div>
</div>
