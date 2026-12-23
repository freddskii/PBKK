<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h1 class="h3">Pesanan</h1>
<form class="row g-2 mb-3">
    <div class="col-md-5"><input class="form-control" name="q" value="<?= esc($q, 'attr') ?>" placeholder="Nomor pesanan atau nama" aria-label="Cari pesanan"></div>
    <div class="col-md-4"><select class="form-select" name="status" aria-label="Status"><option value="">Semua status</option>
        <?php foreach (['pending_payment', 'waiting_verification', 'processing', 'shipped', 'completed', 'cancelled'] as $s): ?><option value="<?= $s ?>" <?= $status === $s ? 'selected' : '' ?>><?= status_label($s) ?></option><?php endforeach ?></select></div>
    <div class="col-md-3 d-grid"><button class="btn btn-primary">Filter</button></div>
</form>
<div class="table-responsive"><table class="table bg-white align-middle">
    <thead><tr><th>Nomor</th><th>Pelanggan</th><th>Total</th><th>Pesanan</th><th>Pembayaran</th><th></th></tr></thead>
    <tbody><?php foreach ($orders as $o): ?>
        <tr><td><?= esc($o['order_number']) ?></td><td><?= esc($o['customer_name']) ?></td><td class="text-nowrap"><?= rupiah($o['total']) ?></td>
            <td><?= status_badge($o['order_status']) ?></td><td><?= status_badge($o['payment_status']) ?></td><td><a class="btn btn-sm btn-outline-primary" href="<?= base_url('admin/orders/' . $o['id']) ?>">Detail</a></td></tr>
    <?php endforeach ?></tbody>
</table></div>
<?= $pager->links() ?>
<?= $this->endSection() ?>
