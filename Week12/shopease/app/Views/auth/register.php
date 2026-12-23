<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="row justify-content-center"><div class="col-md-5"><div class="card shadow-sm"><div class="card-body">
    <h1 class="h4">Daftar Akun</h1>
    <?= form_open('register') ?>
        <?php foreach (['name' => ['Nama', 'text'], 'email' => ['Email', 'email'], 'password' => ['Password (min. 8, huruf dan angka)', 'password'], 'password_confirm' => ['Ulangi password', 'password']] as $field => [$label, $type]): ?>
            <div class="mb-3"><label class="form-label" for="<?= $field ?>"><?= $label ?></label>
                <input class="form-control" id="<?= $field ?>" type="<?= $type ?>" name="<?= $field ?>" value="<?= $type === 'password' ? '' : esc(old($field) ?? '', 'attr') ?>" required></div>
        <?php endforeach ?>
        <button class="btn btn-success w-100">Daftar</button>
    <?= form_close() ?>
</div></div></div></div>
<?= $this->endSection() ?>
