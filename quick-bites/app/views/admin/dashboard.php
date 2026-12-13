<?php $section = 'dashboard'; include BASE_PATH . '/app/views/admin/_nav.php'; ?>

<h1>Dashboard</h1>

<div class="stats">
<div class="stat"><span>Active orders</span><strong><?= (int) $stats['active'] ?></strong></div>
<div class="stat"><span>Orders today</span><strong><?= (int) $stats['today_count'] ?></strong></div>
<div class="stat"><span>Sales today</span><strong>GH₵ <?= number_format($stats['today_sales'], 2) ?></strong></div>
<div class="stat"><span>Menu items</span><strong><?= (int) $stats['products'] ?></strong></div>
</div>

<div class="admin-head">
<h2>Orders to handle</h2>
<a href="<?= url('/admin/orders') ?>" class="link-btn">View all &rarr;</a>
</div>
<?php include BASE_PATH . '/app/views/admin/_orders_table.php'; ?>