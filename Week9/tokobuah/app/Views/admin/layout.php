<!DOCTYPE html>
<html lang="id">
<head><?= $this->include('admin/_partials/head') ?></head>
<body class="sb-nav-fixed" id="top">
<?= $this->include('admin/_partials/navbar') ?>
<div id="layoutSidenav">
    <div id="layoutSidenav_nav"><?= $this->include('admin/_partials/sidebar') ?></div>
    <div id="layoutSidenav_content">
        <main class="container-fluid px-4 pb-4">
            <?= $this->include('admin/_partials/breadcrumb') ?>
            <?= $this->include('alerts') ?>
            <?= $this->renderSection('content') ?>
        </main>
        <?= $this->include('admin/_partials/footer') ?>
    </div>
</div>
<?= $this->include('admin/_partials/scrolltop') ?>
<?= $this->include('admin/_partials/modal') ?>
<?= $this->include('admin/_partials/js') ?>
</body>
</html>
