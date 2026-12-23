<?php $segment = service('uri')->getTotalSegments() > 1 ? service('uri')->getSegment(2) : '' ?>
<nav class="sb-sidenav accordion sb-sidenav-dark" aria-label="Menu admin">
    <div class="sb-sidenav-menu"><div class="nav">
        <?php foreach (['' => ['Overview', 'admin'], 'products' => ['Products', 'admin/products'], 'setting' => ['Settings', 'admin/setting']] as $key => [$label, $path]): ?>
            <a class="nav-link <?= $segment === $key ? 'active' : '' ?>" href="<?= site_url($path) ?>"><?= $label ?></a>
        <?php endforeach ?>
        <a class="nav-link" href="<?= site_url('/') ?>">Lihat Toko</a>
    </div></div>
</nav>
