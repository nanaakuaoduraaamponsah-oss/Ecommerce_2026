<div class="admin-head">
<h1>My bookings</h1>
<a href="<?= url('/events') ?>" class="btn">+ New booking</a>
</div>

<?php if (!$bookings): ?>
<div class="empty"><p>You haven't requested an event booking yet.</p></div>
<?php else: ?>
<div class="order-list">
    <?php foreach ($bookings as $b): ?>
    <a href="<?= url('/booking?id=' . (int) $b['id']) ?>" class="order-card">
        <div>
        <strong><?= e(EventBooking::TYPES[$b['event_type']] ?? '') ?> &middot; <?= e(date('j M Y', strtotime($b['event_date']))) ?></strong>
        <small><?= (int) $b['guests'] ?> guests &middot; <?= e($b['venue']) ?></small>
        </div>
        <span class="status status-<?= e($b['status']) ?>"><?= e(EventBooking::STATUS[$b['status']] ?? '') ?></span>
        <strong class="order-total">GH₵ <?= number_format((float) $b['total'], 2) ?></strong>
    </a>
    <?php endforeach; ?>
</div>
<?php endif; ?>