<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?= view('frontend/_order_summary', ['order' => $order]) ?>
<div class="d-flex flex-wrap gap-2">
<?php if ($order['order_status'] === 'waiting_verification' && session('role') === 'admin'): ?>
    <?= form_open("admin/orders/{$order['id']}/verify") ?><button class="btn btn-success" name="decision" value="approve">Terima Pembayaran</button>
    <button class="btn btn-danger" name="decision" value="reject">Tolak Pembayaran</button><?= form_close() ?>
<?php elseif ($order['order_status'] === 'processing'): ?>
    <?= form_open("admin/orders/{$order['id']}/ship", ['class' => 'd-flex flex-wrap gap-2']) ?>
        <input class="form-control w-auto" name="courier" placeholder="Kurir" aria-label="Kurir" maxlength="50" required>
        <input class="form-control w-auto" name="tracking_number" placeholder="Nomor resi" aria-label="Nomor resi" maxlength="80" required>
        <button class="btn btn-primary">Kirim Pesanan</button>
    <?= form_close() ?>
<?php elseif ($order['order_status'] === 'shipped'): ?>
    <?= form_open("admin/orders/{$order['id']}/complete") ?><button class="btn btn-success">Tandai Selesai</button><?= form_close() ?>
<?php endif ?>
<?php if (session('role') === 'admin' && in_array($order['order_status'], ['pending_payment', 'waiting_verification', 'processing'], true)): ?>
    <?= form_open("admin/orders/{$order['id']}/cancel", ['onsubmit' => "return confirm('Batalkan pesanan ini?')"]) ?><button class="btn btn-outline-danger">Batalkan</button><?= form_close() ?>
<?php endif ?>
</div>
<?= $this->endSection() ?>
