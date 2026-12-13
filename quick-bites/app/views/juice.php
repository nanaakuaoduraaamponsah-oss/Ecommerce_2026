
<?php
/*
 * AI Contribution: 30%
 * Independent Contribution: 70%
 *
 * AI-assisted sections:
 * - Assistance with structuring the juice customisation interface.
 * - Suggestions for presenting fruit selection and preparation options.
 * - Assistance with organising the form elements.
 *
 * Independently developed:
 * - Conceptualising the Juice Mix Studio feature.
 * - Determining the available fruit, sweetness, ice and size options.
 * - Defining the information customers should see when
 *   customising their juice.
 * - Integrating the page with the application's juice functionality.
 */
?>

<h1>Juice Mix Studio</h1>
<p class="muted-text">Pick up to <?= JuiceMix::MAX_FRUITS ?> fruits, make it yours, and give it a name.</p>

<?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>

<div class="studio">
<form method="POST" action="<?= url('/juice') ?>" id="juice-form" class="form-box studio-form"
        data-base="<?= e(number_format(JuiceMix::BASE_PRICE, 2, '.', '')) ?>">
    <?= csrf_field() ?>

    <fieldset class="studio-step">
    <legend>1. Choose your fruits <small id="fruit-hint"></small></legend>
    <div class="chips">
        <?php foreach ($fruits as $f): ?>
        <label class="chip">
            <input type="checkbox" name="fruits[]" value="<?= (int) $f['id'] ?>"
                data-price="<?= e(number_format((float) $f['price'], 2, '.', '')) ?>"
                data-color="<?= e($f['color']) ?>"
                <?= in_array((int) $f['id'], $sel['fruits'], true) ? 'checked' : '' ?>>
            <span class="swatch" data-bg="<?= e($f['color']) ?>"></span>
            <?= e($f['name']) ?> <small>+<?= number_format((float) $f['price'], 2) ?></small>
        </label>
        <?php endforeach; ?>
    </div>
    </fieldset>

    <fieldset class="studio-step">
    <legend>2. Size</legend>
    <div class="chips">
        <?php foreach (JuiceMix::SIZES as $key => $s): ?>
        <label class="chip">
            <input type="radio" name="size" value="<?= e($key) ?>" data-extra="<?= e(number_format($s['extra'], 2, '.', '')) ?>"
                <?= $sel['size'] === $key ? 'checked' : '' ?>>
            <?= e($s['label']) ?><?php if ($s['extra'] > 0): ?> <small>+<?= number_format($s['extra'], 2) ?></small><?php endif; ?>
        </label>
        <?php endforeach; ?>
    </div>
    </fieldset>

    <fieldset class="studio-step">
    <legend>3. Sweetness and ice</legend>
    <div class="two-col">
        <label>Sweetness
        <select name="sweetness">
            <?php foreach (JuiceMix::SWEETNESS as $k => $label): ?>
            <option value="<?= e($k) ?>"<?= $sel['sweetness'] === $k ? ' selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
        </select>
        </label>
        <label>Ice
        <select name="ice">
            <?php foreach (JuiceMix::ICE as $k => $label): ?>
            <option value="<?= e($k) ?>"<?= $sel['ice'] === $k ? ' selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
        </select>
        </label>
    </div>
    </fieldset>

    <fieldset class="studio-step">
    <legend>4. Name your creation</legend>
    <input type="text" name="mix_name" id="mix-name" maxlength="40" value="<?= e($sel['name']) ?>">
    </fieldset>

    <label>Quantity
    <input type="number" name="quantity" value="1" min="1" max="20" class="qty">
    </label>

    <div class="studio-actions">
    <button type="submit" name="action" value="cart" class="btn">Add to cart</button>
    <?php if (current_user()): ?>
        <button type="submit" name="action" value="save" class="btn btn-light">Save as favourite</button>
    <?php else: ?>
        <a href="<?= url('/login') ?>" class="muted-text">Log in to save favourites</a>
    <?php endif; ?>
    </div>
</form>

<aside class="studio-preview">
    <div class="glass"><div class="glass-fill" id="glass-fill"></div></div>
    <div class="preview-name" id="preview-name"><?= e($sel['name']) ?></div>
    <div class="preview-price">GH₵ <span id="mix-price">0.00</span></div>
</aside>
</div>

<?php function mix_cards(array $mixes, bool $own): void { ?>
<div class="grid">
    <?php foreach ($mixes as $m): ?>
    <article class="card">
        <h3><?= e($m['name']) ?></h3>
        <p><?= e($m['summary']) ?></p>
        <div class="card-footer">
        <strong>GH₵ <?= number_format($m['price'], 2) ?></strong>
        <?php if ($m['valid']): ?>
            <form method="POST" action="<?= url('/juice/add-mix') ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="mix_id" value="<?= (int) $m['id'] ?>">
            <button type="submit" class="btn btn-small">Add to cart</button>
            </form>
        <?php else: ?>
            <small class="muted-text">A fruit is unavailable</small>
        <?php endif; ?>
        </div>
        <div class="mix-links">
        <a href="<?= url('/juice?mix=' . (int) $m['id']) ?>">Tweak in studio</a>
        <?php if ($own): ?>
            <form method="POST" action="<?= url('/juice/delete') ?>" class="inline-form">
            <?= csrf_field() ?>
            <input type="hidden" name="mix_id" value="<?= (int) $m['id'] ?>">
            <button type="submit" class="link-btn">Delete</button>
            </form>
        <?php endif; ?>
        </div>
    </article>
    <?php endforeach; ?>
</div>
<?php } ?>

<?php if ($favourites): ?>
<h2>Your favourites</h2>
<?php mix_cards($favourites, true); ?>
<?php endif; ?>

<?php if ($featured): ?>
<h2>Community Blends of the Week</h2>
<?php mix_cards($featured, false); ?>
<?php endif; ?>

<script src="<?= url('/js/juice.js') ?>" defer></script>
