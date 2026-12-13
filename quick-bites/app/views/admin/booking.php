
<?php
/*
 * AI Contribution: 40%
 * Independent Contribution: 60%
 *
 * AI-assisted sections:
 * - Assistance with organising detailed event booking information.
 * - Suggestions for presenting customer, venue and event details.
 * - Assistance with displaying selected catering items and quotations.
 * - Suggestions for presenting booking status and deposit controls.
 *
 * Independently developed:
 * - Determining the information administrators need to review bookings.
 * - Defining how event requirements and customer information are displayed.
 * - Establishing the booking review and management workflow.
 * - Integrating the page with the event booking management process.
 */
?>

<?php $section = 'bookings'; include BASE_PATH . '/app/views/admin/_nav.php'; ?>

<div class="order-head">
<h1>Booking #<?= (int) $b['id'] ?></h1>
<span class="status status-<?= e($b['status']) ?>"><?= e(EventBooking::STATUS[$b['status']] ?? '') ?></span>
</div>
<p class="muted-text">
<?= e(EventBooking::TYPES[$b['event_type']] ?? '') ?> &middot;
<?= e(date('D j M Y', strtotime($b['event_date']))) ?>, food ready by <?= e(date('g:i A', strtotime($b['event_time']))) ?> &middot;
<?= (int) $b['guests'] ?> guests
</p>

<div class="cart order-box">
<p>
    <strong><?= e($b['customer_name']) ?></strong><br>
    <span class="muted-text">Phone: <?= e($b['phone']) ?> &middot; <?= e($b['customer_email']) ?><br>
    Venue: <?= e($b['venue']) ?><?php if ($b['notes']): ?><br>Notes: <?= e($b['notes']) ?><?php endif; ?></span>
</p>

<?php foreach ($items as $i): ?>
    <div class="summary-row">
    <span><?= (int) $i['servings'] ?> per guest × <?= e($i['name']) ?></span>
      <span>GH₵ <?= number_format((float) $i['price'] * (int) $i['servings'], 2) ?> / guest</span>
    </div>
<?php endforeach; ?>
<?php if ((float) $b['discount'] > 0): ?>
    <div class="summary-row muted"><span>Group discount</span><span>− GH₵ <?= number_format((float) $b['discount'], 2) ?></span></div>
<?php endif; ?>
<?php if ((float) $b['service_fee'] > 0): ?>
    <div class="summary-row muted"><span>Setup and serving staff</span><span>GH₵ <?= number_format((float) $b['service_fee'], 2) ?></span></div>
<?php endif; ?>
<div class="cart-total"><span>Estimated total</span><strong>GH₵ <?= number_format((float) $b['total'], 2) ?></strong></div>
<div class="summary-row">
    <span>Deposit: GH₵ <?= number_format((float) $b['deposit'], 2) ?></span>
    <span><?= (int) $b['deposit_paid'] ? '<strong class="pts-plus">Received</strong>' : 'Not received' ?></span>
</div>
</div>

<div class="status-controls">
<form method="POST" action="<?= url('/admin/booking/status') ?>" class="status-select">
    <?= csrf_field() ?>
    <input type="hidden" name="booking_id" value="<?= (int) $b['id'] ?>">
    <label for="status">Booking status</label>
    <div>
    <select name="status" id="status" class="select">
        <?php foreach (EventBooking::STATUS as $k => $label): ?>
        <option value="<?= e($k) ?>"<?= $k === $b['status'] ? ' selected' : '' ?>><?= e($label) ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit" class="btn">Update</button>
    </div>
</form>

<form method="POST" action="<?= url('/admin/booking/deposit') ?>">
    <?= csrf_field() ?>
    <input type="hidden" name="booking_id" value="<?= (int) $b['id'] ?>">
    <button type="submit" class="btn btn-light">
    <?= (int) $b['deposit_paid'] ? 'Mark deposit not received' : 'Mark deposit received' ?>
    </button>
</form>
</div>

<p class="crumbs"><a href="<?= url('/admin/bookings') ?>">&larr; Back to bookings</a></p>
