
<?php
/*
 * AI Contribution: 40%
 * Independent Contribution: 60%
 *
 * AI-assisted sections:
 * - Assistance with organising individual order information.
 * - Suggestions for presenting customer and delivery details.
 * - Assistance with displaying order items and payment information.
 * - Suggestions for presenting order status management controls.
 *
 * Independently developed:
 * - Determining the information administrators need to review orders.
 * - Defining how pickup and delivery details are displayed.
 * - Establishing the order management requirements.
 * - Integrating the page with the administrative order process.
 */
?>

<?php $section = 'orders'; include BASE_PATH . '/app/views/admin/_nav.php'; ?>

<div class="order-head">
<h1>Order #<?= (int) $order['id'] ?></h1>
<span class="status status-<?= e($order['status']) ?>"><?= e(Order::LABELS[$order['status']] ?? $order['status']) ?></span>
</div>
<p class="muted-text">
Placed <?= e(date('j M Y, g:i A', strtotime($order['created_at']))) ?> &middot;
<?= $order['type'] === 'delivery' ? 'Delivery' : 'Pickup' ?>
</p>

<div class="cart order-box">
<p>
    <strong><?= e($order['customer_name']) ?></strong><br>
    <span class="muted-text">Phone: <?= e($order['phone']) ?> &middot; <?= e($order['customer_email']) ?></span>
    <?php if ($order['type'] === 'delivery'): ?><br><span class="muted-text">Deliver to: <?= e($order['address']) ?></span><?php endif; ?>
    <?php if ($order['notes']): ?><br><span class="muted-text">Notes: <?= e($order['notes']) ?></span><?php endif; ?>
</p>

<?php include BASE_PATH . '/app/views/partials/order_lines.php'; ?>
<div class="cart-total"><span>Total</span><strong>GH₵ <?= number_format((float) $order['total'], 2) ?></strong></div>
<?php [$payLabel, $payClass] = Order::paymentInfo($order); ?>
<p>Payment: <span class="status <?= e($payClass) ?>"><?= e($payLabel) ?></span></p>
<?php if ($order['payment_method'] === 'online' && !(int) $order['paid']): ?>
<p class="error">Online payment not received yet. Wait for it before preparing this order.</p>
<?php endif; ?>
</div>

<div class="status-controls">
<?php if ($next): ?>
    <form method="POST" action="<?= url('/admin/order/status') ?>">
    <?= csrf_field() ?>
    <input type="hidden" name="order_id" value="<?= (int) $order['id'] ?>">
    <input type="hidden" name="status" value="<?= e($next) ?>">
    <button type="submit" class="btn">Mark as: <?= e(Order::LABELS[$next]) ?></button>
    </form>
<?php endif; ?>

<form method="POST" action="<?= url('/admin/order/status') ?>" class="status-select">
    <?= csrf_field() ?>
    <input type="hidden" name="order_id" value="<?= (int) $order['id'] ?>">
    <label for="status">Set status manually</label>
    <div>
    <select name="status" id="status" class="select">
        <?php foreach ($allowed as $s): ?>
        <option value="<?= e($s) ?>"<?= $s === $order['status'] ? ' selected' : '' ?>><?= e(Order::LABELS[$s]) ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit" class="btn btn-light">Update</button>
    </div>
</form>
</div>

<p class="crumbs"><a href="<?= url('/admin/orders') ?>">&larr; Back to orders</a></p>
