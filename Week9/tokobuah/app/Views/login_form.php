<!DOCTYPE html>
<html lang="id">
<head><?= $this->include('admin/_partials/head') ?></head>
<body class="bg-success">
<main class="container py-5"><div class="row justify-content-center"><div class="col-md-5"><div class="card shadow"><div class="card-body p-4">
    <h1 class="h4">Login Admin</h1>
    <?= $this->include('alerts') ?>
    <?= form_open('auth/login') ?>
        <label class="form-label" for="username">Email atau Username</label><input class="form-control mb-3" id="username" name="username" value="<?= esc(old('username') ?? '', 'attr') ?>" required>
        <label class="form-label" for="password">Password</label><input class="form-control mb-3" id="password" type="password" name="password" required>
        <button class="btn btn-success w-100">Login</button>
    <?= form_close() ?>
    <a class="d-block mt-3 small" href="<?= site_url('/') ?>">Kembali ke toko</a>
</div></div></div></div></main>
</body>
</html>
