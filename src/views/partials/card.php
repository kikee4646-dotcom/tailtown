<?php
$onSale = $item['offer_price'] !== null;
$available = StoreItem::isAvailable($item);
$unavailableText = $item['item_kind'] === 'pet' ? 'Pet not available' : 'Out of stock';
?>
<article class="card">
    <a href="<?= url('item', ['id' => $item['item_id']]) ?>" class="card-media relative block aspect-[4/3] overflow-hidden bg-sand" tabindex="-1" aria-hidden="true">
        <img src="<?= e(image_url($item['image_path'])) ?>" alt="" loading="lazy" class="h-full w-full object-cover">
        <span class="absolute inset-x-2.5 top-2.5 flex items-start justify-between gap-2">
            <span class="flex gap-1.5">
<?php if ($onSale): ?>
                <span class="tag bg-red font-display tracking-[.08em] text-white">SALE</span>
<?php endif; ?>
<?php if (!$available): ?>
                <span class="tag bg-white text-red-ink shadow"><?= $item['item_kind'] === 'pet' ? 'Not Available' : 'Out of Stock' ?></span>
<?php endif; ?>
            </span>
<?php if ($onSale): ?>
            <span class="tag bg-ink text-white"><?= (int) $item['discount_percent'] ?>% off</span>
<?php endif; ?>
        </span>
    </a>
    <div class="flex flex-1 flex-col gap-1 p-3 md:p-4">
        <h3 class="font-display text-[15px] font-semibold leading-snug md:text-[17px]"><a href="<?= url('item', ['id' => $item['item_id']]) ?>" class="hover:text-teal"><?= e($item['name']) ?></a></h3>
        <p class="text-[13px] text-muted md:text-sm"><?= e(item_info($item)) ?></p>
        <div class="mt-auto flex flex-wrap items-baseline gap-x-2 pt-2.5">
<?php if ($onSale): ?>
            <span class="text-[13px] text-[#6B6B6B] line-through md:text-sm"><span class="sr-only">Was </span><?= mmk($item['price']) ?></span>
            <span class="price text-lg text-orange-ink md:text-xl"><span class="sr-only">Now </span><?= mmk($item['offer_price']) ?></span>
<?php else: ?>
            <span class="price text-lg md:text-xl"><?= mmk($item['price']) ?></span>
<?php endif; ?>
        </div>
<?php if (!empty($showEnds) && $onSale): ?>
        <p class="text-[13px] text-muted">Offer ends <?= date('j M', strtotime($item['offer_end'])) ?></p>
<?php endif; ?>
        <div class="mt-3 grid grid-cols-1 gap-2 lg:grid-cols-2">
            <a href="<?= url('item', ['id' => $item['item_id']]) ?>" class="btn btn-secondary btn-tight w-full" aria-label="View details for <?= e($item['name']) ?>">View Details</a>
<?php if ($available): ?>
            <form action="<?= url('cart-add') ?>" method="post" data-cart-form>
                <?= csrf_field() ?>
                <input type="hidden" name="item_id" value="<?= (int) $item['item_id'] ?>">
                <button type="submit" class="btn btn-primary btn-tight w-full" aria-label="Add <?= e($item['name']) ?> to cart">Add to Cart</button>
            </form>
<?php else: ?>
            <button type="button" class="btn btn-disabled btn-tight w-full" aria-disabled="true" data-unavailable="<?= $unavailableText ?>" aria-label="Add <?= e($item['name']) ?> to cart, <?= strtolower($unavailableText) ?>">Add to Cart</button>
<?php endif; ?>
        </div>
    </div>
</article>
