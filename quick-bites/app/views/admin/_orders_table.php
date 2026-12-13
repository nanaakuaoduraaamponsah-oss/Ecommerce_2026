
<?php
/*
 * AI Contribution: 30%
 * Independent Contribution: 70%
 *
 * AI-assisted sections:
 * - Assistance with structuring the reusable order table.
 * - Suggestions for presenting order status and payment information.
 * - Assistance with formatting customer and order details.
 *
 * Independently developed:
 * - Determining the order information displayed to administrators.
 * - Defining the table columns and management actions.
 * - Establishing the reusable structure for displaying orders.
 * - Integrating the component with the administrative order pages.
 */
?>

<?php if (!$orders): ?>
<p class="muted-text">No orders here.</p>
<?php else: ?>
<div class="table-wrap">
    <table class="table">
    <thead>
        <tr><th>Order</th><th>Customer</th><th>Type</th><th>Total</th><th>Placed</th><th>Status</th><th></th></tr>
    </thead>
    <tbody>
    <?php foreach ($orders as $o): ?>
        <tr>
        <td><strong>#<?= (int) $o['id'] ?></strong></td>
        <td><?= e($o['customer_name']) ?><small><?= e($o['phone']) ?></small></td>
        <td><?= $o['type'] === 'delivery' ? 'Delivery' : 'Pickup' ?></td>
        <td>GH₵ <?= number_format((float) $o['total'], 2) ?><small><?= e(Order::paymentInfo($o)[0]) ?></small></td>
        <td><?= e(date('j M, g:i A', strtotime($o['created_at']))) ?></td>
        <td><span class="status status-<?= e($o['status']) ?>"><?= e(Order::LABELS[$o['status']] ?? $o['status']) ?></span></td>
        <td class="actions"><a href="<?= url('/admin/order?id=' . (int) $o['id']) ?>" class="btn btn-small">Manage</a></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
    </table>
</div>
<?php endif; ?>
