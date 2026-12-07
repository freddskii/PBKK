<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="hero p-5 mb-4 text-center">
    <h1 class="fw-semibold">Find your next event</h1>
    <p class="mb-4">Seminars, concerts, festivals and more. Book online, get your e-ticket instantly.</p>
    <form class="row g-2 justify-content-center" action="<?= site_url('events') ?>">
        <div class="col-md-6"><input class="form-control form-control-lg" name="q" placeholder="Search event or venue..."></div>
        <div class="col-auto"><button class="btn btn-accent btn-lg">Search</button></div>
    </form>
</div>
<div class="mb-4">
    <?php foreach ($categories as $c): ?><a class="btn btn-outline-primary btn-sm me-1 mb-1" href="<?= site_url('events?category=' . $c['id']) ?>"><?= esc($c['category_name']) ?></a><?php endforeach ?>
</div>
<h4 class="mb-3">Upcoming events</h4>
<div class="row g-3 mb-4"><?php foreach ($upcoming as $e) echo view('events/_card', ['e' => $e]); ?>
    <?php if (! $upcoming): ?><p class="text-muted">No upcoming events yet.</p><?php endif ?></div>
<h4 class="mb-3">Newest</h4>
<div class="row g-3"><?php foreach ($newest as $e) echo view('events/_card', ['e' => $e]); ?></div>
<?= $this->endSection() ?>
