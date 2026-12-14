<div class="mb-4 font-semibold text-admin-ink"><?= count($offers) ?> offers · <?= count(array_filter($offers, fn ($o) => $o['status'] === 'Active')) ?> active today</div>
<div class="table-box">
    <table class="admin-table">
        <caption class="sr-only">Special offers</caption>
        <thead>
            <tr><th scope="col">Offer</th><th scope="col">Item</th><th scope="col">Discount</th><th scope="col">Price</th><th scope="col">Start Date</th><th scope="col">End Date</th><th scope="col">Status</th></tr>
        </thead>
        <tbody>
<?php foreach ($offers as $o): ?>
            <tr>
                <td class="font-semibold"><?= e($o['title']) ?></td>
                <td><?= e($o['name']) ?></td>
                <td class="tabular"><?= (int) $o['discount_percent'] ?>%</td>
                <td class="whitespace-nowrap tabular"><span class="text-sm text-muted line-through"><?= mmk($o['price']) ?></span><br><b><?= mmk($o['offer_price']) ?></b></td>
                <td class="whitespace-nowrap"><?= date('j M Y', strtotime($o['start_date'])) ?></td>
                <td class="whitespace-nowrap"><?= date('j M Y', strtotime($o['end_date'])) ?></td>
                <td><span class="pill <?= $o['status'] === 'Active' ? 'pill-yes' : 'pill-grey' ?>"><i></i><?= $o['status'] ?></span></td>
            </tr>
<?php endforeach; ?>
        </tbody>
    </table>
</div>
