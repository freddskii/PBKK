<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h3 class="mb-3">Payments</h3>
<div class="card"><div class="card-body"><table class="table dt align-middle">
    <thead><tr><th>Reference</th><th>Booking</th><th>Event</th><th>Method</th><th>Amount</th><th>Status</th><th>Paid at</th><th></th></tr></thead>
    <tbody><?php foreach ($payments as $p): ?><tr>
        <td><?= esc($p['payment_reference']) ?></td><td><?= esc($p['booking_code']) ?> <?= status_badge($p['booking_status']) ?></td><td><?= esc($p['event_name']) ?></td><td><?= esc($p['payment_method']) ?></td>
        <td><?= rupiah($p['amount']) ?></td><td><?= status_badge($p['payment_status']) ?></td><td><?= esc($p['paid_at']) ?></td>
        <td><?php if ($p['payment_status'] === 'Pending' && $p['booking_status'] === 'Pending'): ?><form method="post" action="<?= site_url("admin/payments/{$p['id']}/verify") ?>" onsubmit="return confirm('Confirm this payment manually?')"><?= csrf_field() ?><button class="btn btn-sm btn-outline-success">Verify manually</button></form><?php endif ?></td></tr><?php endforeach ?></tbody>
</table></div></div>
<?= $this->endSection() ?>
