<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?= view('frontend/_order_summary', ['order' => $order]) ?>
<?php if ($order['order_status'] === 'pending_payment'): ?>
    <div class="card mb-3"><div class="card-body">
        <h2 class="h5">Upload Bukti Pembayaran</h2>
        <?php if ($order['payment']['payment_status'] === 'rejected'): ?><div class="alert alert-warning">Bukti sebelumnya ditolak. Silakan unggah ulang.</div><?php endif ?>
        <p><?= esc(config('Shop')->paymentInstruction) ?> Nominal: <strong><?= rupiah($order['total']) ?></strong></p>
        <?= form_open_multipart("orders/{$order['id']}/payment", ['class' => 'd-flex flex-wrap gap-2']) ?>
            <input class="form-control w-auto mw-100" type="file" name="proof" accept=".jpg,.jpeg,.png,.pdf" aria-label="Berkas bukti (JPG, PNG, PDF, maks. 2 MB)" required>
            <button class="btn btn-primary">Kirim Bukti</button>
        <?= form_close() ?>
        <small class="text-muted">JPG, PNG, atau PDF, maksimal 2 MB.</small>
    </div></div>
    <?= form_open("orders/{$order['id']}/cancel", ['onsubmit' => "return confirm('Batalkan pesanan?')"]) ?><button class="btn btn-outline-danger">Batalkan Pesanan</button><?= form_close() ?>
<?php elseif ($order['order_status'] === 'shipped'): ?>
    <?= form_open("orders/{$order['id']}/complete") ?><button class="btn btn-success">Pesanan Sudah Diterima</button><?= form_close() ?>
<?php endif ?>
<?= $this->endSection() ?>
