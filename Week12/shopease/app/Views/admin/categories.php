<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between mb-3"><h1 class="h3">Kategori</h1><a class="btn btn-primary align-self-center" href="<?= base_url('admin/categories/new') ?>">Tambah</a></div>
<div class="table-responsive"><table class="table bg-white align-middle">
    <thead><tr><th>Nama</th><th>Deskripsi</th><th>Produk</th><th>Status</th><th></th></tr></thead>
    <tbody><?php foreach ($categories as $c): ?>
        <tr><td><?= esc($c['name']) ?></td><td><?= esc($c['description']) ?></td><td><?= (int) $c['product_count'] ?></td><td><?= status_badge($c['is_active'] ? 'active' : 'inactive') ?></td>
            <td class="d-flex gap-1"><a class="btn btn-sm btn-outline-primary" href="<?= base_url("admin/categories/{$c['id']}/edit") ?>">Edit</a>
                <?= form_open("admin/categories/{$c['id']}/delete", ['onsubmit' => "return confirm('Hapus kategori?')"]) ?><button class="btn btn-sm btn-outline-danger">Hapus</button><?= form_close() ?></td></tr>
    <?php endforeach ?></tbody>
</table></div>
<?= $pager->links() ?>
<?= $this->endSection() ?>
