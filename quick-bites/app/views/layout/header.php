
<?php
/*
 * AI Contribution: 30%
 * Independent Contribution: 70%
 *
 * AI-assisted sections:
 * - Assistance with structuring the shared website header.
 * - Suggestions for organising navigation links.
 * - Assistance with displaying user-specific navigation options.
 * - Suggestions for integrating shared stylesheets.
 *
 * Independently developed:
 * - Determining the website's navigation structure.
 * - Defining the customer and administrator navigation options.
 * - Establishing the shared layout requirements.
 * - Integrating the header across the application pages.
 */
?>

<?php $cartCount = Cart::count(); $flash = pull_flash(); $u = current_user(); $isAdmin = $u && $u['role'] === 'admin'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? 'Quick Bites') ?> | Quick Bites</title>
<?php if (!empty($refresh)): ?><meta http-equiv="refresh" content="<?= (int) $refresh ?>"><?php endif; ?>
<link rel="stylesheet" href="<?= url('/css/style.css') ?>">
<link rel="stylesheet" href="<?= url('/css/theme.css') ?>">
</head>
<body>
<header class="site-header">
<a href="<?= url($isAdmin ? '/admin' : '/') ?>" class="logo">Quick<span>Bites</span></a>
<nav>
    <?php if ($isAdmin): ?>
    <a href="<?= url('/admin') ?>">Admin</a>
    <?php else: ?>
    <a href="<?= url('/menu') ?>">Menu</a>
    <a href="<?= url('/juice') ?>">Juice Studio</a>
    <a href="<?= url('/events') ?>">Events</a>
    <a href="<?= url('/cart') ?>">Cart<?php if ($cartCount > 0): ?> <span class="cart-badge"><?= $cartCount ?></span><?php endif; ?></a>
    <?php if ($u): ?>
    <a href="<?= url('/orders') ?>">My orders</a>
    <a href="<?= url('/bookings') ?>">Bookings</a>
    <?php endif; ?>
    <?php endif; ?>
    <?php if ($u): ?>
    <span class="hello">Hi, <?= e(explode(' ', $u['name'])[0]) ?></span>
    <form action="<?= url('/logout') ?>" method="POST" class="inline-form">
        <?= csrf_field() ?>
        <button type="submit" class="btn btn-outline">Log out</button>
    </form>
    <?php else: ?>
    <a href="<?= url('/login') ?>">Log in</a>
    <a href="<?= url('/register') ?>" class="btn">Sign up</a>
    <?php endif; ?>
</nav>
</header>
<main class="container">
<?php if ($flash): ?>
<p class="flash flash-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></p>
<?php endif; ?>
