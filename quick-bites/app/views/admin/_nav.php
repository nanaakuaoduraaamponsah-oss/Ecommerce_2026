<?php $section = $section ?? ''; ?>
<nav class="admin-nav">
<a href="<?= url('/admin') ?>" class="<?= $section === 'dashboard' ? 'active' : '' ?>">Dashboard</a>
<a href="<?= url('/admin/orders') ?>" class="<?= $section === 'orders' ? 'active' : '' ?>">Orders</a>
<a href="<?= url('/admin/bookings') ?>" class="<?= $section === 'bookings' ? 'active' : '' ?>">Bookings</a>
<a href="<?= url('/admin/products') ?>" class="<?= $section === 'products' ? 'active' : '' ?>">Menu</a>
</nav>

