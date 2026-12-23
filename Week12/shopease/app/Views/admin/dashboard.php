<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h1 class="h3">Dashboard</h1>
<div class="row g-3 mb-4">
    <?php foreach ($stats as $label => $value): ?><div class="col-6 col-lg-3"><div class="card shadow-sm"><div class="card-body"><div class="text-muted small"><?= $label ?></div><div class="h4 mb-0"><?= esc($value) ?></div></div></div></div><?php endforeach ?>
</div>
<div class="row g-3">
    <div class="col-lg-7"><div class="card"><div class="card-body"><h2 class="h5">Pesanan per Status</h2>
        <?php $max = max(array_column($statuses, 'jumlah') ?: [1]) ?>
        <?php if ($statuses === []): ?><p class="text-muted">Belum ada pesanan.</p><?php endif ?>
        <?php foreach ($statuses as $s): ?><div class="small"><?= status_label($s['order_status']) ?> (<?= $s['jumlah'] ?>)</div>
            <div class="progress mb-2" role="presentation"><div class="progress-bar" style="width:<?= 100 * $s['jumlah'] / $max ?>%"></div></div><?php endforeach ?>
    </div></div></div>
    <div class="col-lg-5"><div class="card"><div class="card-body"><h2 class="h5">Stok Menipis (≤ 10)</h2>
        <?php if ($lowStock === []): ?><p class="text-muted">Semua stok aman.</p><?php endif ?>
        <?php foreach ($lowStock as $p): ?><div class="d-flex justify-content-between"><a href="<?= base_url("admin/products/{$p['id']}/edit") ?>"><?= esc($p['name']) ?></a><span><?= (int) $p['stock'] ?></span></div><?php endforeach ?>
    </div></div></div>
</div>
<?= $this->endSection() ?>
