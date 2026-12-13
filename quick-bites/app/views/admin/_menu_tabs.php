<?php $menuTab = $menuTab ?? 'items'; ?>
<div class="filters">
    <a href="<?= url('/admin/products') ?>" class="pill<?= $menuTab === 'items' ? ' active' : '' ?>">Menu items</a>
    <a href="<?= url('/admin/combos') ?>" class="pill<?= $menuTab === 'combos' ? ' active' : '' ?>">Combos</a>
    <a href="<?= url('/admin/juice') ?>" class="pill<?= $menuTab === 'juice' ? ' active' : '' ?>">Juice Studio</a>
</div>
