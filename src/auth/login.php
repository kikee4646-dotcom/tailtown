<div class="wrap flex justify-center py-10 md:py-16">
    <form action="<?= url('login') ?>" method="post" class="form-card max-w-[440px]" novalidate aria-labelledby="login-title">
        <?= csrf_field() ?>
        <div>
            <h1 id="login-title" class="text-[28px] md:text-[32px]">Sign In</h1>
            <p class="mt-1.5 text-muted">Welcome back! Sign in to your TailTown account.</p>
        </div>
<?php if ($error): ?>
        <div class="alert alert-error" role="alert" tabindex="-1"><?= icon('alert') ?>Email or password is incorrect</div>
<?php endif; ?>
<?php partial('field', ['name' => 'email', 'id' => 'l-email', 'label' => 'Email', 'type' => 'email', 'value' => $email, 'errors' => $error ? ['email' => 'Required'] : [], 'auto' => 'email', 'placeholder' => 'you@example.com']); ?>
<?php partial('field', ['name' => 'password', 'id' => 'l-pass', 'label' => 'Password', 'type' => 'password', 'value' => '', 'errors' => $error ? ['password' => 'Required'] : [], 'auto' => 'current-password']); ?>
        <button type="submit" class="btn btn-primary btn-lg w-full">Sign In</button>
        <p class="text-center text-muted">New customer? <a href="<?= url('register') ?>" class="text-link">Register</a></p>
    </form>
</div>
