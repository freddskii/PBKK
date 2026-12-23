<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="row justify-content-center"><div class="col-md-5"><div class="card shadow-sm"><div class="card-body">
    <h1 class="h4">Login</h1>
    <?= form_open('login') ?>
        <div class="mb-3"><label class="form-label" for="email">Email</label><input class="form-control" id="email" type="email" name="email" value="<?= esc(old('email') ?? '', 'attr') ?>" required></div>
        <div class="mb-3"><label class="form-label" for="password">Password</label><input class="form-control" id="password" type="password" name="password" required></div>
        <button class="btn btn-primary w-100">Masuk</button>
    <?= form_close() ?>
    <p class="mt-3 mb-0 small">Belum punya akun? <a href="<?= base_url('register') ?>">Daftar</a></p>
</div></div></div></div>
<?= $this->endSection() ?>
