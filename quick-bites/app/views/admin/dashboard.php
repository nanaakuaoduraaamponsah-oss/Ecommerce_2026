
<?php
/*
 * AI Contribution: 30%
 * Independent Contribution: 70%
 *
 * AI-assisted sections:
 * - Suggestions for organising the administrative dashboard.
 * - Assistance with presenting order and sales statistics.
 * - Suggestions for structuring the recent orders section.
 *
 * Independently developed:
 * - Determining the key information administrators need to monitor.
 * - Selecting the dashboard statistics to display.
 * - Defining navigation to the administrative management sections.
 * - Integrating the dashboard with the application's administrative data.
 */
?>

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
