
<?php
/*
 * AI Contribution: 30%
 * Independent Contribution: 70%
 *
 * AI-assisted sections:
 * - Suggestions for organising the administrative order list.
 * - Assistance with presenting order filters and status information.
 * - Suggestions for displaying order summaries.
 *
 * Independently developed:
 * - Determining how administrators monitor customer orders.
 * - Defining the order information and filtering options displayed.
 * - Establishing navigation to individual order records.
 * - Integrating the page with administrative order management.
 */
?>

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
