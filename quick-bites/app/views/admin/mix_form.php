
<?php
/*
 * AI Contribution: 40%
 * Independent Contribution: 60%
 *
 * AI-assisted sections:
 * - Assistance with organising the featured juice mix form.
 * - Suggestions for presenting fruit selection options.
 * - Assistance with structuring the mix creation and editing interface.
 *
 * Independently developed:
 * - Determining how featured juice blends should be managed.
 * - Defining the fruit selection requirements for each blend.
 * - Establishing the information administrators provide when creating blends.
 * - Integrating the form with juice mix management functionality.
 */
?>

<?php
$section = 'products';
include BASE_PATH . '/app/views/admin/_nav.php';
$editing = $mix !== null;
$picked  = array_map('intval', $values['fruits'] ?? []);
?>

<div class="admin-head">
<h1><?= $editing ? 'Edit blend' : 'Add blend' ?></h1>
<a href="<?= url('/admin/juice') ?>" class="btn btn-light">&larr; Back</a>
</div>

<?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>

<form method="POST" class="form-box admin-form"
    action="<?= url($editing ? '/admin/juice/mix/update' : '/admin/juice/mix/create') ?>">
<?= csrf_field() ?>
<?php if ($editing): ?><input type="hidden" name="mix_id" value="<?= (int) $mix['id'] ?>"><?php endif; ?>

<label>Blend name
    <input type="text" name="name" maxlength="40" value="<?= e($values['name'] ?? '') ?>" required>
</label>

<fieldset class="picker">
    <legend>Fruits <small>(pick 1 to <?= (int) JuiceMix::MAX_FRUITS ?>)</small></legend>
    <?php foreach ($fruits as $f): ?>
    <label class="check">
        <input type="checkbox" name="fruits[]" value="<?= (int) $f['id'] ?>" <?= in_array((int) $f['id'], $picked, true) ? 'checked' : '' ?>>
        <span class="swatch" data-bg="<?= e($f['color']) ?>"></span> <?= e($f['name']) ?>
    </label>
    <?php endforeach; ?>
</fieldset>

<label>Size
    <select name="size">
    <?php foreach (JuiceMix::SIZES as $k => $s): ?>
        <option value="<?= e($k) ?>"<?= ($values['size'] ?? 'regular') === $k ? ' selected' : '' ?>><?= e($s['label']) ?></option>
    <?php endforeach; ?>
    </select>
</label>

<label>Sweetness
    <select name="sweetness">
    <?php foreach (JuiceMix::SWEETNESS as $k => $label): ?>
        <option value="<?= e($k) ?>"<?= ($values['sweetness'] ?? 'normal') === $k ? ' selected' : '' ?>><?= e($label) ?></option>
    <?php endforeach; ?>
    </select>
</label>

<label>Ice
    <select name="ice">
    <?php foreach (JuiceMix::ICE as $k => $label): ?>
        <option value="<?= e($k) ?>"<?= ($values['ice'] ?? 'regular') === $k ? ' selected' : '' ?>><?= e($label) ?></option>
    <?php endforeach; ?>
    </select>
</label>

<button type="submit" class="btn btn-block">Save</button>
</form>

<?php if ($editing): ?>
<form method="POST" action="<?= url('/admin/juice/mix/delete') ?>" class="danger admin-form">
    <?= csrf_field() ?>
    <input type="hidden" name="mix_id" value="<?= (int) $mix['id'] ?>">
    <strong>Delete this blend</strong>
    <p class="muted-text">It disappears from the Juice Studio page. Past orders are not affected.</p>
    <label class="check"><input type="checkbox" name="confirm" value="1" required> Yes, delete <?= e($mix['name']) ?></label>
    <button type="submit" class="btn btn-danger">Delete</button>
</form>
<?php endif; ?>

<script src="<?= url('/js/admin-juice.js') ?>" defer></script>
