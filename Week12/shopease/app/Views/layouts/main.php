<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'ShopEase') ?> · ShopEase</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>.product-img{aspect-ratio:4/3;object-fit:cover}.thumb{width:56px;height:42px;object-fit:cover}</style>
</head>
<body class="bg-light d-flex flex-column min-vh-100">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= base_url('/') ?>">ShopEase</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-label="Menu"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav me-auto">
                <?php if (session('role') === 'admin'): ?>
                    <?php foreach (['admin' => 'Dashboard', 'admin/products' => 'Produk', 'admin/categories' => 'Kategori', 'admin/orders' => 'Pesanan', 'admin/users' => 'Pengguna', 'admin/reports' => 'Laporan'] as $path => $label): ?>
                        <li class="nav-item"><a class="nav-link" href="<?= base_url($path) ?>"><?= $label ?></a></li>
                    <?php endforeach ?>
                <?php elseif (session('role') === 'operator'): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('admin/orders') ?>">Pesanan</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('products') ?>">Katalog</a></li>
                    <?php if (session('role') === 'customer'): ?>
                        <li class="nav-item"><a class="nav-link" href="<?= base_url('cart') ?>">Keranjang</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= base_url('orders') ?>">Pesanan Saya</a></li>
                    <?php endif ?>
                <?php endif ?>
                <li class="nav-item"><a class="nav-link" href="<?= url_to('about') ?>">Tentang</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= url_to('contact') ?>">Kontak</a></li>
            </ul>
            <form class="d-flex me-lg-3 my-2 my-lg-0" role="search" action="<?= base_url('products') ?>">
                <input class="form-control form-control-sm me-2" type="search" name="q" placeholder="Cari produk" aria-label="Cari produk">
                <button class="btn btn-sm btn-outline-light">Cari</button>
            </form>
            <?php if (session('user_id')): ?>
                <a class="navbar-text me-2" href="<?= base_url('akun') ?>"><?= esc(session('name')) ?></a>
                <?= form_open('logout') ?><button class="btn btn-sm btn-warning">Logout</button><?= form_close() ?>
            <?php else: ?>
                <a class="btn btn-sm btn-outline-light me-2" href="<?= base_url('login') ?>">Login</a>
                <a class="btn btn-sm btn-success" href="<?= base_url('register') ?>">Daftar</a>
            <?php endif ?>
        </div>
    </div>
</nav>
<main class="container py-4 flex-grow-1">
    <?php if ($message = session('success')): ?><div class="alert alert-success" role="alert"><?= esc($message) ?></div><?php endif ?>
    <?php if ($message = session('error')): ?><div class="alert alert-danger" role="alert"><?= esc($message) ?></div><?php endif ?>
    <?php if ($errors = session('errors')): ?>
        <div class="alert alert-danger" role="alert"><ul class="mb-0"><?php foreach ($errors as $error): ?><li><?= esc($error) ?></li><?php endforeach ?></ul></div>
    <?php endif ?>
    <?= $this->renderSection('content') ?>
</main>
<footer class="bg-dark text-white-50 text-center py-3 small">ShopEase – Online Store · PBKK Week 12 · Data contoh untuk pembelajaran</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
