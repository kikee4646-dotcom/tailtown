<?php $newCount = count(array_filter($messages, fn ($m) => $m['status'] === 'New')); ?>
<div class="mb-4 font-semibold text-admin-ink"><?= count($messages) ?> messages · <?= $newCount ?> new</div>
<div class="table-box">
    <table class="admin-table">
        <caption class="sr-only">Contact messages</caption>
        <thead>
            <tr><th scope="col">Sender Name</th><th scope="col">Email</th><th scope="col">Subject</th><th scope="col">Date Sent</th><th scope="col">Status</th><th scope="col" class="text-right">Action</th></tr>
        </thead>
        <tbody>
<?php foreach ($messages as $m): $isNew = $m['status'] === 'New'; ?>
            <tr class="<?= $isNew ? 'is-new' : '' ?>">
                <td class="font-semibold"><?= e($m['sender_name']) ?></td>
                <td><a href="mailto:<?= e($m['email']) ?>" class="hover:text-teal hover:underline"><?= e($m['email']) ?></a></td>
                <td>
                    <details>
                        <summary class="cursor-pointer font-semibold marker:text-muted"><?= e($m['subject']) ?></summary>
                        <p class="mt-2 max-w-md whitespace-pre-line text-sm leading-relaxed text-ink-2"><?= e($m['message_text']) ?></p>
                    </details>
                </td>
                <td class="whitespace-nowrap"><?= date('j M Y', strtotime($m['date_sent'])) ?></td>
                <td><span class="pill <?= $isNew ? 'pill-new' : 'pill-grey' ?>"><?= $m['status'] ?></span></td>
                <td class="text-right">
<?php if ($isNew): ?>
                    <form action="<?= url('admin-message-read') ?>" method="post">
                        <?= csrf_field() ?>
                        <input type="hidden" name="message_id" value="<?= (int) $m['message_id'] ?>">
                        <button type="submit" class="btn btn-secondary btn-sm" aria-label="Mark message from <?= e($m['sender_name']) ?> as read">Mark as Read</button>
                    </form>
<?php else: ?>
                    <span class="text-sm text-muted">No action needed</span>
<?php endif; ?>
                </td>
            </tr>
<?php endforeach; ?>
        </tbody>
    </table>
</div>
