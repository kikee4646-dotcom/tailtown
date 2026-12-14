<?php
$isPet = $item['item_kind'] === 'pet';
$onSale = $item['offer_price'] !== null;
$available = StoreItem::isAvailable($item);
$maxQty = $isPet ? 10 : max(1, min(10, (int) $item['stock_quantity']));
$notSet = 'Not specified';
$facts = $isPet
    ? ['Type' => $item['group_name'], 'Breed' => $item['breed'] ?: $notSet, 'Age' => months_label($item['age_months']) ?: $notSet, 'Gender' => $item['gender'] ?: $notSet]
    : array_filter(['Category' => $item['group_name'], 'Stock' => (int) $item['stock_quantity'] . ' in stock', 'Size' => $item['weight'], 'Brand' => $item['brand']]);
$shots = [['50% 50%', 1, 'full view'], ['50% 38%', 1.6, 'close-up'], ['30% 55%', 1.3, 'side view']];
?>
<div class="wrap page pt-4 md:pt-8">
    <nav class="flex flex-wrap items-center gap-1.5 text-sm text-muted" aria-label="Breadcrumb">
        <a href="<?= url() ?>" class="py-1.5 font-medium text-teal hover:underline">Home</a><span aria-hidden="true">/</span>
        <a href="<?= url($isPet ? 'pets' : 'products') ?>" class="py-1.5 font-medium text-teal hover:underline"><?= $isPet ? 'Pets for Sale' : 'Pet Products' ?></a><span aria-hidden="true">/</span>
        <span class="font-medium text-ink" aria-current="page"><?= e($item['name']) ?></span>
    </nav>
    <div class="mt-4 grid items-start gap-8 md:grid-cols-[1.1fr_1fr] md:gap-14">
        <div class="flex flex-col gap-3" data-gallery>
            <div class="gallery-main relative aspect-[4/3] overflow-hidden rounded-2xl bg-sand shadow-[0_8px_24px_rgba(43,43,43,.08)]">
                <img src="<?= e(image_url($item['image_path'])) ?>" alt="<?= e($item['name']) ?>" class="h-full w-full object-cover">
<?php if ($onSale): ?>
                <span class="tag absolute left-4 top-4 bg-red px-3 py-2 font-display text-[13px] tracking-[.08em] text-white">SALE</span>
<?php endif; ?>
            </div>
            <div class="grid grid-cols-3 gap-3">
<?php foreach ($shots as $k => [$pos, $zoom, $label]): ?>
                <button type="button" class="aspect-[4/3] overflow-hidden rounded-[10px] border-[3px] bg-sand <?= $k === 0 ? 'border-orange' : 'border-transparent' ?>" data-shot data-pos="<?= $pos ?>" data-zoom="<?= $zoom ?>" aria-pressed="<?= $k === 0 ? 'true' : 'false' ?>" aria-label="Photo <?= $k + 1 ?> of 3, <?= $label ?>">
                    <img src="<?= e(image_url($item['image_path'])) ?>" alt="" class="h-full w-full object-cover" style="object-position: <?= $pos ?>; transform: scale(<?= $zoom ?>); transform-origin: <?= $pos ?>">
                </button>
<?php endforeach; ?>
            </div>
        </div>
        <div class="flex min-w-0 flex-col gap-4">
            <span class="self-start rounded-full bg-teal-tint px-3 py-1.5 text-[13px] font-bold tracking-wide text-teal"><?= e($item['group_name']) ?></span>
            <h1 class="text-[28px] leading-tight md:text-[40px]"><?= e($item['name']) ?></h1>
            <div class="flex flex-wrap items-baseline gap-3">
                <span class="price text-[28px] md:text-[32px] <?= $onSale ? 'text-orange-ink' : '' ?>"><?= mmk($item['current_price']) ?></span>
<?php if ($onSale): ?>
                <span class="text-lg text-[#6B6B6B] line-through"><span class="sr-only">Was </span><?= mmk($item['price']) ?></span>
                <span class="rounded-md bg-ink px-2.5 py-1 text-[13px] font-bold text-white"><?= (int) $item['discount_percent'] ?>% off · ends <?= date('j M', strtotime($item['offer_end'])) ?></span>
<?php endif; ?>
            </div>
<?php if ($available): ?>
            <span class="inline-flex items-center gap-2 self-start rounded-full bg-green-tint px-3.5 py-2 text-sm font-bold text-green-ink"><i class="h-2.5 w-2.5 rounded-full bg-green"></i>Available</span>
<?php else: ?>
            <span class="inline-flex items-center gap-2 self-start rounded-full bg-[#FBE8E8] px-3.5 py-2 text-sm font-bold text-red-ink"><i class="h-2.5 w-2.5 rounded-full bg-red"></i><?= $isPet ? 'Not Available' : 'Out of Stock' ?></span>
<?php endif; ?>
            <p class="text-base leading-relaxed text-ink-2"><?= nl2br(e($item['description'])) ?></p>
            <dl class="grid grid-cols-2 gap-px overflow-hidden rounded-card border border-line bg-line">
<?php foreach ($facts as $label => $value): ?>
                <div class="bg-white px-4 py-3.5"><dt class="text-[13px] text-muted"><?= $label ?></dt><dd class="mt-1 text-base font-semibold"><?= e($value) ?></dd></div>
<?php endforeach; ?>
            </dl>
<?php if ($available): ?>
            <form action="<?= url('cart-add') ?>" method="post" class="flex flex-wrap items-end gap-4" data-cart-form>
                <?= csrf_field() ?>
                <input type="hidden" name="item_id" value="<?= (int) $item['item_id'] ?>">
                <div>
                    <label for="qty" class="mb-1.5 block text-sm font-semibold">Quantity</label>
                    <div class="inline-flex h-12 items-center rounded-btn border-[1.5px] border-field bg-white" data-qty>
                        <button type="button" class="qty-btn grid h-full w-11 place-items-center rounded-l-btn hover:bg-orange-wash" data-step="-1" aria-label="Decrease quantity"><?= icon('minus', 16) ?></button>
                        <input id="qty" type="number" name="quantity" value="1" min="1" max="<?= $maxQty ?>" class="h-full w-12 border-0 bg-transparent text-center text-base font-semibold tabular [appearance:textfield] focus:outline-none [&::-webkit-inner-spin-button]:appearance-none">
                        <button type="button" class="qty-btn grid h-full w-11 place-items-center rounded-r-btn hover:bg-orange-wash" data-step="1" aria-label="Increase quantity"><?= icon('plus', 16) ?></button>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary btn-lg min-w-[200px] flex-1">Add to Cart</button>
            </form>
<?php else: ?>
            <div class="flex flex-wrap items-end gap-4">
                <button type="button" class="btn btn-disabled btn-lg w-full" aria-disabled="true" data-unavailable="<?= $isPet ? 'Pet not available' : 'Out of stock' ?>">Add to Cart</button>
            </div>
            <p class="text-sm text-muted">This <?= $isPet ? 'pet' : 'product' ?> can’t be added to the cart right now.</p>
<?php endif; ?>
        </div>
    </div>
<?php if ($related): ?>
    <section class="mt-14 md:mt-[72px]" aria-labelledby="related-title">
        <h2 id="related-title" class="mb-5 text-2xl md:text-[28px]">You may also like</h2>
        <div class="grid grid-cols-2 gap-3 md:gap-6 lg:grid-cols-3">
<?php foreach ($related as $rel): ?>
<?php partial('card', ['item' => $rel]); ?>
<?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>
</div>
