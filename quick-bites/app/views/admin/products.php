
<?php
/*
 * AI Contribution: 30%
 * Independent Contribution: 70%
 *
 * AI-assisted sections:
 * - Assistance with organising the product management table.
 * - Suggestions for presenting product prices and availability.
 * - Suggestions for displaying administrative actions.
 *
 * Independently developed:
 * - Determining the product information administrators should manage.
 * - Defining how products are displayed and organised.
 * - Establishing navigation to product creation and editing.
 * - Integrating the page with product management functionality.
 */
?>

<?php $section = 'products'; $menuTab = 'items'; include BASE_PATH . '/app/views/admin/_nav.php'; include BASE_PATH . '/app/views/admin/_menu_tabs.php'; ?>

<div class="admin-head">
<h1>Menu</h1>
<a href="<?= url('/admin/products/new') ?>" class="btn">+ Add item</a>
</div>

<?php if (!$products): ?>
<p class="muted-text">No items yet.</p>
<?php else: ?>
<div class="table-wrap">
    <table class="table">
    <thead><tr><th></th><th>Item</th><th>Price</th><th>Status</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($products as $p): ?>
        <tr>
        <td>
            <?php if ($img = product_image_url($p['image'])): ?>
            <img src="<?= e($img) ?>" alt="" class="thumb">
            <?php else: ?>
            <div class="thumb-ph"><?= e(mb_substr($p['name'], 0, 1)) ?></div>
            <?php endif; ?>
        </td>
        <td><strong><?= e($p['name']) ?></strong><small><?= e($p['category']) ?></small></td>
        <td>GH₵ <?= number_format((float) $p['price'], 2) ?></td>
        <td>
            <?php if ((int) $p['is_available']): ?>
            <span class="status status-completed">Available</span>
            <?php else: ?>
            <span class="status status-off">Sold out / hidden</span>
            <?php endif; ?>
        </td>
        <td class="actions">
            <form method="POST" action="<?= url('/admin/products/toggle') ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="product_id" value="<?= (int) $p['id'] ?>">
            <button type="submit" class="btn btn-small btn-light">
                <?= (int) $p['is_available'] ? 'Mark sold out' : 'Make available' ?>
            </button>
            </form>
            <a href="<?= url('/admin/products/edit?id=' . (int) $p['id']) ?>" class="btn btn-small">Edit</a>
        </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
    </table>
</div>
<?php endif; ?>
