<div class="wrap page">
    <div class="mb-6 md:mb-8">
        <h1 class="page-title">Contact Us</h1>
        <p class="page-sub">Questions about a pet or an order? Send us a message or visit the store.</p>
    </div>
    <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1.35fr)_minmax(0,1fr)] lg:gap-8">
        <form action="<?= url('contact-send') ?>" method="post" class="form-card" novalidate aria-labelledby="contact-title">
            <?= csrf_field() ?>
            <h2 id="contact-title" class="text-[22px]">Send us a message</h2>
<?php if ($errors): ?>
            <div class="alert alert-error" role="alert" tabindex="-1"><?= icon('alert') ?><?= isset($errors['email']) && $errors['email'] !== 'Required' && count($errors) === 1 ? 'Please enter a valid email address' : 'Please complete all required fields' ?></div>
<?php endif; ?>
<?php if ($sent): ?>
            <div class="alert alert-success" role="status"><span class="grid h-6 w-6 place-items-center rounded-full bg-green text-white"><?= icon('check', 14) ?></span>Message sent successfully</div>
<?php endif; ?>
            <div class="grid gap-5 sm:grid-cols-2">
<?php partial('field', ['name' => 'name', 'id' => 'c-name', 'label' => 'Name', 'value' => $values['name'], 'errors' => $errors, 'required' => true, 'auto' => 'name']); ?>
<?php partial('field', ['name' => 'email', 'id' => 'c-email', 'label' => 'Email', 'type' => 'email', 'value' => $values['email'], 'errors' => $errors, 'required' => true, 'auto' => 'email']); ?>
            </div>
<?php partial('field', ['name' => 'subject', 'id' => 'c-subject', 'label' => 'Subject', 'value' => $values['subject'], 'errors' => $errors, 'required' => true]); ?>
<?php partial('field', ['name' => 'message', 'id' => 'c-message', 'label' => 'Message', 'type' => 'textarea', 'value' => $values['message'], 'errors' => $errors, 'required' => true]); ?>
            <div><button type="submit" class="btn btn-primary btn-lg w-full sm:w-auto">Send Message</button></div>
        </form>
        <aside class="flex flex-col gap-5" aria-label="Store details">
            <div class="form-card">
                <h2 class="text-[22px]">Store details</h2>
                <div class="flex flex-col gap-4">
<?php foreach ([
    ['pin', 'Address', 'No. 25, Bogyoke Aung San Road, Pabedan Township, Yangon'],
    ['clock', 'Opening hours', 'Mon – Sat: 9:00 AM – 7:00 PM<br>Sunday: 10:00 AM – 5:00 PM'],
    ['phone', 'Phone', '<a href="tel:+959123456789" class="hover:text-teal">+95 9 123 456 789</a>'],
    ['mail', 'Email', '<a href="mailto:hello@petstore.com.mm" class="hover:text-teal">hello@petstore.com.mm</a>'],
] as [$ic, $label, $text]): ?>
                    <div class="flex items-start gap-3.5">
                        <span class="grid h-11 w-11 shrink-0 place-items-center rounded-btn bg-orange-wash text-orange-deep"><?= icon($ic) ?></span>
                        <div><b class="block"><?= $label ?></b><span class="mt-0.5 block leading-relaxed text-ink-2"><?= $text ?></span></div>
                    </div>
<?php endforeach; ?>
                </div>
            </div>
            <figure class="relative overflow-hidden rounded-card shadow-card">
                <img src="<?= asset('images/map.jpg') ?>" alt="Map showing the TailTown store on Bogyoke Aung San Road" class="aspect-[8/5] w-full object-cover">
                <figcaption class="absolute bottom-3 left-3 rounded-md bg-white/95 px-2.5 py-1 text-xs font-semibold text-muted">Bogyoke Aung San Road, Yangon</figcaption>
            </figure>
        </aside>
    </div>
</div>
