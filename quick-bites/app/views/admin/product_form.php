
<?php
/*
 * AI Contribution: 30%
 * Independent Contribution: 70%
 *
 * AI-assisted sections:
 * - Suggestions for organising the product creation form.
 * - Assistance with structuring product input fields.
 * - Suggestions for presenting image upload functionality.
 *
 * Independently developed:
 * - Determining the information required for each product.
 * - Defining the product creation and editing requirements.
 * - Selecting the fields administrators use to manage products.
 * - Integrating the form with product management operations.
 */
?>

<?php
$section = 'products';
include BASE_PATH . '/app/views/admin/_nav.php';
$editing = $product !== null;
?>

<div class="admin-head">
<h1><?= $editing ? 'Edit item' : 'Add item' ?></h1>
<a href="<?= url('/admin/products') ?>" class="btn btn-light">&larr; Back</a>
</div>

<?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>

<form method="POST" enctype="multipart/form-data" class="form-box admin-form"
    action="<?= url($editing ? '/admin/products/update' : '/admin/products/create') ?>">
<?= csrf_field() ?>
<?php if ($editing): ?><input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>"><?php endif; ?>

<label>Name
    <input type="text" name="name" maxlength="120" value="<?= e($values['name'] ?? '') ?>" required>
</label>

<label>Description
    <textarea name="description" rows="3" maxlength="1000"><?= e($values['description'] ?? '') ?></textarea>
</label>

<label>Price (GH₵)
    <input type="number" name="price" step="0.01" min="0.01" max="10000"
        value="<?= e((string) ($values['price'] ?? '')) ?>" required>
</label>

<label>Category
    <input type="text" name="category" list="category-list" maxlength="50"
        value="<?= e($values['category'] ?? '') ?>" required>
    <datalist id="category-list">
    <?php foreach ($categories as $c): ?><option value="<?= e($c) ?>"><?php endforeach; ?>
    </datalist>
</label>

<label>Photo <small>(JPG, PNG or WebP, max 2 MB)</small>
    <input type="file" name="image" accept="image/jpeg,image/png,image/webp">
</label>

<?php if ($editing && ($img = product_image_url($product['image']))): ?>
    <img src="<?= e($img) ?>" alt="Current photo" class="current-img">
    <label class="check"><input type="checkbox" name="remove_image" value="1"> Remove current photo</label>
<?php endif; ?>

    <label class="check">
    <input type="checkbox" name="has_heat" value="1" <?= !empty($values['has_heat']) ? 'checked' : '' ?>>
    Customers choose a heat level (Mild to Brave)
</label>

<label class="check">
    <input type="checkbox" name="is_available" value="1" <?= !empty($values['is_available']) ? 'checked' : '' ?>>
    Available on the menu
</label>

<button type="submit" class="btn btn-block">Save</button>
</form>

<?php if ($editing): ?>
<form method="POST" action="<?= url('/admin/products/delete') ?>" class="danger admin-form">
    <?= csrf_field() ?>
    <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
    <strong>Delete this item</strong>
    <p class="muted-text">Items that appear in past orders can't be deleted. Mark them sold out instead.</p>
    <label class="check"><input type="checkbox" name="confirm" value="1" required> Yes, delete <?= e($product['name']) ?></label>
    <button type="submit" class="btn btn-danger">Delete</button>
</form>
<?php endif; ?>
