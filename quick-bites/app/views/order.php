
<?php
/*
 * AI Contribution: 40%
 * Independent Contribution: 60%
 *
 * AI-assisted sections:
 * - Assistance with organising individual order details.
 * - Suggestions for presenting order items and payment information.
 * - Assistance with displaying order progress and fulfilment status.
 * - Suggestions for presenting available payment actions.
 *
 * Independently developed:
 * - Determining the information customers need when viewing an order.
 * - Defining how pickup and delivery information is presented.
 * - Establishing the order status and payment information display.
 * - Integrating the page with the order and payment processes.
 */
?>

<?php
$paid   = (int) $order['paid'] === 1;
$open   = !in_array($order['status'], ['completed', 'cancelled'], true);
$canPay = !$paid && $open && Paystack::enabled();
[$payLabel, $payClass] = Order::paymentInfo($order);
?>
<p class="crumbs"><a href="<?= url('/orders') ?>">&larr; All orders</a></p>

<div class="order-head">
<h1>Order #<?= (int) $order['id'] ?></h1>
<span class="status status-<?= e($order['status']) ?>"><?= e(Order::LABELS[$order['status']] ?? $order['status']) ?></span>
</div>
<p class="muted-text">
Placed <?= e(date('j M Y, g:i A', strtotime($order['created_at']))) ?> &middot;
<?= $order['type'] === 'delivery' ? 'Delivery' : 'Pickup' ?>
</p>

<?php if ($order['status'] === 'cancelled'): ?>
<p class="error">This order was cancelled.</p>
<?php else: ?>
<?php $current = array_search($order['status'], $steps, true); $current = $current === false ? 0 : $current; ?>
<ol class="tracker">
    <?php foreach ($steps as $idx => $step): ?>
    <li class="<?= $idx < $current ? 'done' : ($idx === $current ? 'current' : '') ?>">
        <span class="dot"><?= $idx <= $current ? '&#10003;' : $idx + 1 ?></span>
        <span class="step-label"><?= e(Order::LABELS[$step]) ?></span>
    </li>
    <?php endforeach; ?>
</ol>
<?php if ($refresh): ?><p class="muted-text center">This page refreshes automatically.</p><?php endif; ?>
<?php endif; ?>

<div class="cart order-box">
<?php include BASE_PATH . '/app/views/partials/order_lines.php'; ?>
<div class="cart-total"><span>Total</span><strong>GH₵ <?= number_format((float) $order['total'], 2) ?></strong></div>

<p class="muted-text">
    <?php if ($order['type'] === 'delivery'): ?>Deliver to: <?= e($order['address']) ?><br><?php endif; ?>
    Phone: <?= e($order['phone']) ?>
    <?php if ($order['notes']): ?><br>Notes: <?= e($order['notes']) ?><?php endif; ?>
</p>
<p>Payment: <span class="status <?= e($payClass) ?>"><?= e($payLabel) ?></span></p>
</div>

<?php if ($canPay): ?>
<form method="POST" action="<?= url('/pay/order') ?>" class="order-pay">
    <?= csrf_field() ?>
    <input type="hidden" name="order_id" value="<?= (int) $order['id'] ?>">
    <button type="submit" class="btn btn-lg">Pay now: GH₵ <?= number_format((float) $order['total'], 2) ?></button>
    <small class="muted-text">Your order is confirmed once payment is received. Mobile Money or card, secured by Paystack.</small>
</form>
<?php endif; ?>
