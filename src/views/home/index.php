<?php
$slideStyles = [
    1 => ['eyebrow' => 'Puppies', 'text' => 'Golden Retriever, Beagle and Shih Tzu puppies are ready to meet you.', 'cta' => 'Meet the Puppies', 'link' => url('pets', ['type' => ['Dog']]), 'bg' => '#FDE3C8', 'chip' => 'bg-white text-orange-deep', 'button' => 'btn-primary', 'tone' => 'light'],
    2 => ['eyebrow' => 'Kittens', 'text' => 'Persian and local short-hair kittens, playful and full of personality.', 'cta' => 'Meet the Kittens', 'link' => url('pets', ['type' => ['Cat']]), 'bg' => '#D7ECEE', 'chip' => 'bg-white text-teal', 'button' => 'btn-primary', 'tone' => 'light'],
    3 => ['eyebrow' => 'Special Offers', 'text' => 'Save on dog food, scratching posts, bird cages and shampoo while the offers last.', 'cta' => 'View Offers', 'link' => url('offers'), 'bg' => '#F28C28', 'chip' => 'bg-ink text-white', 'button' => 'btn-dark', 'tone' => 'orange'],
];
$defaultStyle = ['eyebrow' => 'TailTown', 'text' => '', 'cta' => 'Shop Now', 'link' => url('pets'), 'bg' => '#FDE3C8', 'chip' => 'bg-white text-orange-deep', 'button' => 'btn-primary', 'tone' => 'light'];
?>
<?php if ($slides): ?>
<section class="relative transition-colors duration-300" style="background-color: <?= $slideStyles[$slides[0]['slide_id']]['bg'] ?? $defaultStyle['bg'] ?>" aria-roledescription="carousel" aria-label="Highlights" data-hero>
<?php foreach ($slides as $i => $slide): $s = $slideStyles[$slide['slide_id']] ?? $defaultStyle; ?>
    <div class="hero-slide <?= $i === 0 ? 'is-active' : '' ?>" data-bg="<?= $s['bg'] ?>" data-tone="<?= $s['tone'] ?>" role="group" aria-roledescription="slide" aria-label="<?= $i + 1 ?> of <?= count($slides) ?>">
        <div class="wrap grid items-center gap-8 pb-24 pt-8 md:min-h-[460px] md:grid-cols-[1fr_1.05fr] md:gap-12 md:pb-[104px] md:pt-14">
            <div class="flex flex-col items-start gap-4">
                <span class="rounded-full px-3 py-1.5 text-[13px] font-bold uppercase tracking-[.06em] <?= $s['chip'] ?>"><?= e($s['eyebrow']) ?></span>
                <h2 class="text-[32px] leading-[1.12] tracking-tight md:text-[46px]"><?= e($slide['caption']) ?></h2>
<?php if ($s['text']): ?>
                <p class="max-w-[480px] text-base leading-relaxed text-ink-2 md:text-lg"><?= e($s['text']) ?></p>
<?php endif; ?>
                <a href="<?= $s['link'] ?>" class="btn btn-lg <?= $s['button'] ?> mt-2"><?= e($s['cta']) ?></a>
            </div>
            <div class="order-first h-56 overflow-hidden rounded-[20px] sm:h-72 md:order-none md:h-80">
                <img src="<?= e(image_url($slide['image_path'])) ?>" alt="" class="h-full w-full object-cover">
            </div>
        </div>
    </div>
<?php endforeach; ?>
<?php if (count($slides) > 1): ?>
    <button type="button" class="absolute left-4 top-1/2 hidden h-12 w-12 -translate-y-1/2 place-items-center rounded-full bg-white shadow-lg hover:bg-orange-wash md:grid xl:left-[max(16px,calc(50%-668px))]" aria-label="Previous slide" data-hero-prev><?= icon('chevron-left', 22) ?></button>
    <button type="button" class="absolute right-4 top-1/2 hidden h-12 w-12 -translate-y-1/2 place-items-center rounded-full bg-white shadow-lg hover:bg-orange-wash md:grid xl:right-[max(16px,calc(50%-668px))]" aria-label="Next slide" data-hero-next><?= icon('chevron-right', 22) ?></button>
    <div class="absolute inset-x-0 bottom-12 flex justify-center gap-0.5 md:bottom-14">
<?php foreach ($slides as $i => $slide): ?>
        <button type="button" class="hero-dot grid h-7 w-7 place-items-center" aria-label="Go to slide <?= $i + 1 ?>: <?= e(($slideStyles[$slide['slide_id']] ?? $defaultStyle)['eyebrow']) ?>" aria-current="<?= $i === 0 ? 'true' : 'false' ?>"><span></span></button>
<?php endforeach; ?>
    </div>
<?php endif; ?>
</section>
<?php endif; ?>
<h1 class="sr-only">TailTown pet store</h1>
<div class="wrap relative z-10 -mt-8">
    <form action="index.php" method="get" role="search" class="flex items-center gap-3 rounded-card bg-white p-3 shadow-[0_8px_28px_rgba(43,43,43,.10)]">
        <input type="hidden" name="page" value="search">
        <label for="home-q" class="sr-only">Search pets and products</label>
        <div class="relative min-w-0 flex-1">
            <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-muted"><?= icon('search') ?></span>
            <input id="home-q" type="search" name="q" placeholder="Search pets and products" class="field-input h-12 pl-11">
        </div>
        <button type="submit" class="btn btn-primary btn-lg h-12 px-4 md:px-7">Search</button>
    </form>
</div>
<section class="wrap pt-12 md:pt-16" aria-labelledby="featured-title">
    <div class="mb-5 flex items-center justify-between gap-4">
        <h2 id="featured-title" class="text-2xl md:text-[30px]">Featured Pets</h2>
        <a href="<?= url('pets') ?>" class="link-btn">View all pets<?= icon('arrow', 18) ?></a>
    </div>
    <div class="grid grid-cols-2 gap-3 md:gap-6 lg:grid-cols-4">
<?php foreach ($featuredPets as $item): ?>
<?php partial('card', ['item' => $item]); ?>
<?php endforeach; ?>
    </div>
</section>
<section class="wrap pt-12 md:pt-16" aria-labelledby="popular-title">
    <div class="mb-5 flex items-center justify-between gap-4">
        <h2 id="popular-title" class="text-2xl md:text-[30px]">Popular Products</h2>
        <a href="<?= url('products') ?>" class="link-btn">View all products<?= icon('arrow', 18) ?></a>
    </div>
    <div class="grid grid-cols-2 gap-3 md:gap-6 lg:grid-cols-4">
<?php foreach ($popularProducts as $item): ?>
<?php partial('card', ['item' => $item]); ?>
<?php endforeach; ?>
    </div>
</section>
<?php if ($sponsors): ?>
<section class="wrap pt-12 md:pt-16" aria-labelledby="sponsors-title">
    <div class="mb-5 flex items-end justify-between gap-4">
        <div>
            <h2 id="sponsors-title" class="text-2xl md:text-[30px]">From Our Sponsors</h2>
            <p class="mt-1 text-muted">Brands that support TailTown.</p>
        </div>
    </div>
    <div class="grid gap-4 sm:grid-cols-2 md:gap-6 lg:grid-cols-3">
<?php foreach ($sponsors as $banner): ?>
        <a href="<?= e($banner['link_url']) ?>" target="_blank" rel="noopener sponsored" class="card group">
            <img src="<?= e(image_url($banner['image_path'])) ?>" alt="<?= e($banner['sponsor_name'] . ': ' . $banner['caption']) ?>" loading="lazy" class="aspect-[5/2] w-full object-cover">
            <span class="flex items-center justify-between gap-3 px-4 py-3 text-sm font-semibold text-teal">
                <span><?= e($banner['sponsor_name']) ?></span>
                <span class="inline-flex items-center gap-1 group-hover:underline">Visit<?= icon('external', 16) ?><span class="sr-only"> (opens in a new tab)</span></span>
            </span>
        </a>
<?php endforeach; ?>
    </div>
</section>
<?php endif; ?>
<section class="wrap pb-16 pt-12 md:pb-20 md:pt-16">
    <div class="flex flex-col items-start justify-between gap-5 rounded-card bg-orange px-6 py-8 md:flex-row md:items-center md:px-10 md:py-9">
        <div>
            <p class="text-[13px] font-bold uppercase tracking-[.08em]">Special Offers</p>
<?php if ($bestDiscount): ?>
            <h2 class="mt-1.5 text-[22px] leading-tight md:text-[26px]">Save up to <?= $bestDiscount ?>% on pet essentials</h2>
<?php else: ?>
            <h2 class="mt-1.5 text-[22px] leading-tight md:text-[26px]">New offers are on the way. Check back soon.</h2>
<?php endif; ?>
        </div>
        <a href="<?= url('offers') ?>" class="btn btn-dark btn-lg">View Offers</a>
    </div>
</section>
