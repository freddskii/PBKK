<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h1 class="h3">Pengguna</h1>
<form class="d-flex gap-2 mb-3 col-md-6"><input class="form-control" name="q" value="<?= esc($q, 'attr') ?>" placeholder="Nama atau email" aria-label="Cari pengguna"><button class="btn btn-primary">Cari</button></form>
<div class="table-responsive"><table class="table bg-white align-middle">
    <thead><tr><th>Nama</th><th>Email</th><th>Role</th><th>Status</th><th></th></tr></thead>
    <tbody><?php foreach ($users as $u): ?>
        <tr><td><?= esc($u['name']) ?></td><td><?= esc($u['email']) ?></td><td><?= esc($u['role']) ?></td><td><?= status_badge($u['is_active'] ? 'active' : 'inactive') ?></td>
            <td><?php if ((int) $u['id'] !== (int) session('user_id')): ?><?= form_open("admin/users/{$u['id']}/toggle") ?><button class="btn btn-sm btn-outline-secondary"><?= $u['is_active'] ? 'Nonaktifkan' : 'Aktifkan' ?></button><?= form_close() ?><?php endif ?></td></tr>
    <?php endforeach ?></tbody>
</table></div>
<?= $pager->links() ?>
<?= $this->endSection() ?>
