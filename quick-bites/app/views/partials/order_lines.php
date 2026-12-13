
<?php
/*
 * AI Contribution: 30%
 * Independent Contribution: 70%
 *
 * AI-assisted sections:
 * - Assistance with organising individual order line items.
 * - Suggestions for presenting item subtotals and order adjustments.
 * - Assistance with displaying delivery fees and discounts.
 *
 * Independently developed:
 * - Determining the information displayed for each order item.
 * - Defining how order costs and adjustments are presented.
 * - Establishing a reusable structure for order summaries.
 * - Integrating the component into order and checkout pages.
 */
?>

<?php foreach ($items as $i): ?>
<div class="summary-row">
    <span><?= (int) $i['quantity'] ?> × <?= e($i['name']) ?>
    <?php if (!empty($i['details'])): ?><small class="line-detail"><?= e($i['details']) ?></small><?php endif; ?></span>
    <span>GH₵ <?= number_format((float) $i['subtotal'], 2) ?></span>
</div>
<?php endforeach; ?>
<?php if ((float) $order['discount'] > 0): ?>
<div class="summary-row muted">
    <span>Bite Points discount (<?= (int) $order['points_used'] ?> pts)</span>
    <span>− GH₵ <?= number_format((float) $order['discount'], 2) ?></span>
</div>
<?php endif; ?>
<?php if ((float) $order['delivery_fee'] > 0): ?>
<div class="summary-row muted"><span>Delivery fee</span><span>GH₵ <?= number_format((float) $order['delivery_fee'], 2) ?></span></div>
<?php endif; ?>
