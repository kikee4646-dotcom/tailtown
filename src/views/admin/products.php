<div class="mb-4 font-semibold text-admin-ink"><?= count($products) ?> products</div>
<div class="table-box">
    <table class="admin-table">
        <caption class="sr-only">Products</caption>
        <thead>
            <tr><th scope="col">Photo</th><th scope="col">Name</th><th scope="col">Category</th><th scope="col">Price</th><th scope="col">Stock</th><th scope="col">Available</th></tr>
        </thead>
        <tbody>
<?php foreach ($products as $p): ?>
            <tr>
                <td><img src="<?= e(image_url($p['image_path'])) ?>" alt="" class="h-12 w-12 rounded-btn bg-sand object-cover"></td>
                <td class="font-semibold"><?= e($p['name']) ?></td>
                <td><?= e($p['group_name']) ?></td>
                <td class="whitespace-nowrap tabular"><?= mmk($p['price']) ?></td>
                <td class="tabular <?= (int) $p['stock_quantity'] < 10 ? 'font-bold text-orange-ink' : '' ?>"><?= (int) $p['stock_quantity'] ?></td>
                <td><?= StoreItem::isAvailable($p) ? '<span class="pill pill-yes"><i></i>Yes</span>' : '<span class="pill pill-no"><i></i>No</span>' ?></td>
            </tr>
<?php endforeach; ?>
        </tbody>
    </table>
</div>
