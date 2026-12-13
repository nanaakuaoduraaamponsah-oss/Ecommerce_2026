
<?php
/*
 * AI Contribution: 30%
 * Independent Contribution: 70%
 *
 * AI-assisted sections:
 * - Suggestions for structuring the shared website footer.
 * - Assistance with organising the mobile navigation bar.
 * - Suggestions for implementing active navigation indicators.
 *
 * Independently developed:
 * - Determining the footer content and navigation links.
 * - Defining the navigation options for different user roles.
 * - Establishing how the footer and mobile navigation appear
 *   across the application.
 */
?>

</main>
<footer class="site-footer">
<p>&copy; <?= date('Y') ?> Quick Bites. Hot, fresh, fast.</p>
</footer>

<?php
$tabBase = rtrim((string) config('base_url'), '/');
$tabPath = rtrim((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/');
$tabOn   = fn(string ...$paths): string => in_array($tabPath, array_map(fn($p) => $tabBase . $p, $paths), true) ? ' class="active"' : '';
$meUrl   = current_user() ? '/orders' : '/login';
?>
<?php if (current_user() && current_user()['role'] === 'admin'): ?>
<nav class="tabbar" aria-label="Admin navigation">
    <a href="<?= url('/admin') ?>"<?= $tabOn('/admin') ?>>
        <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>Dashboard
    </a>
    <a href="<?= url('/admin/orders') ?>"<?= $tabOn('/admin/orders', '/admin/order') ?>>
        <svg viewBox="0 0 24 24"><path d="M6 3h12v18l-3-2-3 2-3-2-3 2z"/><path d="M9 8h6M9 12h6"/></svg>Orders
    </a>
    <a href="<?= url('/admin/bookings') ?>"<?= $tabOn('/admin/bookings', '/admin/booking') ?>>
        <svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg>Bookings
    </a>
    <a href="<?= url('/admin/products') ?>"<?= $tabOn('/admin/products', '/admin/products/new', '/admin/products/edit', '/admin/combos', '/admin/combos/new', '/admin/combos/edit', '/admin/juice', '/admin/juice/fruit/new', '/admin/juice/fruit/edit', '/admin/juice/mix/new', '/admin/juice/mix/edit') ?>>
        <svg viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h10"/></svg>Menu
    </a>
</nav>
<?php else: ?>
<nav class="tabbar" aria-label="Quick navigation">
    <a href="<?= url('/') ?>"<?= $tabOn('') ?>>
        <svg viewBox="0 0 24 24"><path d="M3 11l9-8 9 8"/><path d="M5 10v10h14V10"/></svg>Home
    </a>
    <a href="<?= url('/menu') ?>"<?= $tabOn('/menu', '/product') ?>>
        <svg viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h10"/></svg>Menu
    </a>
    <a href="<?= url('/juice') ?>"<?= $tabOn('/juice') ?>>
        <svg viewBox="0 0 24 24"><path d="M6 6h12l-1.5 14h-9z"/><path d="M7 11h10"/><path d="M13 6l2-4"/></svg>Juice
    </a>
    <a href="<?= url('/cart') ?>"<?= $tabOn('/cart', '/checkout') ?>>
        <svg viewBox="0 0 24 24"><circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M2 3h3l2.5 12h11l2-8H6"/></svg>Cart
        <?php if (($cartCount ?? 0) > 0): ?><span class="cart-badge"><?= (int) $cartCount ?></span><?php endif; ?>
    </a>
    <a href="<?= url($meUrl) ?>"<?= $tabOn('/orders', '/login', '/register', '/bookings') ?>>
        <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg><?= current_user() ? 'Me' : 'Log in' ?>
    </a>
</nav>
<?php endif; ?>
</body>
</html>
