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