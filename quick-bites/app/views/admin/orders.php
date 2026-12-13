<?php $section = 'orders'; include BASE_PATH . '/app/views/admin/_nav.php'; ?>

<h1>Orders</h1>

<div class="filters">
<?php foreach ($filters as $key => $label): ?>
    <a href="<?= url('/admin/orders?filter=' . $key) ?>"
    class="pill<?= $filter === $key ? ' active' : '' ?>"><?= e($label) ?></a>
<?php endforeach; ?>
</div>

<?php if ($refresh): ?><p class="muted-text">This list refreshes every minute.</p><?php endif; ?>
<?php include BASE_PATH . '/app/views/admin/_orders_table.php'; ?>