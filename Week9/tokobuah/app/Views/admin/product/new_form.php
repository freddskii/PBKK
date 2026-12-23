<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<?= form_open_multipart('admin/products/add', ['class' => 'col-lg-7']) ?>
    <?= view('admin/product/_fields') ?>
<?= form_close() ?>
<?= $this->endSection() ?>
