<?php
$adminLinks = [
    'admin' => ['Dashboard', 'grid'],
    'admin-pets' => ['Pets', 'paw'],
    'admin-products' => ['Products', 'box'],
    'admin-offers' => ['Offers', 'tag'],
    'admin-banners' => ['Banners', 'megaphone'],
    'admin-messages' => ['Messages', 'mail'],
];
$newMessages = Message::newCount();
?>
<div class="flex min-h-screen lg:bg-[linear-gradient(90deg,#1F6F78_16rem,transparent_16rem)]">
<aside id="admin-sidebar" class="admin-sidebar fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col bg-teal px-4 py-6 text-white transition-transform lg:sticky lg:top-0 lg:h-screen lg:translate-x-0" aria-label="Admin">
    <a href="<?= url('admin') ?>" class="mb-8 flex items-center gap-3 px-2">
        <span class="grid h-10 w-10 place-items-center rounded-xl bg-orange text-ink"><?= icon('paw', 20) ?></span>
        <span><span class="block font-display text-lg font-bold leading-tight">TailTown</span><span class="block text-xs font-semibold uppercase tracking-[.14em] text-white/70">Admin</span></span>
    </a>
    <nav class="flex flex-col gap-1">
<?php foreach ($adminLinks as $key => [$label, $iconName]): ?>
        <a href="<?= url($key) ?>" class="side-link <?= ($activeNav ?? '') === $key ? 'is-active' : '' ?>"<?= ($activeNav ?? '') === $key ? ' aria-current="page"' : '' ?>>
            <?= icon($iconName, 20) ?><span class="flex-1"><?= $label ?></span>
<?php if ($key === 'admin-messages' && $newMessages): ?>
            <span class="rounded-full bg-orange px-2 py-0.5 text-xs font-bold text-ink"><?= $newMessages ?><span class="sr-only"> new</span></span>
<?php endif; ?>
        </a>
<?php endforeach; ?>
    </nav>
    <div class="flex-1"></div>
    <a href="<?= url() ?>" class="side-link"><?= icon('external', 20) ?><span class="flex-1">View Store</span></a>
    <form action="<?= url('logout') ?>" method="post"><?= csrf_field() ?><button type="submit" class="side-link w-full"><?= icon('logout', 20) ?><span class="flex-1 text-left">Logout</span></button></form>
</aside>
<div class="fixed inset-0 z-40 hidden bg-ink/40 lg:hidden" data-sidebar-backdrop></div>
<div class="flex min-w-0 flex-1 flex-col">
    <header class="sticky top-0 z-30 flex items-center gap-4 border-b border-admin-line bg-white px-4 py-4 md:px-8 md:py-5">
        <button type="button" class="grid h-11 w-11 place-items-center rounded-btn border-[1.5px] border-admin-line lg:hidden" aria-controls="admin-sidebar" aria-expanded="false" aria-label="Open admin menu" data-sidebar-toggle><?= icon('menu', 22) ?></button>
        <div class="min-w-0 flex-1">
            <h1 class="truncate text-xl md:text-[26px]"><?= e($pageTitle) ?></h1>
            <p class="mt-0.5 hidden text-sm text-admin-ink sm:block"><?= e($pageSub ?? '') ?></p>
        </div>
        <div class="flex items-center gap-2.5 font-semibold">
            <span class="grid h-9 w-9 place-items-center rounded-full bg-orange font-display text-sm font-bold text-ink"><?= e(strtoupper(substr(current_user()['name'], 0, 1))) ?></span>
            <span class="hidden sm:inline"><?= e(current_user()['name']) ?></span>
        </div>
    </header>
    <main id="main" class="flex-1 px-4 py-6 md:px-8 md:py-8">
