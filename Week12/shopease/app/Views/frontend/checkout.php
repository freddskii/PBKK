<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h1 class="h3">Checkout</h1>
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card mb-3"><div class="card-body">
            <h2 class="h5">Alamat Pengiriman</h2>
            <?= form_open('checkout', ['id' => 'checkout', 'onsubmit' => "this.ownerDocument.getElementById('confirm').disabled=true"]) ?>
                <?php if ($addresses === []): ?><p class="text-muted">Belum ada alamat. Tambahkan di bawah.</p><?php endif ?>
                <?php foreach ($addresses as $i => $a): ?>
                    <div class="form-check mb-2"><input class="form-check-input" type="radio" name="address_id" id="a<?= $a['id'] ?>" value="<?= $a['id'] ?>" <?= $i === 0 ? 'checked' : '' ?> required>
                        <label class="form-check-label" for="a<?= $a['id'] ?>"><strong><?= esc($a['recipient_name']) ?></strong> (<?= esc($a['phone']) ?>)<br><?= esc("{$a['address']}, {$a['city']}, {$a['province']} {$a['postal_code']}") ?></label></div>
                <?php endforeach ?>
                <label class="form-label mt-2" for="notes">Catatan (opsional)</label>
                <textarea class="form-control" id="notes" name="notes" maxlength="500"></textarea>
            <?= form_close() ?>
        </div></div>
        <div class="card"><div class="card-body">
            <h2 class="h5">Tambah Alamat</h2>
            <?= form_open('addresses', ['class' => 'row g-2']) ?>
                <?php foreach (['recipient_name' => 'Nama penerima', 'phone' => 'Telepon', 'address' => 'Alamat', 'city' => 'Kota', 'province' => 'Provinsi', 'postal_code' => 'Kode pos'] as $field => $label): ?>
                    <div class="<?= $field === 'address' ? 'col-12' : 'col-md-6' ?>"><label class="form-label" for="<?= $field ?>"><?= $label ?></label><input class="form-control" id="<?= $field ?>" name="<?= $field ?>" value="<?= esc(old($field) ?? '', 'attr') ?>" required></div>
                <?php endforeach ?>
                <div class="col-12 form-check ms-1"><input class="form-check-input" type="checkbox" name="is_default" value="1" id="def"><label class="form-check-label" for="def">Jadikan alamat utama</label></div>
                <div class="col-12"><button class="btn btn-outline-primary">Simpan Alamat</button></div>
            <?= form_close() ?>
        </div></div>
    </div>
    <div class="col-lg-5"><div class="card"><div class="card-body">
        <h2 class="h5">Ringkasan</h2>
        <?php $subtotal = 0 ?>
        <?php foreach ($items as $item): $line = $item['price'] * $item['quantity']; $subtotal += $line ?>
            <div class="d-flex justify-content-between"><span><?= esc($item['name']) ?> × <?= (int) $item['quantity'] ?></span><span class="text-nowrap"><?= rupiah($line) ?></span></div>
        <?php endforeach ?>
        <hr>
        <div class="d-flex justify-content-between"><span>Subtotal</span><span><?= rupiah($subtotal) ?></span></div>
        <div class="d-flex justify-content-between"><span>Ongkos kirim</span><span><?= rupiah($shipping) ?></span></div>
        <div class="d-flex justify-content-between fw-bold h5 mt-2"><span>Total</span><span><?= rupiah($subtotal + $shipping) ?></span></div>
        <button class="btn btn-success w-100" id="confirm" form="checkout" <?= $addresses === [] ? 'disabled' : '' ?>>Buat Pesanan</button>
    </div></div></div>
</div>
<?= $this->endSection() ?>
