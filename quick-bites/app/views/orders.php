
<?php
/*
 * AI Contribution: 30%
 * Independent Contribution: 70%
 *
 * AI-assisted sections:
 * - Suggestions for organising the order history layout.
 * - Assistance with presenting order dates and status labels.
 * - Suggestions for displaying order totals.
 *
 * Independently developed:
 * - Determining how customers access previous orders.
 * - Selecting the information displayed for each order.
 * - Establishing navigation to individual order details.
 * - Integrating the page with customer order records.
 */
?>

<h1>My orders</h1>

<?php if (!$orders): ?>
<div class="empty">
    <p>You haven't placed any orders yet.</p>
    <a href="<?= url('/menu') ?>" class="btn">Browse the menu</a>
</div>
<?php else: ?>
<div class="order-list">
    <?php foreach ($orders as $o): ?>
    <a href="<?= url('/order?id=' . (int) $o['id']) ?>" class="order-card">
        <div>
        <strong>Order #<?= (int) $o['id'] ?></strong>
        <small><?= e(date('j M Y, g:i A', strtotime($o['created_at']))) ?> &middot; <?= $o['type'] === 'delivery' ? 'Delivery' : 'Pickup' ?></small>
        </div>
        <span class="status status-<?= e($o['status']) ?>"><?= e(Order::LABELS[$o['status']] ?? $o['status']) ?></span>
        <strong class="order-total">GH₵ <?= number_format((float) $o['total'], 2) ?></strong>
    </a>
    <?php endforeach; ?>
</div>
<?php endif; ?>
