<?php
$cards = [
    ['Total Pets', $stats['total_pets'], 'paw', 'bg-orange-tint text-orange-deep', url('admin-pets'), 'Manage pets'],
    ['Total Products', $stats['total_products'], 'box', 'bg-teal-tint text-teal', url('admin-products'), 'View products'],
    ['Active Offers', $stats['active_offers'], 'tag', 'bg-[#FCE5E5] text-red-ink', url('admin-offers'), 'View offers'],
    ['New Messages', $stats['new_messages'], 'mail', 'bg-green-tint text-green-ink', url('admin-messages'), 'Read messages'],
];
?>
<div class="grid gap-4 sm:grid-cols-2 md:gap-6 xl:grid-cols-4">
<?php foreach ($cards as [$label, $value, $ic, $tone, $link, $linkText]): ?>
    <div class="stat-card">
        <span class="grid h-12 w-12 place-items-center rounded-xl <?= $tone ?>"><?= icon($ic, 24) ?></span>
        <div><span class="text-[15px] font-medium text-admin-ink"><?= $label ?></span><span class="stat-value"><?= (int) $value ?></span></div>
        <a href="<?= $link ?>" class="link-btn self-start py-0 text-sm"><?= $linkText ?><?= icon('arrow', 16) ?></a>
    </div>
<?php endforeach; ?>
</div>
<div class="mt-6 grid gap-6 xl:grid-cols-[minmax(0,1.6fr)_minmax(0,1fr)]">
    <section class="table-box" aria-labelledby="recent-title">
        <div class="flex items-center justify-between gap-3 border-b border-admin-line px-5 py-4">
            <h2 id="recent-title" class="text-lg">Latest messages</h2>
            <a href="<?= url('admin-messages') ?>" class="link-btn py-0 text-sm">View all<?= icon('arrow', 16) ?></a>
        </div>
        <ul>
<?php foreach ($messages as $m): ?>
            <li class="flex items-center gap-4 border-b border-admin-line px-5 py-3.5 last:border-0">
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-teal-tint font-display text-sm font-bold text-teal"><?= e(strtoupper(substr($m['sender_name'], 0, 1))) ?></span>
                <div class="min-w-0 flex-1">
                    <p class="truncate font-semibold"><?= e($m['subject']) ?></p>
                    <p class="truncate text-sm text-admin-ink"><?= e($m['sender_name']) ?> · <?= date('j M Y', strtotime($m['date_sent'])) ?></p>
                </div>
                <span class="pill <?= $m['status'] === 'New' ? 'pill-new' : 'pill-grey' ?>"><?= $m['status'] ?></span>
            </li>
<?php endforeach; ?>
        </ul>
    </section>
    <section class="stat-card" aria-labelledby="banner-title">
        <span class="grid h-12 w-12 place-items-center rounded-xl bg-orange-tint text-orange-deep"><?= icon('megaphone', 24) ?></span>
        <div>
            <h2 id="banner-title" class="text-lg">Sponsored banners</h2>
            <p class="mt-1 text-admin-ink"><b class="text-ink"><?= $activeBanners ?></b> <?= $activeBanners === 1 ? 'banner is' : 'banners are' ?> showing on the home page today.</p>
        </div>
        <a href="<?= url('admin-banners') ?>" class="btn btn-secondary self-start">See all banners</a>
    </section>
</div>
