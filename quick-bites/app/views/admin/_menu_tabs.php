
<?php
/*
 * AI Contribution: 30%
 * Independent Contribution: 70%
 *
 * AI-assisted sections:
 * - Assistance with organising the menu management navigation tabs.
 * - Suggestions for presenting active tab states.
 *
 * Independently developed:
 * - Determining the menu management sections.
 * - Defining navigation between products, combos and juice management.
 * - Integrating the tabs with the administrative pages.
 */
?>

<?php $menuTab = $menuTab ?? 'items'; ?>
<div class="filters">
    <a href="<?= url('/admin/products') ?>" class="pill<?= $menuTab === 'items' ? ' active' : '' ?>">Menu items</a>
    <a href="<?= url('/admin/combos') ?>" class="pill<?= $menuTab === 'combos' ? ' active' : '' ?>">Combos</a>
    <a href="<?= url('/admin/juice') ?>" class="pill<?= $menuTab === 'juice' ? ' active' : '' ?>">Juice Studio</a>
</div>
