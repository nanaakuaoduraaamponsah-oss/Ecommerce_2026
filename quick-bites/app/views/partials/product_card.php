
<?php
/*
 * AI Contribution: 30%
 * Independent Contribution: 70%
 *
 * AI-assisted sections:
 * - Assistance with structuring the reusable product card.
 * - Suggestions for presenting product images, prices and categories.
 * - Assistance with organising product action buttons.
 *
 * Independently developed:
 * - Determining the product information displayed on each card.
 * - Defining how customers access product details.
 * - Establishing the product-to-cart interaction.
 * - Integrating the component into the menu display.
 */
?>

<article class="card">
<a href="<?= url('/product?id=' . (int) $p['id']) ?>" class="card-link">
    <div class="card-img">
    <?php if ($img = product_image_url($p['image'] ?? null)): ?>
        <img src="<?= e($img) ?>" alt="<?= e($p['name']) ?>" loading="lazy">
    <?php else: ?><?= e(mb_substr($p['name'], 0, 1)) ?><?php endif; ?>
    </div>
    <span class="badge"><?= e($p['category']) ?></span>
    <h3><?= e($p['name']) ?></h3>
</a>
<p><?= e($p['description']) ?></p>
<div class="card-footer">
    <strong>GH₵ <?= number_format((float) $p['price'], 2) ?></strong>
    <?php if ((int) $p['has_heat']): ?>
    <a href="<?= url('/product?id=' . (int) $p['id']) ?>" class="btn btn-small">Choose heat</a>
    <?php else: ?>
    <form method="POST" action="<?= url('/cart/add') ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="product_id" value="<?= (int) $p['id'] ?>">
        <input type="hidden" name="quantity" value="1">
        <button type="submit" class="btn btn-small">Add</button>
    </form>
    <?php endif; ?>
</div>
</article>
