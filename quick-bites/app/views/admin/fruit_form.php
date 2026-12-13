
<?php
/*
 * AI Contribution: 30%
 * Independent Contribution: 70%
 *
 * AI-assisted sections:
 * - Suggestions for organising the fruit management form.
 * - Assistance with presenting fruit details and pricing fields.
 * - Suggestions for including the fruit colour selection field.
 *
 * Independently developed:
 * - Determining the information required for each fruit.
 * - Defining how administrators add and update fruit records.
 * - Establishing the fruit pricing and availability requirements.
 * - Integrating the form with fruit management functionality.
 */
?>

<?php
$section = 'products';
include BASE_PATH . '/app/views/admin/_nav.php';
$editing = $fruit !== null;
$color   = preg_match('/^#[0-9a-fA-F]{6}$/', (string) ($values['color'] ?? '')) ? $values['color'] : '#ffb703';
?>

<div class="admin-head">
<h1><?= $editing ? 'Edit fruit' : 'Add fruit' ?></h1>
<a href="<?= url('/admin/juice') ?>" class="btn btn-light">&larr; Back</a>
</div>

<?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>

<form method="POST" class="form-box admin-form"
    action="<?= url($editing ? '/admin/juice/fruit/update' : '/admin/juice/fruit/create') ?>">
<?= csrf_field() ?>
<?php if ($editing): ?><input type="hidden" name="fruit_id" value="<?= (int) $fruit['id'] ?>"><?php endif; ?>

<label>Name
    <input type="text" name="name" maxlength="40" value="<?= e($values['name'] ?? '') ?>" required>
</label>

<label>Extra price per fruit (GH₵)
    <input type="number" name="price" step="0.01" min="0" max="100"
        value="<?= e((string) ($values['price'] ?? '')) ?>" required>
</label>

<label>Colour <small>(shown in the juice preview)</small>
    <input type="color" name="color" value="<?= e($color) ?>">
</label>

<button type="submit" class="btn btn-block">Save</button>
</form>

<?php if ($editing): ?>
<form method="POST" action="<?= url('/admin/juice/fruit/delete') ?>" class="danger admin-form">
    <?= csrf_field() ?>
    <input type="hidden" name="fruit_id" value="<?= (int) $fruit['id'] ?>">
    <strong>Delete this fruit</strong>
    <p class="muted-text">
    <?php if ($used > 0): ?>This fruit is used in <?= (int) $used ?> saved mix<?= $used === 1 ? '' : 'es' ?>, so it cannot be deleted. Mark it unavailable instead.
    <?php else: ?>Not used in any saved mix. If you only want to stop offering it for now, mark it unavailable instead.<?php endif; ?>
    </p>
    <label class="check"><input type="checkbox" name="confirm" value="1" required> Yes, delete <?= e($fruit['name']) ?></label>
    <button type="submit" class="btn btn-danger">Delete</button>
</form>
<?php endif; ?>
