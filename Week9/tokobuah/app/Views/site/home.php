<?= $this->extend('site/layout') ?>
<?= $this->section('content') ?>
<div class="p-4 mb-4 bg-white border rounded">
    <h1 class="h3">Selamat datang di <?= SITE_NAME ?></h1>
    <dl class="row mb-0"><?php foreach ($biodata as $label => $value): ?><dt class="col-sm-3"><?= esc($label) ?></dt><dd class="col-sm-9 mb-0"><?= esc($value) ?></dd><?php endforeach ?></dl>
</div>
<div class="row g-3">
    <?php foreach ($products as $product): ?>
        <div class="col-6 col-md-3"><div class="card h-100">
            <img class="card-img-top" src="<?= base_url('upload/product/' . $product['image']) ?>" alt="<?= esc($product['name'], 'attr') ?>" style="aspect-ratio:1;object-fit:cover">
            <div class="card-body"><h2 class="h6"><?= esc($product['name']) ?></h2><strong class="text-success">Rp <?= number_format((int) $product['price'], 0, ',', '.') ?></strong><p class="small mb-0"><?= esc($product['description']) ?></p></div>
        </div></div>
    <?php endforeach ?>
</div>
<?= $this->endSection() ?>
