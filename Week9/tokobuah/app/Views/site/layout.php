<!DOCTYPE html>
<html lang="id">
<head><?= $this->include('admin/_partials/head') ?></head>
<body class="bg-light">
<nav class="navbar navbar-expand navbar-dark bg-success"><div class="container">
    <a class="navbar-brand" href="<?= site_url('/') ?>"><?= SITE_NAME ?></a>
    <div class="navbar-nav me-auto"><a class="nav-link" href="<?= site_url('about') ?>">About</a><a class="nav-link" href="<?= site_url('contact') ?>">Contact</a></div>
    <a class="btn btn-sm btn-outline-light" href="<?= site_url('auth/login') ?>">Admin</a>
</div></nav>
<main class="container py-4"><?= $this->renderSection('content') ?></main>
</body>
</html>
