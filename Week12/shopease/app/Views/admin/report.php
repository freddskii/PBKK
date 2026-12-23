<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h1 class="h3">Laporan Penjualan</h1>
<form class="row g-2 mb-3 align-items-end">
    <div class="col-md-3"><label class="form-label" for="from">Dari</label><input class="form-control" type="date" id="from" name="from" value="<?= esc($from, 'attr') ?>"></div>
    <div class="col-md-3"><label class="form-label" for="to">Sampai</label><input class="form-control" type="date" id="to" name="to" value="<?= esc($to, 'attr') ?>"></div>
    <div class="col-md-3"><label class="form-label" for="status">Status</label><select class="form-select" id="status" name="status"><option value="">Semua status</option>
        <?php foreach (['pending_payment', 'waiting_verification', 'processing', 'shipped', 'completed', 'cancelled'] as $s): ?><option value="<?= $s ?>" <?= $status === $s ? 'selected' : '' ?>><?= status_label($s) ?></option><?php endforeach ?></select></div>
    <div class="col-md-3 d-grid"><button class="btn btn-primary">Tampilkan</button></div>
</form>
<p><strong><?= count($orders) ?></strong> pesanan · <strong><?= $paid ?></strong> terbayar · Penjualan terverifikasi: <strong><?= rupiah($sales) ?></strong></p>
<div class="table-responsive"><table class="table bg-white">
    <thead><tr><th>Tanggal</th><th>Nomor</th><th>Pelanggan</th><th>Status</th><th>Pembayaran</th><th>Total</th></tr></thead>
    <tbody><?php foreach ($orders as $o): ?>
        <tr><td><?= esc($o['order_date']) ?></td><td><a href="<?= base_url('admin/orders/' . $o['id']) ?>"><?= esc($o['order_number']) ?></a></td><td><?= esc($o['customer_name']) ?></td>
            <td><?= status_badge($o['order_status']) ?></td><td><?= status_badge($o['payment_status']) ?></td><td class="text-nowrap"><?= rupiah($o['total']) ?></td></tr>
    <?php endforeach ?></tbody>
</table></div>
<?= $this->endSection() ?>
