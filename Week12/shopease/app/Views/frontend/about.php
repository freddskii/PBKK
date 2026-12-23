<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="p-4 p-md-5 mb-4 bg-success text-white rounded-3">
    <h1 class="fw-bold">Tentang ShopEase</h1>
    <p class="mb-0">ShopEase adalah toko online contoh yang membantu pengunjung menemukan barang untuk kebutuhan sehari-hari.</p>
</div>
<div class="row g-3">
    <?php foreach (['Mudah' => 'Navigasi sederhana agar barang cepat ditemukan.', 'Jelas' => 'Harga ditampilkan dalam Rupiah tanpa biaya tersembunyi.', 'Terpercaya' => 'Informasi produk dan stok disajikan apa adanya.'] as $value => $text): ?>
        <div class="col-md-4"><div class="card h-100 shadow-sm"><div class="card-body">
            <h2 class="h5"><?= esc($value) ?></h2><p class="mb-0"><?= esc($text) ?></p>
        </div></div></div>
    <?php endforeach ?>
</div>
<?= $this->endSection() ?>
