<div class="col-6 col-md-4">
    <div class="card h-100 shadow-sm">
        <img class="card-img-top product-img" src="<?= product_image($product['image']) ?>" alt="<?= esc($product['name'], 'attr') ?>">
        <div class="card-body">
            <small class="text-muted"><?= esc($product['category_name']) ?></small>
            <h3 class="h6"><?= esc($product['name']) ?></h3>
            <div class="fw-bold text-success"><?= rupiah($product['price']) ?></div>
        </div>
    </div>
</div>
