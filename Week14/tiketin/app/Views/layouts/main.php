<?php $role = user_role(); $staff = in_array($role, ['admin', 'organizer', 'officer'], true); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TIKETIN</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        :root { --bs-primary: #2563EB; --bs-primary-rgb: 37,99,235; --brand: #123B72; --accent: #F59E0B; }
        body { font-family: Poppins, sans-serif; background: #F1F5F9; }
        .navbar { background: var(--brand); }
        .btn-primary { --bs-btn-bg: #2563EB; --bs-btn-border-color: #2563EB; --bs-btn-hover-bg: #1d4fc4; --bs-btn-hover-border-color: #1d4fc4; }
        .btn-accent { background: var(--accent); color: #fff; }
        .hero { background: linear-gradient(135deg, var(--brand), #2563EB); color: #fff; border-radius: 1rem; }
        .card { border: 0; box-shadow: 0 1px 4px rgba(0,0,0,.08); }
        .poster { height: 160px; object-fit: cover; background: linear-gradient(135deg,#123B72,#2563EB); }
        .stat { border-left: 4px solid var(--accent); }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark mb-4">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="<?= base_url() ?>"><i class="bi bi-ticket-perforated text-warning"></i> TIKETIN</a>
        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="<?= site_url('events') ?>">Events</a></li>
                <?php if ($role === 'customer'): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('customer/dashboard') ?>">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('customer/bookings') ?>">My Bookings</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('customer/tickets') ?>">My Tickets</a></li>
                <?php elseif ($staff): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('admin/dashboard') ?>">Dashboard</a></li>
                    <?php if ($role !== 'officer'): ?>
                        <li class="nav-item"><a class="nav-link" href="<?= site_url('admin/events') ?>">Events</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= site_url('admin/bookings') ?>">Bookings</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= site_url('admin/payments') ?>">Payments</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= site_url('admin/etickets') ?>">E-Tickets</a></li>
                    <?php endif ?>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('admin/checkin') ?>">Check-in</a></li>
                    <?php if ($role !== 'officer'): ?>
                        <li class="nav-item"><a class="nav-link" href="<?= site_url('admin/reports') ?>">Reports</a></li>
                    <?php endif ?>
                    <?php if ($role === 'admin'): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#">Admin</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="<?= site_url('admin/users') ?>">Users</a></li>
                                <li><a class="dropdown-item" href="<?= site_url('admin/categories') ?>">Event categories</a></li>
                                <li><a class="dropdown-item" href="<?= site_url('admin/logs') ?>">Activity log</a></li>
                            </ul>
                        </li>
                    <?php endif ?>
                <?php endif ?>
            </ul>
            <div class="d-flex align-items-center gap-2">
                <?php if ($role): ?>
                    <a class="text-white text-decoration-none small" href="<?= site_url('profile') ?>"><i class="bi bi-person-circle"></i> <?= esc(session('name')) ?> (<?= esc($role) ?>)</a>
                    <form method="post" action="<?= site_url('logout') ?>"><?= csrf_field() ?><button class="btn btn-sm btn-outline-light">Logout</button></form>
                <?php else: ?>
                    <a class="btn btn-sm btn-outline-light" href="<?= site_url('login') ?>">Login</a>
                    <a class="btn btn-sm btn-accent" href="<?= site_url('register') ?>">Register</a>
                <?php endif ?>
            </div>
        </div>
    </div>
</nav>

<main class="container pb-5">
    <?php if (session('success')): ?><div class="alert alert-success"><?= esc(session('success')) ?></div><?php endif ?>
    <?php if (session('error')): ?><div class="alert alert-danger"><?= esc(session('error')) ?></div><?php endif ?>
    <?php if (session('errors')): ?><div class="alert alert-danger mb-3"><ul class="mb-0"><?php foreach ((array) session('errors') as $m): ?><li><?= esc($m) ?></li><?php endforeach ?></ul></div><?php endif ?>
    <?php if (session('dev_link')): ?><div class="alert alert-info">Dev mode, reset link: <a href="<?= esc(session('dev_link')) ?>"><?= esc(session('dev_link')) ?></a></div><?php endif ?>

    <?= $this->renderSection('content') ?>
</main>

<footer class="text-center text-muted small pb-4">&copy; <?= date('Y') ?> TIKETIN - Online Ticket Booking</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script>$('table.dt').DataTable({order: []});</script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
