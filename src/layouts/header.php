<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(($pageTitle ?? '') ? $pageTitle . ' | TailTown' : 'TailTown | Pets and Pet Supplies') ?></title>
    <meta name="description" content="TailTown: pets, food and accessories for every family in Yangon.">
    <link rel="icon" href="<?= asset('images/favicon.svg') ?>" type="image/svg+xml">
    <link rel="stylesheet" href="<?= asset('css/tailwind.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
<?php if ($isAdmin): ?>
    <link rel="stylesheet" href="<?= asset('css/admin.css') ?>">
<?php endif; ?>
</head>
<body class="<?= $isAdmin ? 'bg-[#F6F8F8]' : '' ?>">
<a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-btn focus:bg-white focus:px-4 focus:py-3 focus:shadow-pop">Skip to content</a>
<?php if ($flash): ?>
<div id="flash" hidden data-type="<?= e($flash['type']) ?>" data-message="<?= e($flash['message']) ?>"></div>
<?php endif; ?>
