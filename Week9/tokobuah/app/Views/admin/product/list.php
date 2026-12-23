<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<a class="btn btn-success mb-3" href="<?= site_url('admin/products/add') ?>">+ Tambah Produk</a>
<div class="table-responsive"><table class="table table-bordered align-middle">
    <thead><tr><th>Name</th><th>Price</th><th>Photo</th><th>Description</th><th>Action</th></tr></thead>
    <tbody>
    <?php foreach ($products as $product): ?>
        <tr>
            <td><?= esc($product['name']) ?></td>
            <td class="text-nowrap">Rp <?= number_format((int) $product['price'], 0, ',', '.') ?></td>
            <td><img src="<?= base_url('upload/product/' . $product['image']) ?>" width="64" alt="<?= esc($product['name'], 'attr') ?>"></td>
            <td><?= esc(mb_strimwidth($product['description'], 0, 120, '...')) ?></td>
            <td class="text-nowrap">
                <a class="btn btn-sm btn-outline-primary" href="<?= site_url('admin/products/edit/' . $product['product_id']) ?>">Edit</a>
                <button class="btn btn-sm btn-outline-danger" onclick="deleteConfirm('<?= site_url('admin/products/delete/' . $product['product_id']) ?>')">Hapus</button>
            </td>
        </tr>
    <?php endforeach ?>
    <?php if ($products === []): ?><tr><td colspan="5" class="text-muted">Belum ada produk.</td></tr><?php endif ?>
    </tbody>
</table></div>
<?= $this->endSection() ?>
