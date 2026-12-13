<?php
/*
 * AI Contribution: 30%
 * Independent Contribution: 70%
 *
 * AI-assisted sections:
 * - Suggestions for organising the homepage content.
 * - Assistance with structuring product and promotional sections.
 * - Suggestions for presenting available products.
 *
 * Independently developed:
 * - Defining the purpose and content of the homepage.
 * - Determining the information customers should see first.
 * - Deciding how customers should navigate to the different services.
 * - Reviewing and integrating the homepage into the application.
 */
?>


<?php $u = current_user(); ?>
<section class="landing">
    <p class="eyebrow">
        <?= $u ? 'Welcome back, ' . e(explode(' ', $u['name'])[0]) : 'Ghanaian street food, made quick' ?>
    </p>
    <h1>Street food favourites, made quick.</h1>
    <p class="landing-lead">Kelewele, kebabs, corn dogs and fresh juice, hot and ready when you are.</p>
    <div class="hero-actions">
        <?php if ($u): ?>
            <a href="<?= url('/menu') ?>" class="btn btn-lg">Order now</a>
            <a href="<?= url('/juice') ?>" class="btn btn-lg btn-outline">Build your juice</a>
        <?php else: ?>
            <a href="<?= url('/menu') ?>" class="btn btn-lg btn-outline">See the full menu</a>
        <?php endif; ?>
    </div>
</section>

<?php if (!empty($wheel)): ?>
<section class="wheel no-anim" data-wheel data-autoplay="4500" aria-label="Pick a dish">
    <div class="wheel-disc" aria-hidden="true"></div>
    <div class="wheel-stage">
    <?php foreach ($wheel as $w): $wImg = product_image_url($w['image'] ?? null); ?>
        <button type="button" class="wheel-item"
                data-name="<?= e($w['name']) ?>"
                data-price="GH₵ <?= number_format((float) $w['price'], 2) ?>"
                data-url="<?= e(url('/product?id=' . (int) $w['id'])) ?>"
                aria-label="<?= e($w['name']) ?>">
            <?php if ($wImg): ?>
                <img src="<?= e($wImg) ?>" alt="" loading="lazy">
            <?php else: ?>
                <span class="plate-empty"><?= e(mb_substr($w['name'], 0, 1)) ?></span>
            <?php endif; ?>
        </button>
    <?php endforeach; ?>
    </div>

    <?php if (!$u): ?>
    <div class="wheel-auth">
        <a href="<?= url('/register') ?>" class="btn">Sign up</a>
        <a href="<?= url('/login') ?>" class="btn btn-outline">Log in</a>
    </div>
    <?php endif; ?>

    <a class="wheel-pill" data-pill href="<?= e(url('/product?id=' . (int) $wheel[0]['id'])) ?>">
        <strong data-wname><?= e($wheel[0]['name']) ?></strong>
        <small data-wprice>GH₵ <?= number_format((float) $wheel[0]['price'], 2) ?></small>
    </a>

    <div class="wheel-nav">
        <button type="button" data-prev aria-label="Previous dish">
            <svg viewBox="0 0 24 24"><path d="M6 15l6-6 6 6"/></svg>
        </button>
        <button type="button" data-next aria-label="Next dish">
            <svg viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"/></svg>
        </button>
    </div>
</section>
<script src="<?= url('/js/wheel.js') ?>" defer></script>
<?php endif; ?>

<section class="perks" aria-label="Why Quick Bites">
    <article>
        <h3>Build your own juice</h3>
        <p>Mix up to three fruits, pick your sweetness and ice, and name your blend.</p>
    </article>
    <article>
        <h3>Pay your way</h3>
        <p>Pay securely online with MTN MoMo, Telecel Cash, AirtelTigo Money or card.</p>
    </article>
    <article>
        <h3>Events and catering</h3>
        <p>Weddings, funerals, school and corporate events. Build a package and get an instant estimate.</p>
    </article>
</section>

<?php if (!$u): ?>
<section class="join-band">
    <div>
        <h2>Hungry? Your table is ready.</h2>
        <p>Create a free account to order, track your food and book events.</p>
    </div>
    <div class="hero-actions">
        <a href="<?= url('/register') ?>" class="btn btn-lg">Sign up free</a>
        <a href="<?= url('/login') ?>" class="btn btn-lg btn-outline">Log in</a>
    </div>
</section>
<?php endif; ?>
