<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h1 class="h3"><?= $category ? 'Edit' : 'Tambah' ?> Kategori</h1>
<?= form_open('admin/categories' . ($category ? '/' . $category['id'] : ''), ['class' => 'col-lg-6']) ?>
    <div class="mb-3"><label class="form-label" for="name">Nama</label><input class="form-control" id="name" name="name" maxlength="100" value="<?= esc(old('name') ?? $category['name'] ?? '', 'attr') ?>" required></div>
    <div class="mb-3"><label class="form-label" for="description">Deskripsi</label><textarea class="form-control" id="description" name="description"><?= esc(old('description') ?? $category['description'] ?? '') ?></textarea></div>
    <div class="form-check mb-3"><input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" <?= ($category['is_active'] ?? 1) ? 'checked' : '' ?>><label class="form-check-label" for="is_active">Aktif</label></div>
    <button class="btn btn-primary">Simpan</button> <a class="btn btn-link" href="<?= base_url('admin/categories') ?>">Batal</a>
<?= form_close() ?>
<?= $this->endSection() ?>
