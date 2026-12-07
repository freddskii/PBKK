<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between mb-3"><h3>Bookings</h3>
    <form method="get"><select class="form-select" name="status" onchange="this.form.submit()"><option value="">All statuses</option>
        <?php foreach (['Pending', 'Paid', 'Expired', 'Cancelled', 'Refunded'] as $s): ?><option <?= $status === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach ?></select></form></div>
<div class="card"><div class="card-body"><table class="table dt">
    <thead><tr><th>Code</th><th>Event</th><th>Customer</th><th>Date</th><th>Total</th><th>Status</th></tr></thead>
    <tbody><?php foreach ($bookings as $b): ?><tr><td><?= esc($b['booking_code']) ?></td><td><?= esc($b['event_name']) ?></td><td><?= esc($b['booker_name']) ?><br><small><?= esc($b['booker_email']) ?></small></td><td><?= esc($b['booking_date']) ?></td><td><?= rupiah($b['total_amount']) ?></td><td><?= status_badge($b['status']) ?></td></tr><?php endforeach ?></tbody>
</table></div></div>
<?= $this->endSection() ?>
