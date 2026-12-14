<?php if ($isAdmin): ?>
    </main>
</div>
</div>
<?php else: ?>
</main>
<footer class="bg-teal text-white">
    <div class="wrap pb-7 pt-10 md:pt-14">
        <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <a href="<?= url() ?>" class="flex items-center gap-2.5 text-white">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-orange text-ink"><?= icon('paw', 22) ?></span>
                    <span class="font-display text-[22px] font-bold">TailTown</span>
                </a>
                <p class="mt-3 leading-relaxed text-teal-soft">Pets, food and accessories for every family.</p>
            </div>
            <div>
                <h2 class="mb-3 text-base font-semibold">Visit us</h2>
                <p class="leading-relaxed text-teal-soft">No. 25, Bogyoke Aung San Road<br>Pabedan Township, Yangon</p>
            </div>
            <div>
                <h2 class="mb-3 text-base font-semibold">Opening hours</h2>
                <p class="leading-relaxed text-teal-soft">Mon – Sat: 9:00 AM – 7:00 PM<br>Sunday: 10:00 AM – 5:00 PM</p>
            </div>
            <div>
                <h2 class="mb-3 text-base font-semibold">Contact</h2>
                <p class="leading-relaxed text-teal-soft">Phone: +95 9 123 456 789<br>Email: hello@petstore.com.mm</p>
            </div>
        </div>
        <div class="mt-10 flex flex-wrap items-center justify-between gap-3 border-t border-white/20 pt-6 text-sm text-teal-soft">
            <span>© <?= date('Y') ?> TailTown. All rights reserved.</span>
            <a href="<?= url('admin') ?>" class="font-semibold text-white underline underline-offset-[3px]">Admin area</a>
        </div>
    </div>
</footer>
</div>
<?php endif; ?>
<div class="toast-wrap" aria-live="polite" data-toasts></div>
<script src="<?= asset('js/app.js') ?>"></script>
<?php if ($isAdmin): ?>
<script src="<?= asset('js/admin.js') ?>"></script>
<?php endif; ?>
</body>
</html>
