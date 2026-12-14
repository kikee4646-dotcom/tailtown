<div class="wrap page">
    <div class="mb-6 md:mb-8">
        <h1 class="page-title">Special Offers</h1>
        <p class="page-sub">Limited-time prices on pet essentials. Prices shown are already reduced.</p>
    </div>
<?php if ($items): ?>
    <div class="grid grid-cols-2 gap-3 md:gap-6 lg:grid-cols-4">
<?php foreach ($items as $item): ?>
<?php partial('card', ['item' => $item, 'showEnds' => true]); ?>
<?php endforeach; ?>
    </div>
<?php else: ?>
<?php partial('empty', [
    'icon' => 'tag',
    'title' => 'No offers right now',
    'text' => 'Our current offers have ended. New deals are added often, so check back soon.',
    'action' => url('products'),
    'actionLabel' => 'Browse Products',
]); ?>
<?php endif; ?>
</div>
