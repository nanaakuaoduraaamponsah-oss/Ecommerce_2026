
<?php
/*
 * AI Contribution: 30%
 * Independent Contribution: 70%
 *
 * AI-assisted sections:
 * - Assistance with organising the combo management display.
 * - Suggestions for presenting combo prices and availability.
 * - Assistance with structuring administrative action links.
 *
 * Independently developed:
 * - Determining how combo packages should be managed.
 * - Selecting the information displayed for each combo.
 * - Defining how administrators access combo creation and editing.
 * - Integrating the page with combo management functionality.
 */
?>

<?php
$section = 'products'; $menuTab = 'combos';
include BASE_PATH . '/app/views/admin/_nav.php';
include BASE_PATH . '/app/views/admin/_menu_tabs.php';
?>

<div class="admin-head">
<h1>Combos</h1>
<a href="<?= url('/admin/combos/new') ?>" class="btn">+ Add combo</a>
</div>

<?php if (!$combos): ?>
<p class="muted-text">No combos yet.</p>
<?php else: ?>
<div class="table-wrap">
    <table class="table">
    <thead><tr><th>Combo</th><th>Price</th><th>Available</th><th>Status</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($combos as $c): ?>
        <tr>
        <td>
            <strong><?= e($c['name']) ?></strong>
            <small><?= e(implode(', ', $c['contents'])) ?></small>
        </td>
        <td>
            GH₵ <?= number_format((float) $c['price'], 2) ?>
            <small>
            <?php if ($c['savings'] > 0): ?>Items cost GH₵ <?= number_format($c['regular_price'], 2) ?> · saves GH₵ <?= number_format($c['savings'], 2) ?>
            <?php else: ?>No saving over buying separately<?php endif; ?>
            </small>
        </td>
        <td><?= e($c['window']) ?></td>
        <td>
            <?php if (!(int) $c['is_active']): ?>
            <span class="status status-off">Hidden</span>
            <?php elseif ($c['open']): ?>
            <span class="status status-completed">On sale now</span>
            <?php else: ?>
            <span class="status status-pending">Not on sale right now</span>
            <small>Outside its time window, or an item is sold out</small>
            <?php endif; ?>
        </td>
        <td class="actions">
            <form method="POST" action="<?= url('/admin/combos/toggle') ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="combo_id" value="<?= (int) $c['id'] ?>">
            <button type="submit" class="btn btn-small btn-light"><?= (int) $c['is_active'] ? 'Hide' : 'Show' ?></button>
            </form>
            <a href="<?= url('/admin/combos/edit?id=' . (int) $c['id']) ?>" class="btn btn-small">Edit</a>
        </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
    </table>
</div>
<?php endif; ?>
