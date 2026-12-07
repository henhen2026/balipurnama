<?php
/** @var string $tagline */
$tagline = $tagline ?? 'Travel & Express';
echo brand_mark();
?>
<span class="brand__text">
    <strong>Bali Purnama <em>99</em></strong>
    <small><?= e($tagline) ?></small>
</span>
