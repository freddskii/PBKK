<div class="col-6 col-md-4 col-lg-3">
    <div class="card h-100 shadow-sm">
        <img class="card-img-top product-img" src="<?= product_image($product['image']) ?>" alt="<?= esc($product['name'], 'attr') ?>">
        <div class="card-body d-flex flex-column">
            <small class="text-muted"><?= esc($product['category_name']) ?></small>
            <h3 class="h6"><a class="stretched-link text-decoration-none text-dark" href="<?= base_url('products/' . $product['slug']) ?>"><?= esc($product['name']) ?></a></h3>
            <div class="mt-auto fw-bold text-success"><?= rupiah($product['price']) ?></div>
            <?php if ($product['stock'] < 1): ?><span class="badge text-bg-secondary align-self-start">Stok habis</span><?php endif ?>
        </div>
    </div>
</div>
