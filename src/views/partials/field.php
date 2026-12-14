<?php
$id = $id ?? 'f-' . $name;
$error = $errors[$name] ?? null;
$invalid = $error !== null;
$showText = $invalid && $error !== 'Required';
?>
<div>
    <label for="<?= $id ?>" class="field-label"><?= e($label) ?><?php if (!empty($required)): ?><span class="text-red-text" aria-hidden="true"> *</span><?php endif; ?></label>
<?php if (($type ?? 'text') === 'textarea'): ?>
    <textarea id="<?= $id ?>" name="<?= $name ?>" rows="<?= $rows ?? 5 ?>" class="field-input py-3"<?= $invalid ? ' aria-invalid="true"' : '' ?><?= $showText ? ' aria-describedby="' . $id . '-error"' : '' ?>><?= e($value ?? '') ?></textarea>
<?php else: ?>
    <input id="<?= $id ?>" type="<?= $type ?? 'text' ?>" name="<?= $name ?>" value="<?= e($value ?? '') ?>" class="field-input h-12"<?= !empty($auto) ? ' autocomplete="' . $auto . '"' : '' ?><?= !empty($placeholder) ? ' placeholder="' . e($placeholder) . '"' : '' ?><?= !empty($attrs) ? ' ' . $attrs : '' ?><?= $invalid ? ' aria-invalid="true"' : '' ?><?= $showText ? ' aria-describedby="' . $id . '-error"' : '' ?>>
<?php endif; ?>
<?php if ($showText): ?>
    <p class="field-error" id="<?= $id ?>-error"><?= icon('alert', 16) ?><span><?= e($error) ?></span></p>
<?php endif; ?>
</div>
