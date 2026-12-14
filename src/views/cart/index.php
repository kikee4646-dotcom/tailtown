<?php
$qtyForm = function (array $line, bool $small = true): string {
    $max = $line['item_kind'] === 'product' ? min(99, (int) $line['stock_quantity']) : 99;
    $q = (int) $line['quantity'];
    $btn = function (int $value, string $iconName, string $label, bool $disabled) use ($line): string {
        return '<form action="' . url('cart-update') . '" method="post">' . csrf_field()
            . '<input type="hidden" name="cart_item_id" value="' . (int) $line['cart_item_id'] . '"><input type="hidden" name="quantity" value="' . $value . '">'
            . '<button type="submit" class="qty-btn grid h-10 w-10 place-items-center rounded-btn hover:bg-orange-wash" aria-label="' . $label . '"' . ($disabled ? ' aria-disabled="true" disabled' : '') . '>' . icon($iconName, 16) . '</button></form>';
    };
    return '<div class="inline-flex h-10 items-center rounded-btn border-[1.5px] border-field bg-white" role="group" aria-label="Quantity for ' . e($line['name']) . '">'
        . $btn($q - 1, 'minus', 'Decrease quantity', $q <= 1)
        . '<output class="min-w-[36px] text-center text-base font-semibold tabular" aria-live="polite">' . $q . '</output>'
        . $btn($q + 1, 'plus', 'Increase quantity', $q >= $max) . '</div>';
};
$removeForm = function (array $line): string {
    return '<form action="' . url('cart-remove') . '" method="post">' . csrf_field()
        . '<input type="hidden" name="cart_item_id" value="' . (int) $line['cart_item_id'] . '">'
        . '<button type="submit" class="grid h-11 w-11 place-items-center rounded-btn bg-[#FBEDED] text-[#B83232] hover:bg-[#F7DADA]" aria-label="Remove ' . e($line['name']) . ' from cart">' . icon('trash') . '</button></form>';
};
?>
<div class="wrap page">
    <h1 class="page-title mb-5 md:mb-8">Shopping Cart</h1>
<?php if (!$lines): ?>
    <div class="flex flex-col items-center gap-3 rounded-card bg-white px-6 py-14 text-center shadow-card">
        <svg class="mb-2 h-[150px] w-[200px]" viewBox="0 0 220 170" fill="none" aria-hidden="true"><ellipse cx="110" cy="154" rx="84" ry="10" fill="#F1E6D8"/><circle cx="172" cy="34" r="22" fill="#FDE3C8"/><circle cx="40" cy="58" r="14" fill="#D7ECEE"/><path d="M30 40h22l18 78h96l14-56H62" stroke="#1F6F78" stroke-width="7" stroke-linecap="round" stroke-linejoin="round"/><path d="M70 118l-6 14h104" stroke="#1F6F78" stroke-width="7" stroke-linecap="round" stroke-linejoin="round"/><circle cx="82" cy="146" r="9" fill="#1F6F78"/><circle cx="156" cy="146" r="9" fill="#1F6F78"/><g fill="#F28C28"><ellipse cx="121" cy="96" rx="11" ry="9"/><ellipse cx="107" cy="83" rx="4.5" ry="5.5"/><ellipse cx="116" cy="75" rx="4.5" ry="5.5"/><ellipse cx="127" cy="75" rx="4.5" ry="5.5"/><ellipse cx="136" cy="83" rx="4.5" ry="5.5"/></g></svg>
        <h2 class="text-2xl">Your cart is empty</h2>
        <p class="max-w-md text-base leading-relaxed text-muted">Find a new friend or stock up on pet essentials.</p>
        <a href="<?= url('pets') ?>" class="btn btn-primary btn-lg mt-2">Browse Pets</a>
    </div>
<?php else: ?>
    <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_340px] lg:gap-8">
        <div class="hidden overflow-x-auto rounded-card bg-white shadow-card md:block">
            <table class="w-full border-collapse text-left">
                <caption class="sr-only">Items in your cart</caption>
                <thead>
                    <tr class="border-b border-line text-[13px] font-bold uppercase tracking-wide text-muted">
                        <th scope="col" class="px-5 py-4">Item</th>
                        <th scope="col" class="px-4 py-4">Unit price</th>
                        <th scope="col" class="px-4 py-4">Quantity</th>
                        <th scope="col" class="px-4 py-4 text-right">Subtotal</th>
                        <th scope="col" class="px-5 py-4"><span class="sr-only">Remove</span></th>
                    </tr>
                </thead>
                <tbody>
<?php foreach ($lines as $line): ?>
                    <tr class="border-b border-sand last:border-0">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-4">
                                <img src="<?= e(image_url($line['image_path'])) ?>" alt="" class="h-[72px] w-[72px] rounded-[10px] bg-sand object-cover">
                                <div>
                                    <a href="<?= url('item', ['id' => $line['item_id']]) ?>" class="font-display text-base font-semibold hover:text-teal"><?= e($line['name']) ?></a>
                                    <div class="mt-1 text-[13px] text-muted"><?= e($line['group_name']) ?></div>
                                </div>
                            </div>
                        </td>
                        <td class="whitespace-nowrap px-4 py-4 tabular"><?= mmk($line['unit_price']) ?></td>
                        <td class="px-4 py-4"><?= $qtyForm($line) ?></td>
                        <td class="whitespace-nowrap px-4 py-4 text-right font-bold tabular"><?= mmk($line['subtotal']) ?></td>
                        <td class="px-5 py-4 text-right"><?= $removeForm($line) ?></td>
                    </tr>
<?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <ul class="flex flex-col gap-3 md:hidden" aria-label="Items in your cart">
<?php foreach ($lines as $line): ?>
            <li class="grid grid-cols-[76px_minmax(0,1fr)_44px] gap-3 rounded-card bg-white p-3 shadow-card">
                <img src="<?= e(image_url($line['image_path'])) ?>" alt="" class="h-[76px] w-[76px] rounded-[10px] bg-sand object-cover">
                <div class="min-w-0">
                    <a href="<?= url('item', ['id' => $line['item_id']]) ?>" class="font-display text-[15px] font-semibold leading-snug"><?= e($line['name']) ?></a>
                    <div class="mt-1 text-[13px] text-muted"><?= mmk($line['unit_price']) ?> each</div>
                    <div class="mt-2 flex flex-wrap items-center justify-between gap-2 font-bold tabular"><?= $qtyForm($line) ?><span><?= mmk($line['subtotal']) ?></span></div>
                </div>
                <?= $removeForm($line) ?>
            </li>
<?php endforeach; ?>
        </ul>
        <aside class="flex flex-col gap-4" aria-label="Order summary">
            <div class="flex flex-col gap-4 rounded-card bg-white p-6 shadow-card">
                <h2 class="text-xl">Order Summary</h2>
                <div class="flex items-center justify-between"><span class="text-muted">Items</span><b><?= count($lines) === 1 ? '1 item' : count($lines) . ' items' ?></b></div>
                <div class="h-px bg-line"></div>
                <div class="flex items-center justify-between"><b class="text-base">Total</b><span class="price text-2xl"><?= mmk($total) ?></span></div>
                <a href="<?= url('pets') ?>" class="btn btn-secondary w-full">Continue Shopping</a>
            </div>
            <p class="flex items-start gap-2.5 rounded-card bg-teal-tint px-4 py-3 text-sm text-teal"><?= icon('info', 18, 'mt-px') ?><span>Online payment is not available yet. Visit the store or call us to complete your order.</span></p>
        </aside>
    </div>
<?php endif; ?>
</div>
