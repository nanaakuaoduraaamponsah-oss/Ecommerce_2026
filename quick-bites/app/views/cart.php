
<?php
/*
 * AI Contribution: 40%
 * Independent Contribution: 60%
 *
 * AI-assisted sections:
 * - Assistance with organising cart items and their details.
 * - Suggestions for displaying quantities and item subtotals.
 * - Assistance with presenting cart totals and order adjustments.
 * - Suggestions for handling empty cart and removal states.
 *
 * Independently developed:
 * - Defining the shopping cart requirements.
 * - Determining the information displayed for each cart item.
 * - Establishing how customers review and modify their selections.
 * - Integrating the cart with the checkout process.
 */
?>

<h1>Your cart</h1>

<?php if (!$items): ?>
<div class="empty">
    <p>Your cart is empty.</p>
    <a href="<?= url('/menu') ?>" class="btn">Browse the menu</a>
</div>
<?php else: ?>
<div class="cart">
    <?php foreach ($items as $item): ?>
    <div class="cart-row">
        <div class="cart-name">
        <strong><?= e($item['name']) ?></strong>
        <?php if ($item['details']): ?><small class="line-detail"><?= e($item['details']) ?></small><?php endif; ?>
        <small>GH₵ <?= number_format($item['price'], 2) ?> each</small>
        </div>

        <form method="POST" action="<?= url('/cart/update') ?>" class="cart-qty">
        <?= csrf_field() ?>
        <input type="hidden" name="line_key" value="<?= e($item['key']) ?>">
        <input type="number" name="quantity" value="<?= $item['quantity'] ?>" min="0" max="20" class="qty">
        <button type="submit" class="btn btn-small btn-light">Update</button>
        </form>

        <div class="cart-sub">GH₵ <?= number_format($item['subtotal'], 2) ?></div>

        <form method="POST" action="<?= url('/cart/remove') ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="line_key" value="<?= e($item['key']) ?>">
        <button type="submit" class="link-btn">Remove</button>
        </form>
    </div>
    <?php endforeach; ?>

    <div class="cart-total">
    <span>Total</span>
    <strong>GH₵ <?= number_format($total, 2) ?></strong>
    </div>

    <div class="cart-actions">
    <a href="<?= url('/menu') ?>" class="btn btn-light">Continue shopping</a>
    <?php if (current_user()): ?>
        <a href="<?= url('/checkout') ?>" class="btn">Proceed to checkout</a>
    <?php else: ?>
        <a href="<?= url('/login') ?>" class="btn">Log in to checkout</a>
    <?php endif; ?>
    </div>
</div>
<?php endif; ?>
