<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h1 class="h3">Katalog</h1>
<form class="row g-2 mb-3">
    <div class="col-12 col-md-5"><input class="form-control" type="search" name="q" value="<?= esc($q, 'attr') ?>" placeholder="Nama produk" aria-label="Nama produk"></div>
    <div class="col-6 col-md-3"><select class="form-select" name="category" aria-label="Kategori"><option value="">Semua kategori</option>
        <?php foreach ($categories as $c): ?><option value="<?= esc($c['slug'], 'attr') ?>" <?= $category === $c['slug'] ? 'selected' : '' ?>><?= esc($c['name']) ?></option><?php endforeach ?></select></div>
    <div class="col-6 col-md-2"><select class="form-select" name="sort" aria-label="Urutkan">
        <?php foreach (['newest' => 'Terbaru', 'price_asc' => 'Harga termurah', 'price_desc' => 'Harga termahal', 'name' => 'Nama A-Z'] as $key => $label): ?><option value="<?= $key ?>" <?= $sort === $key ? 'selected' : '' ?>><?= $label ?></option><?php endforeach ?></select></div>
    <div class="col-12 col-md-2 d-grid"><button class="btn btn-primary">Terapkan</button></div>
</form>
<?php if ($products === []): ?><p class="text-muted">Produk tidak ditemukan.</p><?php endif ?>
<div class="row g-3 mb-3">
    <?php foreach ($products as $product): ?><?= view('frontend/_card', ['product' => $product]) ?><?php endforeach ?>
</div>
<?= $pager->links() ?>
<?= $this->endSection() ?>
