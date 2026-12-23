<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between mb-3"><h1 class="h3">Produk</h1><a class="btn btn-primary align-self-center" href="<?= base_url('admin/products/new') ?>">Tambah</a></div>
<form class="row g-2 mb-3">
    <div class="col-md-4"><input class="form-control" name="q" value="<?= esc($q, 'attr') ?>" placeholder="Nama produk" aria-label="Nama produk"></div>
    <div class="col-md-3"><select class="form-select" name="category" aria-label="Kategori"><option value="">Semua kategori</option>
        <?php foreach ($categories as $c): ?><option value="<?= $c['id'] ?>" <?= $category === (int) $c['id'] ? 'selected' : '' ?>><?= esc($c['name']) ?></option><?php endforeach ?></select></div>
    <div class="col-md-3"><select class="form-select" name="status" aria-label="Status"><option value="">Semua status</option>
        <option value="active" <?= $status === 'active' ? 'selected' : '' ?>>Aktif</option><option value="inactive" <?= $status === 'inactive' ? 'selected' : '' ?>>Nonaktif</option></select></div>
    <div class="col-md-2 d-grid"><button class="btn btn-primary">Filter</button></div>
</form>
<div class="table-responsive"><table class="table bg-white align-middle">
    <thead><tr><th></th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Status</th><th></th></tr></thead>
    <tbody><?php foreach ($products as $p): ?>
        <tr><td><img class="thumb rounded" src="<?= product_image($p['image']) ?>" alt=""></td><td><?= esc($p['name']) ?></td><td><?= esc($p['category_name']) ?></td>
            <td class="text-nowrap"><?= rupiah($p['price']) ?></td><td><?= (int) $p['stock'] ?></td><td><?= status_badge($p['status']) ?></td>
            <td><div class="d-flex gap-1"><a class="btn btn-sm btn-outline-primary" href="<?= base_url("admin/products/{$p['id']}/edit") ?>">Edit</a>
                <?= form_open("admin/products/{$p['id']}/delete", ['onsubmit' => "return confirm('Hapus produk?')"]) ?><button class="btn btn-sm btn-outline-danger">Hapus</button><?= form_close() ?></div></td></tr>
    <?php endforeach ?></tbody>
</table></div>
<?= $pager->links() ?>
<?= $this->endSection() ?>
