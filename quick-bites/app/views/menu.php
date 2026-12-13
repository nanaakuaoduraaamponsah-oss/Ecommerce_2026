
<?php
/*
 * AI Contribution: 30%
 * Independent Contribution: 70%
 *
 * AI-assisted sections:
 * - Assistance with organising product and combo displays.
 * - Suggestions for implementing category filter presentation.
 * - Assistance with structuring the menu layout.
 *
 * Independently developed:
 * - Determining how products and combos should be presented.
 * - Defining the menu categories and browsing experience.
 * - Deciding how customers access individual product details.
 * - Integrating the menu with the shopping cart functionality.
 */
?>


<h1>Our Menu</h1>

<div class="filters">
<a href="<?= url('/menu') ?>" class="pill<?= $selected === '' ? ' active' : '' ?>">All</a>
<?php foreach ($categories as $cat): ?>
    <a href="<?= url('/menu?category=' . urlencode($cat)) ?>"
    class="pill<?= $selected === $cat ? ' active' : '' ?>"><?= e($cat) ?></a>
<?php endforeach; ?>
</div>

<?php if ($combos): ?>
<h2>Combos &amp; deals</h2>
<div class="grid">
    <?php foreach ($combos as $c): ?>
    <?php include BASE_PATH . '/app/views/partials/combo_card.php'; ?>
    <?php endforeach; ?>
</div>
<h2>Everything on the menu</h2>
<?php endif; ?>

<?php if (!$products): ?>
<p>No items available right now. Please check back soon.</p>
<?php else: ?>
<div class="grid">
    <?php foreach ($products as $p): ?>
    <?php include BASE_PATH . '/app/views/partials/product_card.php'; ?>
    <?php endforeach; ?>
</div>
<?php endif; ?>
