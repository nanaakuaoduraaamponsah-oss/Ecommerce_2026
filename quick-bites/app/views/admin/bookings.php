
<?php
/*
 * AI Contribution: 30%
 * Independent Contribution: 70%
 *
 * AI-assisted sections:
 * - Assistance with organising the event booking management table.
 * - Suggestions for presenting booking filters and status information.
 * - Suggestions for displaying customer and event summaries.
 *
 * Independently developed:
 * - Determining how administrators review event requests.
 * - Selecting the booking information displayed in the management list.
 * - Defining the booking filtering and navigation requirements.
 * - Integrating the page with administrative booking management.
 */
?>

<?php $section = 'bookings'; include BASE_PATH . '/app/views/admin/_nav.php'; ?>

<h1>Event bookings</h1>

<div class="filters">
<?php foreach ($filters as $key => $label): ?>
    <a href="<?= url('/admin/bookings?filter=' . $key) ?>"
    class="pill<?= $filter === $key ? ' active' : '' ?>"><?= e($label) ?></a>
<?php endforeach; ?>
</div>

<?php if (!$bookings): ?>
<p class="muted-text">No bookings here.</p>
<?php else: ?>
<div class="table-wrap">
    <table class="table">
    <thead><tr><th>#</th><th>Customer</th><th>Event</th><th>Date</th><th>Guests</th><th>Total</th><th>Status</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($bookings as $b): ?>
        <tr>
        <td><strong>#<?= (int) $b['id'] ?></strong></td>
        <td><?= e($b['customer_name']) ?><small><?= e($b['phone']) ?></small></td>
        <td><?= e(EventBooking::TYPES[$b['event_type']] ?? '') ?><small><?= e($b['venue']) ?></small></td>
        <td><?= e(date('D j M Y', strtotime($b['event_date']))) ?></td>
        <td><?= (int) $b['guests'] ?></td>
        <td>GH₵ <?= number_format((float) $b['total'], 2) ?></td>
        <td><span class="status status-<?= e($b['status']) ?>"><?= e(EventBooking::STATUS[$b['status']] ?? '') ?></span></td>
        <td class="actions"><a href="<?= url('/admin/booking?id=' . (int) $b['id']) ?>" class="btn btn-small">Manage</a></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
    </table>
</div>
<?php endif; ?>
