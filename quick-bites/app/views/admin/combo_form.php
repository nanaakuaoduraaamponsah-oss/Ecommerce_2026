
<?php
/*
 * AI Contribution: 40%
 * Independent Contribution: 60%
 *
 * AI-assisted sections:
 * - Assistance with structuring the combo creation and editing form.
 * - Suggestions for presenting product selection options.
 * - Assistance with organising combo pricing and availability fields.
 *
 * Independently developed:
 * - Determining the information required to create a combo.
 * - Defining how products are selected and included in combos.
 * - Establishing the combo management requirements.
 * - Integrating the form with the combo management functionality.
 */
?>

<?php
$section = 'products';
include BASE_PATH . '/app/views/admin/_nav.php';
$editing = $combo !== null;
$picked  = $values['items'] ?? [];
?>

<div class="admin-head">
<h1><?= $editing ? 'Edit combo' : 'Add combo' ?></h1>
<a href="<?= url('/admin/combos') ?>" class="btn btn-light">&larr; Back</a>
</div>

<?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>

<form method="POST" class="form-box admin-form"
    action="<?= url($editing ? '/admin/combos/update' : '/admin/combos/create') ?>">
<?= csrf_field() ?>
<?php if ($editing): ?><input type="hidden" name="combo_id" value="<?= (int) $combo['id'] ?>"><?php endif; ?>

<label>Name
    <input type="text" name="name" maxlength="80" value="<?= e($values['name'] ?? '') ?>" required>
</label>

<label>Description
    <textarea name="description" rows="2" maxlength="255"><?= e($values['description'] ?? '') ?></textarea>
</label>

<label>Combo price (GH₵)
    <input type="number" name="price" step="0.01" min="0.01" max="10000"
        value="<?= e((string) ($values['price'] ?? '')) ?>" required>
</label>

<fieldset class="picker">
    <legend>What is in the combo <small>(enter a quantity for each item to include, leave 0 to skip)</small></legend>
    <?php foreach ($products as $p): ?>
    <label class="picker-row">
        <span><?= e($p['name']) ?>
        <small><?= e($p['category']) ?> · GH₵ <?= number_format((float) $p['price'], 2) ?><?= (int) $p['is_available'] ? '' : ' · sold out' ?></small></span>
        <input type="number" name="qty[<?= (int) $p['id'] ?>]" min="0" max="20"
            value="<?= (int) ($picked[(int) $p['id']] ?? 0) ?>">
    </label>
    <?php endforeach; ?>
</fieldset>

<fieldset class="picker">
    <legend>When is it on sale? <small>(leave both empty for all day)</small></legend>
    <div class="time-row">
        <label>From
        <input type="time" name="from" value="<?= e($values['from'] ?? '') ?>">
        </label>
        <label>Until
        <input type="time" name="until" value="<?= e($values['until'] ?? '') ?>">
        </label>
    </div>
</fieldset>

<label class="check">
    <input type="checkbox" name="active" value="1" <?= !empty($values['active']) ? 'checked' : '' ?>>
    Show this combo on the menu
</label>

<button type="submit" class="btn btn-block">Save</button>
</form>

<?php if ($editing): ?>
<form method="POST" action="<?= url('/admin/combos/delete') ?>" class="danger admin-form">
    <?= csrf_field() ?>
    <input type="hidden" name="combo_id" value="<?= (int) $combo['id'] ?>">
    <strong>Delete this combo</strong>
    <p class="muted-text">Past orders keep their details. If you only want to stop selling it for now, untick "Show this combo" instead.</p>
    <label class="check"><input type="checkbox" name="confirm" value="1" required> Yes, delete <?= e($combo['name']) ?></label>
    <button type="submit" class="btn btn-danger">Delete</button>
</form>
<?php endif; ?>
