<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h3 class="mb-3">Event categories</h3>
<div class="card"><div class="card-body">
<?php foreach (array_merge($cats, [['id' => '', 'category_name' => '', 'description' => '']]) as $c): ?>
<form class="row g-2 mb-2" method="post" action="<?= site_url('admin/categories/save') ?>"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $c['id'] ?>">
    <div class="col-md-4"><input class="form-control form-control-sm" name="category_name" value="<?= esc($c['category_name']) ?>" placeholder="<?= $c['id'] ? '' : 'New category...' ?>" required></div>
    <div class="col-md-6"><input class="form-control form-control-sm" name="description" value="<?= esc($c['description']) ?>" placeholder="Description"></div>
    <div class="col-md-2"><button class="btn btn-sm btn-primary w-100"><?= $c['id'] ? 'Save' : 'Add' ?></button></div>
</form>
<?php endforeach ?>
</div></div>
<?= $this->endSection() ?>
