<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<?= form_open_multipart('admin/products/edit/' . $product['product_id'], ['class' => 'col-lg-7']) ?>
    <?= view('admin/product/_fields', ['product' => $product]) ?>
<?= form_close() ?>
<?= $this->endSection() ?>
