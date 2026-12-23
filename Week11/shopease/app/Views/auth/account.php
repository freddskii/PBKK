<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="row justify-content-center"><div class="col-md-6"><div class="card shadow-sm"><div class="card-body">
    <h1 class="h4">Akun Saya</h1>
    <dl class="row mb-0">
        <?php foreach (['Nama' => $user['name'], 'Email' => $user['email'], 'Role' => $user['role']] as $label => $value): ?>
            <dt class="col-sm-3"><?= $label ?></dt><dd class="col-sm-9"><?= esc($value) ?></dd>
        <?php endforeach ?>
    </dl>
</div></div></div></div>
<?= $this->endSection() ?>
