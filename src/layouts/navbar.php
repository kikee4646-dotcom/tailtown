<?php
$links = ['home' => 'Home', 'pets' => 'Pets for Sale', 'products' => 'Pet Products', 'offers' => 'Special Offers', 'contact' => 'Contact'];
$active = $activeNav ?? '';
$cartCount = Cart::count();
$user = current_user();
?>
<div class="flex min-h-screen flex-col">
<header class="relative z-40 border-b border-line bg-white">
    <div class="wrap flex h-16 items-center gap-6 md:h-[76px]">
        <a href="<?= url() ?>" class="flex items-center gap-2.5" aria-label="TailTown home">
            <span class="grid h-[34px] w-[34px] place-items-center rounded-[10px] bg-orange text-ink md:h-10 md:w-10 md:rounded-xl"><?= icon('paw', 22) ?></span>
            <span class="font-display text-[19px] font-bold tracking-tight md:text-[22px]">TailTown</span>
        </a>
        <nav class="hidden flex-1 justify-center gap-6 lg:flex xl:gap-8" aria-label="Main">
<?php foreach ($links as $key => $label): ?>
            <a href="<?= url($key) ?>" class="nav-link py-2.5 font-medium hover:text-teal <?= $key === $active ? 'is-active font-semibold' : '' ?>"<?= $key === $active ? ' aria-current="page"' : '' ?>><span><?= $label ?></span></a>
<?php endforeach; ?>
        </nav>
        <div class="ml-auto flex items-center gap-2 md:gap-4 lg:ml-0">
            <a href="<?= url('cart') ?>" class="icon-btn" aria-label="Shopping cart, <?= $cartCount ?> <?= $cartCount === 1 ? 'item' : 'items' ?>" data-cart-link>
                <?= icon('cart', 24) ?>
                <span class="badge <?= $cartCount ? '' : 'hidden' ?>" data-cart-count aria-hidden="true"><?= $cartCount ?></span>
            </a>
<?php if ($user): ?>
            <div class="relative hidden lg:block" data-dropdown>
                <button type="button" class="flex h-11 items-center gap-2.5 rounded-full border-[1.5px] border-line-2 bg-white pl-1.5 pr-3 font-semibold hover:border-teal" aria-haspopup="menu" aria-expanded="false" data-dropdown-toggle>
                    <span class="grid h-8 w-8 place-items-center rounded-full bg-teal font-display text-sm font-bold text-white"><?= e(strtoupper(substr($user['name'], 0, 1))) ?></span>
                    <span>Hi, <?= e(first_name()) ?></span><?= icon('chevron-down', 16) ?>
                </button>
                <div class="absolute right-0 top-[52px] z-50 hidden w-52 flex-col gap-0.5 rounded-xl border border-line bg-white p-2 shadow-pop" role="menu" data-dropdown-menu>
<?php if (is_admin()): ?>
                    <a href="<?= url('admin') ?>" role="menuitem" class="flex h-11 items-center gap-2.5 rounded-btn px-3 hover:bg-orange-wash"><?= icon('grid', 18) ?>Admin Dashboard</a>
<?php endif; ?>
                    <a href="<?= url('cart') ?>" role="menuitem" class="flex h-11 items-center gap-2.5 rounded-btn px-3 hover:bg-orange-wash"><?= icon('cart', 18) ?>My Cart</a>
                    <form action="<?= url('logout') ?>" method="post"><?= csrf_field() ?><button type="submit" role="menuitem" class="flex h-11 w-full items-center gap-2.5 rounded-btn px-3 text-left hover:bg-orange-wash"><?= icon('logout', 18) ?>Logout</button></form>
                </div>
            </div>
<?php else: ?>
            <a href="<?= url('login') ?>" class="btn btn-secondary hidden lg:inline-flex">Sign In</a>
<?php endif; ?>
            <button type="button" class="grid h-11 w-11 place-items-center rounded-btn border-[1.5px] border-line-2 bg-white lg:hidden" aria-controls="mobile-menu" aria-expanded="false" aria-label="Open menu" data-menu-toggle>
                <span data-menu-open><?= icon('menu', 22) ?></span><span class="hidden" data-menu-close><?= icon('close', 22) ?></span>
            </button>
        </div>
    </div>
    <nav id="mobile-menu" class="hidden border-t border-line bg-white px-4 pb-5 pt-1 lg:hidden" aria-label="Main">
<?php foreach ($links as $key => $label): ?>
        <a href="<?= url($key) ?>" class="nav-link flex min-h-[52px] items-center justify-between border-b border-sand px-1 text-base font-medium <?= $key === $active ? 'is-active font-semibold' : '' ?>"<?= $key === $active ? ' aria-current="page"' : '' ?>><span><?= $label ?></span><?= icon('chevron-right', 18) ?></a>
<?php endforeach; ?>
        <div class="mt-4 grid gap-3">
<?php if ($user): ?>
            <div class="flex items-center gap-2.5 px-1 text-base font-semibold"><span class="grid h-8 w-8 place-items-center rounded-full bg-teal font-display text-sm text-white"><?= e(strtoupper(substr($user['name'], 0, 1))) ?></span>Hi, <?= e(first_name()) ?></div>
            <div class="grid grid-cols-2 gap-3">
                <a href="<?= is_admin() ? url('admin') : url('cart') ?>" class="btn btn-secondary w-full"><?= is_admin() ? 'Dashboard' : 'My Cart' ?></a>
                <form action="<?= url('logout') ?>" method="post"><?= csrf_field() ?><button type="submit" class="btn btn-secondary w-full">Logout</button></form>
            </div>
<?php else: ?>
            <a href="<?= url('login') ?>" class="btn btn-primary w-full">Sign In</a>
<?php endif; ?>
        </div>
    </nav>
</header>
<main id="main" class="flex-1">
