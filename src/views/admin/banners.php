<?php $active = count(array_filter($banners, fn ($b) => $b['status'] === 'Active')); ?>
<div class="mb-4 font-semibold text-admin-ink"><?= count($banners) ?> banners · <?= $active ?> active</div>
<div class="table-box">
    <table class="admin-table">
        <caption class="sr-only">Sponsored banners</caption>
        <thead>
            <tr><th scope="col">Brand</th><th scope="col">Banner</th><th scope="col">Start Date</th><th scope="col">End Date</th><th scope="col">Status</th><th scope="col" class="text-right">Link</th></tr>
        </thead>
        <tbody>
<?php foreach ($banners as $b): ?>
            <tr>
                <td>
                    <div class="flex items-center gap-3">
                        <span class="brand-mark"><?= e(strtoupper(implode('', array_map(fn ($w) => $w[0], array_slice(preg_split('/\s+/', trim(str_replace('&', '', $b['brand']))), 0, 2))))) ?></span>
                        <span class="font-semibold"><?= e($b['brand']) ?></span>
                    </div>
                </td>
                <td><?= e($b['banner']) ?></td>
                <td class="whitespace-nowrap"><?= date('j M Y', strtotime($b['start_date'])) ?></td>
                <td class="whitespace-nowrap"><?= date('j M Y', strtotime($b['end_date'])) ?></td>
                <td><span class="pill <?= $b['status'] === 'Active' ? 'pill-yes' : 'pill-grey' ?>"><i></i><?= $b['status'] ?></span></td>
                <td class="text-right"><a href="<?= e($b['link_url']) ?>" target="_blank" rel="noopener" class="sq-btn edit" aria-label="Open the <?= e($b['brand']) ?> link in a new tab"><?= icon('external', 18) ?></a></td>
            </tr>
<?php endforeach; ?>
        </tbody>
    </table>
</div>
