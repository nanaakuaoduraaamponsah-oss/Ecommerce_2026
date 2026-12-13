
<?php
/*
 * AI Contribution: 40%
 * Independent Contribution: 60%
 *
 * AI-assisted sections:
 * - Assistance with organising event booking details.
 * - Suggestions for presenting booking items and quotation breakdowns.
 * - Assistance with displaying booking status and deposit information.
 *
 * Independently developed:
 * - Determining the booking information customers should access.
 * - Defining how catering requests and their selected items are displayed.
 * - Establishing how customers view booking progress.
 * - Integrating the page with the booking management functionality.
 */
?>

<p class="crumbs"><a href="<?= url('/bookings') ?>">&larr; All bookings</a></p>

<div class="order-head">
<h1>Booking #<?= (int) $b['id'] ?></h1>
<span class="status status-<?= e($b['status']) ?>"><?= e(EventBooking::STATUS[$b['status']] ?? $b['status']) ?></span>
</div>
<p class="muted-text">
<?= e(EventBooking::TYPES[$b['event_type']] ?? '') ?> &middot;
<?= e(date('D j M Y', strtotime($b['event_date']))) ?>, food ready by <?= e(date('g:i A', strtotime($b['event_time']))) ?> &middot;
<?= (int) $b['guests'] ?> guests
</p>

<div class="cart order-box">
<p class="muted-text">Venue: <?= e($b['venue']) ?><br>Phone: <?= e($b['phone']) ?>
    <?php if ($b['notes']): ?><br>Notes: <?= e($b['notes']) ?><?php endif; ?></p>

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
    <span>Deposit</span>
    <span>GH₵ <?= number_format((float) $b['deposit'], 2) ?> &middot;
    <?= (int) $b['deposit_paid'] ? '<strong class="pts-plus">Paid</strong>' : 'Not yet paid' ?></span>
</div>
</div>

<?php if (!(int) $b['deposit_paid']): ?>
<?php if ($b['status'] === 'pending'): ?>
<p class="pay-note">We will contact you on <?= e($b['phone']) ?> to confirm availability.
    Once your date is confirmed, you can pay your deposit here to secure it.</p>
<?php elseif ($b['status'] === 'confirmed' && Paystack::enabled()): ?>
<form method="POST" action="<?= url('/pay/booking') ?>" class="order-pay">
    <?= csrf_field() ?>
    <input type="hidden" name="booking_id" value="<?= (int) $b['id'] ?>">
    <button type="submit" class="btn btn-lg">Pay deposit: GH₵ <?= number_format((float) $b['deposit'], 2) ?></button>
    <small class="muted-text">Mobile Money or card, secured by Paystack.</small>
</form>
<?php endif; ?>
<?php endif; ?>
