<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h1 class="h3"><?= $product ? 'Edit' : 'Tambah' ?> Produk</h1>
<?= form_open_multipart('admin/products' . ($product ? '/' . $product['id'] : ''), ['class' => 'col-lg-7']) ?>
    <div class="mb-3"><label class="form-label" for="name">Nama</label><input class="form-control" id="name" name="name" maxlength="150" value="<?= esc(old('name') ?? $product['name'] ?? '', 'attr') ?>" required></div>
    <div class="mb-3"><label class="form-label" for="category_id">Kategori</label><select class="form-select" id="category_id" name="category_id" required>
        <?php foreach ($categories as $c): ?><option value="<?= $c['id'] ?>" <?= (old('category_id') ?? $product['category_id'] ?? '') == $c['id'] ? 'selected' : '' ?>><?= esc($c['name']) ?></option><?php endforeach ?></select></div>
    <div class="row g-2 mb-3">
        <div class="col-md-4"><label class="form-label" for="price">Harga (Rp)</label><input class="form-control" id="price" type="number" step="0.01" min="0" name="price" value="<?= esc(old('price') ?? $product['price'] ?? '', 'attr') ?>" required></div>
        <div class="col-md-4"><label class="form-label" for="stock">Stok</label><input class="form-control" id="stock" type="number" min="0" name="stock" value="<?= esc(old('stock') ?? $product['stock'] ?? '0', 'attr') ?>" required></div>
        <div class="col-md-4"><label class="form-label" for="status">Status</label><select class="form-select" id="status" name="status">
            <?php foreach (['active', 'inactive'] as $s): ?><option value="<?= $s ?>" <?= (old('status') ?? $product['status'] ?? 'active') === $s ? 'selected' : '' ?>><?= status_label($s) ?></option><?php endforeach ?></select></div>
    </div>
    <div class="mb-3"><label class="form-label" for="description">Deskripsi</label><textarea class="form-control" id="description" name="description" rows="4"><?= esc(old('description') ?? $product['description'] ?? '') ?></textarea></div>
    <div class="mb-3"><label class="form-label" for="image">Gambar (JPG/PNG/WEBP, maks. 2 MB)</label><input class="form-control" id="image" type="file" name="image" accept=".jpg,.jpeg,.png,.webp">
        <?php if ($product && $product['image']): ?><img class="thumb rounded mt-2" src="<?= product_image($product['image']) ?>" alt="Gambar saat ini"><?php endif ?></div>
    <button class="btn btn-primary">Simpan</button> <a class="btn btn-link" href="<?= base_url('admin/products') ?>">Batal</a>
<?= form_close() ?>
<?= $this->endSection() ?>
