<nav class="sb-topnav navbar navbar-expand navbar-dark bg-success">
    <a class="navbar-brand ps-3" href="<?= site_url('admin') ?>"><?= SITE_NAME ?></a>
    <button class="btn btn-link btn-sm text-white me-auto" id="sidebarToggle" type="button" aria-label="Buka/tutup menu">&#9776;</button>
    <?php $me = model(\App\Models\AuthModel::class)->currentUser() ?>
    <img class="rounded-circle me-2" width="32" height="32" style="object-fit:cover" src="<?= base_url($me['avatar'] ? 'upload/avatar/' . $me['avatar'] : 'assets/avatar.png') ?>" alt="Avatar">
    <span class="navbar-text text-white me-3 d-none d-sm-inline"><?= esc($me['name']) ?></span>
    <button class="btn btn-sm btn-outline-light me-3" data-bs-toggle="modal" data-bs-target="#logoutModal">Logout</button>
</nav>
