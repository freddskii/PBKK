<div class="mb-3"><label class="form-label" for="name">Name</label><input class="form-control" id="name" name="name" maxlength="255" value="<?= esc(old('name') ?? $product['name'] ?? '', 'attr') ?>" required></div>
<div class="mb-3"><label class="form-label" for="price">Price</label><input class="form-control" id="price" type="number" min="0" name="price" value="<?= esc(old('price') ?? $product['price'] ?? '', 'attr') ?>" required></div>
<div class="mb-3"><label class="form-label" for="image">Photo (GIF/JPG/PNG, maks. 1 MB)</label><input class="form-control" id="image" type="file" name="image" accept=".gif,.jpg,.jpeg,.png">
    <?php if (isset($product)): ?><img class="mt-2" src="<?= base_url('upload/product/' . $product['image']) ?>" width="96" alt="Foto saat ini"><?php endif ?></div>
<div class="mb-3"><label class="form-label" for="description">Description</label><textarea class="form-control" id="description" name="description" rows="4" required><?= esc(old('description') ?? $product['description'] ?? '') ?></textarea></div>
<button class="btn btn-success">Save</button> <a class="btn btn-link" href="<?= site_url('admin/products') ?>">Kembali</a>
