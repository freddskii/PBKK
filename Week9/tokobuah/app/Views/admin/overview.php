<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<h1 class="h3">Overview</h1>
<div class="card bg-success text-white col-sm-6 col-lg-3"><div class="card-body"><div>Total Produk</div><div class="display-6"><?= $totalProducts ?></div></div>
    <div class="card-footer"><a class="text-white" href="<?= site_url('admin/products') ?>">Kelola produk</a></div></div>
<?= $this->endSection() ?>
