
<?php
/*
 * AI Contribution: 30%
 * Independent Contribution: 70%
 *
 * AI-assisted sections:
 * - Assistance with organising the fruit management display.
 * - Suggestions for presenting fruit prices and availability.
 * - Assistance with structuring featured juice mix information.
 *
 * Independently developed:
 * - Determining how administrators manage available fruits.
 * - Defining the information displayed for each fruit.
 * - Establishing navigation to fruit and featured mix management.
 * - Integrating the page with the juice management functionality.
 */
?>

<?php
$section = 'products'; $menuTab = 'juice';
include BASE_PATH . '/app/views/admin/_nav.php';
include BASE_PATH . '/app/views/admin/_menu_tabs.php';
?>

<div class="admin-head">
<h1>Fruits</h1>
<a href="<?= url('/admin/juice/fruit/new') ?>" class="btn">+ Add fruit</a>
</div>
<p class="muted-text">Customers build their own juice from these fruits. Each fruit adds its price on top of the base price.</p>

<?php if (!$fruits): ?>
<p class="muted-text">No fruits yet.</p>
<?php else: ?>
<div class="table-wrap">
    <table class="table">
    <thead><tr><th>Fruit</th><th>Adds</th><th>Status</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($fruits as $f): ?>
        <tr>
        <td>
            <span class="swatch" data-bg="<?= e($f['color']) ?>"></span>
            <strong><?= e($f['name']) ?></strong>
            <?php if ($usage[(int) $f['id']] > 0): ?><small>Used in <?= (int) $usage[(int) $f['id']] ?> saved mix<?= $usage[(int) $f['id']] === 1 ? '' : 'es' ?></small><?php endif; ?>
        </td>
        <td>GH₵ <?= number_format((float) $f['price'], 2) ?></td>
        <td>
            <?php if ((int) $f['available']): ?>
            <span class="status status-completed">Available</span>
            <?php else: ?>
            <span class="status status-off">Unavailable</span>
            <?php endif; ?>
        </td>
        <td class="actions">
            <form method="POST" action="<?= url('/admin/juice/fruit/toggle') ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="fruit_id" value="<?= (int) $f['id'] ?>">
            <button type="submit" class="btn btn-small btn-light"><?= (int) $f['available'] ? 'Mark unavailable' : 'Make available' ?></button>
            </form>
            <a href="<?= url('/admin/juice/fruit/edit?id=' . (int) $f['id']) ?>" class="btn btn-small">Edit</a>
        </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
    </table>
</div>
<?php endif; ?>

<div class="admin-head section-gap">
<h1>Featured blends</h1>
<a href="<?= url('/admin/juice/mix/new') ?>" class="btn">+ Add blend</a>
</div>
<p class="muted-text">These ready-made drinks appear on the Juice Studio page as "Community Blends of the Week".</p>

<?php if (!$mixes): ?>
<p class="muted-text">No featured blends yet.</p>
<?php else: ?>
<div class="table-wrap">
    <table class="table">
    <thead><tr><th>Blend</th><th>Price</th><th>Status</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($mixes as $m): ?>
        <tr>
        <td><strong><?= e($m['name']) ?></strong><small><?= e($m['summary']) ?></small></td>
        <td>GH₵ <?= number_format((float) $m['price'], 2) ?></td>
        <td>
            <?php if ($m['valid']): ?>
            <span class="status status-completed">On sale</span>
            <?php else: ?>
            <span class="status status-pending">A fruit is unavailable</span>
            <?php endif; ?>
        </td>
        <td class="actions">
            <a href="<?= url('/admin/juice/mix/edit?id=' . (int) $m['id']) ?>" class="btn btn-small">Edit</a>
        </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
    </table>
</div>
<?php endif; ?>

<script src="<?= url('/js/admin-juice.js') ?>" defer></script>
