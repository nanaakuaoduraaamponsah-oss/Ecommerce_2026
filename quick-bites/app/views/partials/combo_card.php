
<?php
/*
 * AI Contribution: 30%
 * Independent Contribution: 70%
 *
 * AI-assisted sections:
 * - Assistance with structuring the reusable combo card.
 * - Suggestions for presenting combo contents and savings.
 * - Assistance with displaying combo pricing and availability.
 *
 * Independently developed:
 * - Determining the information customers see about each combo.
 * - Defining how combo contents and prices are presented.
 * - Establishing the add-to-cart interaction.
 * - Integrating the component into the menu display.
 */
?>

<article class="card combo">
<span class="badge badge-deal">
    Combo<?php if ($c['savings'] > 0): ?> · Save GH₵ <?= number_format($c['savings'], 2) ?><?php endif; ?>
</span>
<h3><?= e($c['name']) ?></h3>
<p><?= e($c['description']) ?></p>
<ul class="combo-list">
    <?php foreach ($c['contents'] as $line): ?><li><?= e($line) ?></li><?php endforeach; ?>
</ul>
<small class="muted-text"><?= e($c['window']) ?></small>
<div class="card-footer">
    <span>
    <strong>GH₵ <?= number_format((float) $c['price'], 2) ?></strong>
    <?php if ($c['savings'] > 0): ?><s class="was">GH₵ <?= number_format($c['regular_price'], 2) ?></s><?php endif; ?>
    </span>
    <?php if ($c['open']): ?>
    <form method="POST" action="<?= url('/cart/add-combo') ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="combo_id" value="<?= (int) $c['id'] ?>">
        <button type="submit" class="btn btn-small">Add</button>
    </form>
    <?php else: ?>
    <button type="button" class="btn btn-small" disabled>Not available now</button>
    <?php endif; ?>
</div>
</article>
