<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h1 class="h3">Keranjang</h1>
<?php if ($items === []): ?>
    <p>Keranjang masih kosong. <a href="<?= base_url('products') ?>">Mulai belanja</a>.</p>
<?php else: $total = 0 ?>
    <div class="table-responsive"><table class="table bg-white align-middle">
        <thead><tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($items as $item): $line = $item['price'] * $item['quantity']; $total += $line ?>
            <tr>
                <td><img class="thumb rounded me-2" src="<?= product_image($item['image']) ?>" alt=""><?= esc($item['name']) ?>
                    <?php if (! $item['available']): ?><div class="text-danger small">Tidak lagi tersedia</div>
                    <?php elseif ($item['quantity'] > $item['stock']): ?><div class="text-danger small">Stok tersisa <?= (int) $item['stock'] ?></div><?php endif ?></td>
                <td class="text-nowrap"><?= rupiah($item['price']) ?></td>
                <td><?= form_open('cart/update/' . $item['id'], ['class' => 'd-flex gap-1']) ?>
                    <input class="form-control form-control-sm" style="width:5rem" type="number" name="quantity" min="1" max="<?= (int) $item['stock'] ?>" value="<?= (int) $item['quantity'] ?>" aria-label="Jumlah">
                    <button class="btn btn-sm btn-outline-primary">Ubah</button><?= form_close() ?></td>
                <td class="text-nowrap"><?= rupiah($line) ?></td>
                <td><?= form_open('cart/remove/' . $item['id']) ?><button class="btn btn-sm btn-outline-danger">Hapus</button><?= form_close() ?></td>
            </tr>
        <?php endforeach ?>
        </tbody>
        <tfoot><tr><th colspan="3" class="text-end">Total</th><th class="text-nowrap"><?= rupiah($total) ?></th><th></th></tr></tfoot>
    </table></div>
    <a class="btn btn-success" href="<?= base_url('checkout') ?>">Lanjut Checkout</a>
<?php endif ?>
<?= $this->endSection() ?>
