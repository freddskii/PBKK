<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="row g-4">
    <div class="col-md-6"><img class="img-fluid rounded product-img w-100" src="<?= product_image($product['image']) ?>" alt="<?= esc($product['name'], 'attr') ?>"></div>
    <div class="col-md-6">
        <small class="text-muted"><?= esc($product['category_name']) ?></small>
        <h1 class="h3"><?= esc($product['name']) ?></h1>
        <p class="h4 text-success"><?= rupiah($product['price']) ?></p>
        <p><?= nl2br(esc($product['description'])) ?></p>
        <p>Stok: <strong><?= (int) $product['stock'] ?></strong></p>
        <?php if (! session('user_id')): ?>
            <a class="btn btn-primary" href="<?= base_url('login') ?>">Login untuk membeli</a>
        <?php elseif (session('role') === 'customer' && $product['stock'] > 0): ?>
            <?= form_open('cart/add', ['class' => 'd-flex gap-2 align-items-end']) ?>
                <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                <div><label class="form-label" for="qty">Jumlah</label><input class="form-control" id="qty" type="number" name="quantity" value="1" min="1" max="<?= (int) $product['stock'] ?>" required></div>
                <button class="btn btn-primary">Tambah ke Keranjang</button>
            <?= form_close() ?>
        <?php endif ?>
    </div>
</div>
<?= $this->endSection() ?>
