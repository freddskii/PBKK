<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="p-4 p-md-5 mb-4 bg-success text-white rounded-3">
    <h1 class="fw-bold">Belanja mudah di ShopEase</h1>
    <p class="mb-3">Temukan produk, masukkan ke keranjang, dan pantau pesanan Anda.</p>
    <a class="btn btn-light" href="<?= base_url('products') ?>">Lihat Katalog</a>
</div>
<h2 class="h5">Kategori</h2>
<div class="d-flex flex-wrap gap-2 mb-4">
    <?php foreach ($categories as $c): ?><a class="btn btn-outline-secondary btn-sm" href="<?= base_url('products?category=' . $c['slug']) ?>"><?= esc($c['name']) ?></a><?php endforeach ?>
</div>
<h2 class="h5">Produk Unggulan</h2>
<div class="row g-3">
    <?php foreach ($featured as $product): ?><?= view('frontend/_card', ['product' => $product]) ?><?php endforeach ?>
</div>
<?= $this->endSection() ?>
