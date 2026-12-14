<div class="flex flex-col items-center gap-3 rounded-card bg-white px-6 py-16 text-center shadow-card">
    <div class="grid h-20 w-20 place-items-center rounded-full bg-orange-tint text-orange-deep"><?= icon($icon ?? 'search-x', 36) ?></div>
    <h2 class="mt-2 text-2xl"><?= e($title) ?></h2>
    <p class="max-w-md text-base leading-relaxed text-muted"><?= e($text) ?></p>
<?php if (!empty($action)): ?>
    <a href="<?= $action ?>" class="btn btn-secondary mt-2"><?= e($actionLabel) ?></a>
<?php endif; ?>
</div>
