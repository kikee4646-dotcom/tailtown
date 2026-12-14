<?php $err = fn (string $k) => $errors[$k] ?? null; ?>
<a href="<?= url('admin-pets') ?>" class="link-btn mb-4 py-0 text-sm"><?= icon('chevron-left', 16) ?>Back to Manage Pets</a>
<form action="<?= url('admin-pet-save') ?>" method="post" enctype="multipart/form-data" class="form-card max-w-3xl border border-admin-line shadow-none" novalidate>
    <?= csrf_field() ?>
<?php if ($pet): ?>
    <input type="hidden" name="item_id" value="<?= (int) $pet['item_id'] ?>">
<?php endif; ?>
<?php if ($errors): ?>
    <div class="alert alert-error" role="alert" tabindex="-1"><?= icon('alert') ?>Please check the highlighted fields</div>
<?php endif; ?>
    <div>
        <span class="field-label">Photo</span>
        <div class="photo-drop">
            <img src="<?= e(image_url($pet['image_path'] ?? null)) ?>" alt="" data-photo-preview>
            <div class="flex-1">
                <label for="photo" class="btn btn-secondary btn-sm cursor-pointer"><?= icon('upload', 16) ?><?= $pet ? 'Change photo' : 'Upload photo' ?></label>
                <input id="photo" type="file" name="photo" accept="image/jpeg,image/png,image/webp" class="sr-only" data-photo-input<?= $err('photo') ? ' aria-invalid="true" aria-describedby="photo-error"' : '' ?>>
                <p class="mt-2 text-sm text-muted">JPG, PNG or WebP, up to 2 MB.</p>
<?php if ($err('photo')): ?>
                <p class="field-error" id="photo-error"><?= icon('alert', 16) ?><?= e($err('photo')) ?></p>
<?php endif; ?>
            </div>
        </div>
    </div>
    <div class="grid gap-5 sm:grid-cols-2">
<?php partial('field', ['name' => 'name', 'label' => 'Pet Name', 'value' => $values['name'], 'errors' => $errors, 'required' => true, 'placeholder' => 'e.g. Golden Retriever Puppy']); ?>
        <div>
            <label for="f-type" class="field-label">Pet Type<span class="text-red-text" aria-hidden="true"> *</span></label>
            <select id="f-type" name="type_id" class="field-input h-12"<?= $err('type_id') ? ' aria-invalid="true" aria-describedby="f-type-error"' : '' ?>>
                <option value="">Choose a type</option>
<?php foreach ($types as $t): ?>
                <option value="<?= (int) $t['type_id'] ?>"<?= (int) $values['type_id'] === (int) $t['type_id'] ? ' selected' : '' ?>><?= e($t['name']) ?></option>
<?php endforeach; ?>
            </select>
<?php if ($err('type_id')): ?>
            <p class="field-error" id="f-type-error"><?= icon('alert', 16) ?><?= e($err('type_id')) ?></p>
<?php endif; ?>
        </div>
<?php partial('field', ['name' => 'breed', 'label' => 'Breed', 'value' => $values['breed'], 'errors' => $errors, 'required' => true]); ?>
<?php partial('field', ['name' => 'price', 'label' => 'Price (MMK)', 'type' => 'text', 'value' => $values['price'], 'errors' => $errors, 'required' => true, 'attrs' => 'inputmode="numeric"', 'placeholder' => 'e.g. 450000']); ?>
<?php partial('field', ['name' => 'age_months', 'label' => 'Age in months', 'type' => 'text', 'value' => $values['age_months'], 'errors' => $errors, 'attrs' => 'inputmode="numeric"', 'placeholder' => 'Leave empty if not known']); ?>
        <div>
            <label for="f-gender" class="field-label">Gender</label>
            <select id="f-gender" name="gender" class="field-input h-12">
<?php foreach (['' => 'Not specified', 'Male' => 'Male', 'Female' => 'Female'] as $val => $label): ?>
                <option value="<?= $val ?>"<?= $values['gender'] === $val ? ' selected' : '' ?>><?= $label ?></option>
<?php endforeach; ?>
            </select>
        </div>
    </div>
<?php partial('field', ['name' => 'description', 'label' => 'Description', 'type' => 'textarea', 'rows' => 4, 'value' => $values['description'], 'errors' => $errors]); ?>
    <label class="flex cursor-pointer items-center gap-3 font-semibold">
        <input type="checkbox" name="is_available" value="1" class="h-5 w-5 accent-teal"<?= $values['is_available'] ? ' checked' : '' ?>>
        Available for sale
    </label>
    <div class="flex flex-wrap gap-3 border-t border-admin-line pt-5">
        <button type="submit" class="btn btn-primary"><?= $pet ? 'Save Changes' : 'Add Pet' ?></button>
        <a href="<?= url('admin-pets') ?>" class="btn btn-secondary">Cancel</a>
    </div>
</form>
