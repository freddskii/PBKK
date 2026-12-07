<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between mb-3"><h3>Events</h3><a class="btn btn-primary" href="<?= site_url('admin/events/new') ?>"><i class="bi bi-plus-lg"></i> New event</a></div>
<div class="card"><div class="card-body"><table class="table dt align-middle">
    <thead><tr><th>Name</th><th>Category</th><th>Date</th><th>Venue</th><th>Organizer</th><th>Status</th><th></th></tr></thead>
    <tbody><?php foreach ($events as $e): ?><tr>
        <td><?= esc($e['event_name']) ?></td><td><?= esc($e['category_name']) ?></td><td><?= esc($e['event_date']) ?></td><td><?= esc($e['venue']) ?></td><td><?= esc($e['organizer']) ?></td><td><?= status_badge($e['status']) ?></td>
        <td class="text-nowrap">
            <a class="btn btn-sm btn-outline-primary" href="<?= site_url("admin/events/{$e['id']}/tickets") ?>">Tickets &amp; officers</a>
            <a class="btn btn-sm btn-outline-secondary" href="<?= site_url("admin/events/{$e['id']}/edit") ?>">Edit</a>
            <?php if ($e['status'] !== 'archived'): ?><form class="d-inline" method="post" action="<?= site_url("admin/events/{$e['id']}/archive") ?>" onsubmit="return confirm('Archive this event? Booking history is kept.')"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger">Archive</button></form><?php endif ?>
        </td></tr><?php endforeach ?></tbody>
</table></div></div>
<?= $this->endSection() ?>
