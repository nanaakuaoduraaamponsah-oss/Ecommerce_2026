
<?php
/*
 * AI Contribution: 30%
 * Independent Contribution: 70%
 *
 * AI-assisted sections:
 * - Suggestions for organising product information.
 * - Assistance with structuring the product details layout.
 * - Suggestions for presenting product selection options.
 *
 * Independently developed:
 * - Determining the information displayed for each product.
 * - Deciding how customers interact with product options.
 * - Establishing the product-to-cart interaction.
 * - Integrating the page with the product browsing process.
 */
?>

<p class="crumbs"><a href="<?= url('/menu') ?>">&larr; Back to menu</a></p>

<section class="detail">
<div class="detail-img">
    <?php if ($img = product_image_url($product['image'] ?? null)): ?>
    <img src="<?= e($img) ?>" alt="<?= e($product['name']) ?>">
    <?php else: ?><?= e(mb_substr($product['name'], 0, 1)) ?><?php endif; ?>
 </div>

<div class="detail-info">
    <span class="badge"><?= e($product['category']) ?></span>
    <h1><?= e($product['name']) ?></h1>
    <p class="detail-desc"><?= e($product['description']) ?></p>
    <p class="detail-price">GH₵ <?= number_format((float) $product['price'], 2) ?></p>

    <form method="POST" action="<?= url('/cart/add') ?>">
    <?= csrf_field() ?>
    <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">

    <?php if ((int) $product['has_heat']): ?>
        <fieldset class="heat">
        <legend>How hot?</legend>
        <div class="heat-row">
            <?php $n = 1; foreach (Product::HEAT_LEVELS as $key => $label): ?>
            <label class="heat-opt heat-<?= e($key) ?>">
                <input type="radio" name="heat" value="<?= e($key) ?>" <?= $key === 'medium' ? 'checked' : '' ?>>
                <span class="heat-face"><span class="peppers"><?= str_repeat('🌶', $n) ?></span><b><?= e($label) ?></b></span>
            </label>
            <?php $n++; endforeach; ?>
        </div>
        </fieldset>
    <?php endif; ?>

    <div class="add-form">
        <label>Quantity
        <input type="number" name="quantity" value="1" min="1" max="20" class="qty">
        </label>
        <button type="submit" class="btn">Add to cart</button>
    </div>
    </form>
</div>
</section>
