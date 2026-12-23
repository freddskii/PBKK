<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h1 class="h3">Pesanan Saya</h1>
<div class="table-responsive"><table class="table bg-white align-middle">
    <thead><tr><th>Nomor</th><th>Tanggal</th><th>Total</th><th>Status</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($orders as $o): ?>
        <tr><td><?= esc($o['order_number']) ?></td><td><?= esc($o['order_date']) ?></td><td class="text-nowrap"><?= rupiah($o['total']) ?></td>
            <td><?= status_badge($o['order_status']) ?></td><td><a class="btn btn-sm btn-outline-primary" href="<?= base_url('orders/' . $o['id']) ?>">Detail</a></td></tr>
    <?php endforeach ?>
    <?php if ($orders === []): ?><tr><td colspan="5" class="text-muted">Belum ada pesanan.</td></tr><?php endif ?>
    </tbody>
</table></div>
<?= $pager->links() ?>
<?= $this->endSection() ?>
