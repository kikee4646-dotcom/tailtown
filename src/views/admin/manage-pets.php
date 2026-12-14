<div class="mb-4 flex flex-wrap items-center justify-between gap-3">
    <span class="font-semibold text-admin-ink"><?= count($pets) ?> pet records</span>
    <a href="<?= url('admin-pet-form') ?>" class="btn btn-primary"><?= icon('plus', 18) ?>Add New Pet</a>
</div>
<div class="table-box">
    <table class="admin-table">
        <caption class="sr-only">Pet records</caption>
        <thead>
            <tr><th scope="col">Photo</th><th scope="col">Name</th><th scope="col">Pet Type</th><th scope="col">Breed</th><th scope="col">Age</th><th scope="col">Price</th><th scope="col">Available</th><th scope="col" class="text-right">Actions</th></tr>
        </thead>
        <tbody>
<?php foreach ($pets as $p): ?>
            <tr>
                <td><img src="<?= e(image_url($p['image_path'])) ?>" alt="" class="h-12 w-12 rounded-btn bg-sand object-cover"></td>
                <td class="font-semibold"><?= e($p['name']) ?></td>
                <td><?= e($p['group_name']) ?></td>
                <td><?= e($p['breed']) ?></td>
                <td class="whitespace-nowrap"><?= months_label($p['age_months']) ?: '—' ?></td>
                <td class="whitespace-nowrap tabular"><?= mmk($p['price']) ?></td>
                <td><?= $p['is_available'] ? '<span class="pill pill-yes"><i></i>Yes</span>' : '<span class="pill pill-no"><i></i>No</span>' ?></td>
                <td>
                    <div class="flex justify-end gap-2">
                        <a href="<?= url('admin-pet-form', ['id' => $p['item_id']]) ?>" class="sq-btn edit" aria-label="Edit <?= e($p['name']) ?>"><?= icon('edit', 18) ?></a>
                        <button type="button" class="sq-btn del" aria-label="Delete <?= e($p['name']) ?>" data-delete="<?= (int) $p['item_id'] ?>" data-name="<?= e($p['name']) ?>" data-meta="<?= e($p['group_name'] . ' · ' . mmk($p['price'])) ?>" data-img="<?= e(image_url($p['image_path'])) ?>"><?= icon('trash', 18) ?></button>
                    </div>
                </td>
            </tr>
<?php endforeach; ?>
        </tbody>
    </table>
</div>
<div class="dialog-wrap" data-delete-dialog>
    <form action="<?= url('admin-pet-delete') ?>" method="post" class="dialog" role="alertdialog" aria-modal="true" aria-labelledby="del-title" aria-describedby="del-desc">
        <?= csrf_field() ?>
        <input type="hidden" name="item_id" value="" data-dialog-id>
        <span class="grid h-12 w-12 place-items-center rounded-xl bg-[#FBEDED] text-[#B83232]"><?= icon('trash', 22) ?></span>
        <div>
            <h2 id="del-title" class="text-[22px]">Delete this pet record?</h2>
            <p id="del-desc" class="mt-1.5 text-base text-ink-2">This cannot be undone.</p>
        </div>
        <div class="flex items-center gap-3 rounded-card bg-sand p-3">
            <img src="" alt="" class="h-14 w-14 rounded-btn object-cover" data-dialog-img>
            <div><b data-dialog-name></b><div class="text-sm text-muted" data-dialog-meta></div></div>
        </div>
        <div class="mt-2 flex justify-end gap-3">
            <button type="button" class="btn btn-secondary" data-dialog-cancel>Cancel</button>
            <button type="submit" class="btn btn-danger">Delete</button>
        </div>
    </form>
</div>
