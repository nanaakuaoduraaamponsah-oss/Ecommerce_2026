
<?php
/*
 * AI Contribution: 30%
 * Independent Contribution: 70%
 *
 * AI-assisted sections:
 * - Suggestions for organising the checkout form.
 * - Assistance with the presentation of order summaries.
 * - Suggestions for displaying pickup and delivery options.
 *
 * Independently developed:
 * - Determining the information customers must provide.
 * - Deciding the checkout page structure and user flow.
 * - Selecting the information displayed in the order summary.
 * - Integrating the page with the application's checkout process.
 */
?>
<h1>Checkout</h1>
<?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>

<div class="checkout" data-subtotal="<?= number_format((float) $subtotal, 2, '.', '') ?>" data-fee="<?= number_format((float) $fee, 2, '.', '') ?>">
<form method="POST" action="<?= url('/checkout') ?>" class="form-box checkout-form">
    <?= csrf_field() ?>

    <fieldset class="choice">
    <legend>How would you like to get your order?</legend>
    <label class="choice-opt">
        <input type="radio" name="order_type" value="pickup" <?= ($form['type'] ?? 'pickup') === 'pickup' ? 'checked' : '' ?>>
        <span><strong>Pickup</strong><small>Free. We'll tell you when it's ready.</small></span>
    </label>
    <label class="choice-opt">
        <input type="radio" name="order_type" value="delivery" <?= ($form['type'] ?? '') === 'delivery' ? 'checked' : '' ?>>
        <span><strong>Delivery</strong><small>+ GH₵ <?= number_format($fee, 2) ?> delivery fee</small></span>
    </label>
    </fieldset>

    <label>Phone number
    <input type="tel" name="phone" value="<?= e($form['phone'] ?? '') ?>" required>
    </label>

    <label id="address-wrap">Delivery address <small>(required for delivery)</small>
    <input type="text" name="address" id="address" maxlength="255" value="<?= e($form['address'] ?? '') ?>"
        placeholder="Area, street, landmark">
    </label>

    <label>Notes <small>(optional)</small>
    <input type="text" name="notes" maxlength="255" value="<?= e($form['notes'] ?? '') ?>"
        placeholder="e.g. extra pepper, no ice">
    </label>

    <div class="pay-note">
        <strong>Payment:</strong> you pay securely online with Paystack, using MTN MoMo, Telecel Cash,
        AirtelTigo Money or card. After you tap the button you will be taken to Paystack's payment page.
    </div>

    <button type="submit" class="btn btn-block"<?= $payReady ? '' : ' disabled' ?>>Place order &amp; pay</button>
</form>

<aside class="summary">
    <h2>Order summary</h2>
    <?php foreach ($items as $i): ?>
    <div class="summary-row">
        <span><?= (int) $i['quantity'] ?> × <?= e($i['name']) ?>
        <?php if ($i['details']): ?><small class="line-detail"><?= e($i['details']) ?></small><?php endif; ?></span>
        <span>GH₵ <?= number_format($i['subtotal'], 2) ?></span>
    </div>
    <?php endforeach; ?>
    <div class="summary-row"><span>Subtotal</span><span>GH₵ <?= number_format($subtotal, 2) ?></span></div>
    <div class="summary-row muted"><span>Delivery</span><span id="delivery-label">GH₵ <?= number_format($fee, 2) ?> if delivered</span></div>
    <div class="summary-row"><strong>Total to pay</strong><strong id="grand-total">GH₵ <?= number_format($subtotal, 2) ?></strong></div>
    <a href="<?= url('/cart') ?>" class="link-btn">Edit cart</a>
</aside>
</div>

<script src="<?= url('/js/checkout.js') ?>" defer></script>
