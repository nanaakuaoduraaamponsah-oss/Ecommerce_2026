
<?php
/*
 * AI Contribution: 30%
 * Independent Contribution: 70%
 *
 * AI-assisted sections:
 * - Suggestions for organising the booking history layout.
 * - Assistance with presenting booking dates and statuses.
 * - Suggestions for displaying booking summaries.
 *
 * Independently developed:
 * - Determining how customers access their previous bookings.
 * - Selecting the booking information displayed.
 * - Defining how customers navigate to individual booking details.
 * - Integrating the page with customer booking records.
 */
?>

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
