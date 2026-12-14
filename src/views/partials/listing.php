<?php
$L = $listing;
$count = count($L['items']);
$activeFilters = count($L['selected']) + ($L['max'] < $L['limit'] ? 1 : 0);
$baseQuery = function (array $override = []) use ($L) {
    $q = [$L['param'] => $L['selected'], 'max' => $L['max'] < $L['limit'] ? $L['max'] : null, 'q' => $L['query'] !== '' ? $L['query'] : null];
    return url($L['page'], array_filter(array_merge($q, $override), fn ($v) => $v !== null && $v !== []));
};
?>
<div class="wrap page">
    <div class="mb-6 flex flex-wrap items-end justify-between gap-5 md:mb-8">
        <div>
            <h1 class="page-title"><?= e($L['title']) ?></h1>
            <p class="page-sub"><?= e($L['sub']) ?></p>
        </div>
        <form action="index.php" method="get" role="search" class="flex w-full gap-3 md:w-auto">
            <input type="hidden" name="page" value="<?= $L['page'] ?>">
<?php foreach ($L['selected'] as $g): ?>
            <input type="hidden" name="<?= $L['param'] ?>[]" value="<?= e($g) ?>">
<?php endforeach; ?>
<?php if ($L['max'] < $L['limit']): ?>
            <input type="hidden" name="max" value="<?= (int) $L['max'] ?>">
<?php endif; ?>
            <label for="list-q" class="sr-only">Search <?= $L['noun'] ?></label>
            <div class="relative min-w-0 flex-1 md:w-80">
                <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-muted"><?= icon('search') ?></span>
                <input id="list-q" type="search" name="q" value="<?= e($L['query']) ?>" placeholder="<?= e($L['placeholder']) ?>" class="field-input h-12 pl-11">
            </div>
            <button type="submit" class="btn btn-primary h-12">Search</button>
        </form>
    </div>
    <div class="mb-4 flex items-center justify-between gap-3 md:hidden">
        <button type="button" class="inline-flex h-11 items-center gap-2 rounded-btn border-2 border-teal bg-white px-4 font-semibold text-teal" aria-haspopup="dialog" data-filter-open>
            <?= icon('filter', 18) ?>Filter
<?php if ($activeFilters): ?>
            <span class="grid h-[22px] min-w-[22px] place-items-center rounded-full bg-teal px-1.5 text-xs text-white"><?= $activeFilters ?><span class="sr-only"> active</span></span>
<?php endif; ?>
        </button>
        <span class="text-sm text-muted">Showing <?= $count ?> of <?= $L['total'] ?> <?= $L['noun'] ?></span>
    </div>
    <div class="grid items-start gap-6 md:gap-8 md:grid-cols-[240px_minmax(0,1fr)] lg:grid-cols-[264px_minmax(0,1fr)]">
        <div class="filter-backdrop fixed inset-0 z-[65] hidden bg-ink/45 md:hidden" data-filter-backdrop></div>
        <aside class="filter-panel hidden rounded-card bg-white p-6 shadow-card md:sticky md:top-6 md:block" aria-label="Filters" data-filter-panel>
            <form action="index.php" method="get">
                <input type="hidden" name="page" value="<?= $L['page'] ?>">
<?php if ($L['query'] !== ''): ?>
                <input type="hidden" name="q" value="<?= e($L['query']) ?>">
<?php endif; ?>
                <div class="mx-auto -mt-2 mb-3 h-1.5 w-10 rounded-full bg-line-2 md:hidden"></div>
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="text-xl">Filters</h2>
                    <button type="button" class="grid h-10 w-10 place-items-center rounded-btn hover:bg-sand md:hidden" aria-label="Close filters" data-filter-close><?= icon('close', 22) ?></button>
                </div>
                <fieldset>
                    <legend class="mb-1 text-sm font-bold uppercase tracking-wide text-muted"><?= $L['heading'] ?></legend>
<?php foreach ($L['groups'] as $name => $group): ?>
                    <label class="flex min-h-[44px] cursor-pointer items-center gap-3">
                        <input type="checkbox" name="<?= $L['param'] ?>[]" value="<?= e($name) ?>" class="h-5 w-5 accent-teal"<?= in_array($name, $L['selected'], true) ? ' checked' : '' ?>>
                        <span class="flex-1"><?= e($name) ?></span>
                        <span class="min-w-[28px] rounded-full bg-sand px-2 py-0.5 text-center text-[13px] text-muted tabular"><?= (int) $group['total'] ?></span>
                    </label>
<?php endforeach; ?>
                </fieldset>
                <div class="my-5 h-px bg-line"></div>
                <label for="price-range" class="text-sm font-bold uppercase tracking-wide text-muted">Price range</label>
                <p class="mt-1 font-semibold tabular" data-range-label>0 – <?= mmk($L['max']) ?></p>
                <input type="range" id="price-range" name="max" min="0" max="<?= $L['limit'] ?>" step="<?= $L['step'] ?>" value="<?= (int) $L['max'] ?>" class="range mt-2" data-range>
                <div class="flex justify-between text-xs text-muted"><span>0 MMK</span><span><?= mmk($L['limit']) ?></span></div>
                <div class="mt-6 grid grid-cols-2 gap-3">
                    <button type="submit" class="btn btn-primary w-full">Apply</button>
                    <a href="<?= url($L['page'], $L['query'] !== '' ? ['q' => $L['query']] : []) ?>" class="btn btn-secondary w-full">Clear</a>
                </div>
            </form>
        </aside>
        <section aria-label="Results" class="min-w-0">
            <div class="mb-4 min-h-[36px] flex-wrap items-center gap-x-3 gap-y-2 font-semibold <?= $L['selected'] || $L['max'] < $L['limit'] || $L['query'] !== '' ? 'flex' : 'hidden md:flex' ?>" aria-live="polite">
                <span class="hidden md:inline">Showing <?= $count ?> of <?= $L['total'] ?> <?= $L['noun'] ?></span>
<?php foreach ($L['selected'] as $g): ?>
                <a href="<?= $baseQuery([$L['param'] => array_values(array_diff($L['selected'], [$g]))]) ?>" class="inline-flex h-8 items-center gap-1.5 rounded-full bg-teal-tint pl-3 pr-2.5 text-sm text-teal hover:bg-[#D2E7E9]" aria-label="Remove filter <?= e($g) ?>"><?= e($g) ?><?= icon('close', 14) ?></a>
<?php endforeach; ?>
<?php if ($L['max'] < $L['limit']): ?>
                <a href="<?= $baseQuery(['max' => null]) ?>" class="inline-flex h-8 items-center gap-1.5 rounded-full bg-teal-tint pl-3 pr-2.5 text-sm text-teal hover:bg-[#D2E7E9]" aria-label="Remove price filter">Up to <?= mmk($L['max']) ?><?= icon('close', 14) ?></a>
<?php endif; ?>
<?php if ($L['query'] !== ''): ?>
                <a href="<?= $baseQuery(['q' => null]) ?>" class="inline-flex h-8 items-center gap-1.5 rounded-full bg-teal-tint pl-3 pr-2.5 text-sm text-teal hover:bg-[#D2E7E9]" aria-label="Clear search">“<?= e($L['query']) ?>”<?= icon('close', 14) ?></a>
<?php endif; ?>
            </div>
<?php if ($count): ?>
            <div class="grid grid-cols-2 gap-3 md:gap-6 lg:grid-cols-3">
<?php foreach ($L['items'] as $item): ?>
<?php partial('card', ['item' => $item]); ?>
<?php endforeach; ?>
            </div>
<?php else: ?>
<?php partial('empty', [
    'title' => 'No ' . $L['noun'] . ' found',
    'text' => $L['query'] !== '' ? 'We couldn’t find anything matching “' . $L['query'] . '”. Check the spelling or try another word.' : 'Nothing matches these filters. Try another ' . strtolower($L['heading']) . ' or a higher price.',
    'action' => url($L['page']),
    'actionLabel' => $L['query'] !== '' ? 'Clear search' : 'Clear filters',
]); ?>
<?php endif; ?>
        </section>
    </div>
</div>
