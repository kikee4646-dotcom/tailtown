<?php $onlyRequired = $errors && !array_diff($errors, ['Required']); ?>
<div class="wrap flex justify-center py-10 md:py-16">
    <form action="<?= url('register') ?>" method="post" class="form-card max-w-[560px]" novalidate aria-labelledby="reg-title">
        <?= csrf_field() ?>
        <div>
            <h1 id="reg-title" class="text-[28px] md:text-[32px]">Create Account</h1>
            <p class="mt-1.5 text-muted">Join TailTown to shop for pets and supplies. All fields are required.</p>
        </div>
<?php if ($onlyRequired): ?>
        <div class="alert alert-error" role="alert" tabindex="-1"><?= icon('alert') ?>Please complete all required fields</div>
<?php endif; ?>
<?php partial('field', ['name' => 'name', 'id' => 'r-name', 'label' => 'Full Name', 'value' => $values['name'], 'errors' => $errors, 'required' => true, 'auto' => 'name']); ?>
<?php partial('field', ['name' => 'email', 'id' => 'r-email', 'label' => 'Email', 'type' => 'email', 'value' => $values['email'], 'errors' => $errors, 'required' => true, 'auto' => 'email', 'placeholder' => 'you@example.com']); ?>
        <div class="grid gap-5 sm:grid-cols-2">
<?php partial('field', ['name' => 'password', 'id' => 'r-pass', 'label' => 'Password', 'type' => 'password', 'value' => '', 'errors' => $errors, 'required' => true, 'auto' => 'new-password']); ?>
<?php partial('field', ['name' => 'confirm', 'id' => 'r-confirm', 'label' => 'Confirm Password', 'type' => 'password', 'value' => '', 'errors' => $errors, 'required' => true, 'auto' => 'new-password']); ?>
        </div>
<?php partial('field', ['name' => 'phone', 'id' => 'r-phone', 'label' => 'Phone', 'type' => 'tel', 'value' => $values['phone'], 'errors' => $errors, 'required' => true, 'auto' => 'tel', 'placeholder' => '09 123 456 789']); ?>
<?php partial('field', ['name' => 'address', 'id' => 'r-address', 'label' => 'Address', 'value' => $values['address'], 'errors' => $errors, 'required' => true, 'auto' => 'street-address']); ?>
        <button type="submit" class="btn btn-primary btn-lg w-full">Create Account</button>
        <p class="text-center text-muted">Already have an account? <a href="<?= url('login') ?>" class="text-link">Sign in</a></p>
    </form>
</div>
