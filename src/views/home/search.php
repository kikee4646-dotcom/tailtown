<div class="wrap page">
    <div class="mb-6 flex flex-wrap items-end justify-between gap-5 md:mb-8">
        <div>
            <h1 class="page-title"><?= $query === '' ? 'All pets and products' : 'Search results for “' . e($query) . '”' ?></h1>
            <p class="page-sub"><?= $query === '' ? 'Browse everything in the store.' : 'Pets and products that match your search.' ?></p>
        </div>
        <form action="index.php" method="get" role="search" class="flex w-full gap-3 md:w-auto">
            <input type="hidden" name="page" value="search">
            <label for="search-q" class="sr-only">Search pets and products</label>
            <div class="relative min-w-0 flex-1 md:w-80">
                <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-muted"><?= icon('search') ?></span>
                <input id="search-q" type="search" name="q" value="<?= e($query) ?>" placeholder="Search pets and products" class="field-input h-12 pl-11">
            </div>
            <button type="submit" class="btn btn-primary h-12">Search</button>
        </form>
    </div>
<?php if ($items): ?>
    <p class="mb-4 font-semibold" aria-live="polite"><?= count($items) === 1 ? '1 result' : count($items) . ' results' ?></p>
    <div class="grid grid-cols-2 gap-3 md:gap-6 lg:grid-cols-4">
<?php foreach ($items as $item): ?>
<?php partial('card', ['item' => $item]); ?>
<?php endforeach; ?>
    </div>
<?php else: ?>
<?php partial('empty', [
    'title' => 'No products found',
    'text' => 'We couldn’t find anything matching “' . $query . '”. Check the spelling or try another word.',
    'action' => url('search'),
    'actionLabel' => 'Clear search',
]); ?>
<?php endif; ?>
</div>
