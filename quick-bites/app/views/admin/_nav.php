
<?php
/*
 * AI Contribution: 30%
 * Independent Contribution: 70%
 *
 * AI-assisted sections:
 * - Assistance with structuring the administrative navigation.
 * - Suggestions for implementing active navigation states.
 *
 * Independently developed:
 * - Determining the administrative navigation sections.
 * - Defining the links available to administrators.
 * - Integrating the navigation with the administrative pages.
 */
?>

<?php $section = $section ?? ''; ?>
<nav class="admin-nav">
<a href="<?= url('/admin') ?>" class="<?= $section === 'dashboard' ? 'active' : '' ?>">Dashboard</a>
<a href="<?= url('/admin/orders') ?>" class="<?= $section === 'orders' ? 'active' : '' ?>">Orders</a>
<a href="<?= url('/admin/bookings') ?>" class="<?= $section === 'bookings' ? 'active' : '' ?>">Bookings</a>
<a href="<?= url('/admin/products') ?>" class="<?= $section === 'products' ? 'active' : '' ?>">Menu</a>
</nav>

