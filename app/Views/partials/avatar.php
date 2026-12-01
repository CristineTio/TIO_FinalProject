<?php
$cls = $cls ?? 'avatar';
if (! empty($src)): ?>
    <img src="<?= base_url($src) ?>" alt="<?= esc($name ?? '') ?>" class="<?= $cls ?>" loading="lazy">
<?php else:
    $initials = strtoupper(implode('', array_map(static fn($p) => mb_substr($p, 0, 1), array_slice(preg_split('/\s+/', trim($name ?? '?')), 0, 2)))); ?>
    <span class="<?= $cls ?> ph"><?= esc($initials) ?></span>
<?php endif ?>
