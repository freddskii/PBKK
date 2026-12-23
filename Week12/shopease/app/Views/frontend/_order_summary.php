<div class="d-flex flex-wrap justify-content-between align-items-center mb-2">
    <h1 class="h4 mb-0">Pesanan <?= esc($order['order_number']) ?></h1><div><?= status_badge($order['order_status']) ?></div>
</div>
<p class="text-muted"><?= esc($order['order_date']) ?> · <?= esc($order['customer_name']) ?></p>
<div class="table-responsive"><table class="table table-sm bg-white">
    <thead><tr><th>Item</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th></tr></thead>
    <tbody><?php foreach ($order['items'] as $item): ?>
        <tr><td><?= esc($item['product_name']) ?></td><td class="text-nowrap"><?= rupiah($item['price']) ?></td><td><?= (int) $item['quantity'] ?></td><td class="text-nowrap"><?= rupiah($item['subtotal']) ?></td></tr>
    <?php endforeach ?></tbody>
    <tfoot>
        <tr><td colspan="3" class="text-end">Subtotal</td><td class="text-nowrap"><?= rupiah($order['subtotal']) ?></td></tr>
        <tr><td colspan="3" class="text-end">Ongkos kirim</td><td class="text-nowrap"><?= rupiah($order['shipping_cost']) ?></td></tr>
        <tr><th colspan="3" class="text-end">Total</th><th class="text-nowrap"><?= rupiah($order['total']) ?></th></tr>
    </tfoot>
</table></div>
<div class="row g-3 mb-3">
    <div class="col-md-4"><h2 class="h6">Alamat</h2><p class="mb-0"><?= nl2br(esc($order['shipping_address'])) ?></p>
        <?php if ($order['notes']): ?><p class="small text-muted">Catatan: <?= esc($order['notes']) ?></p><?php endif ?></div>
    <div class="col-md-4"><h2 class="h6">Pembayaran</h2><?= status_badge($order['payment']['payment_status']) ?>
        <?php if ($order['payment']['proof_file'] && session('role') !== 'operator'): ?><p><a href="<?= base_url("orders/{$order['id']}/proof") ?>" target="_blank">Lihat bukti</a></p><?php endif ?></div>
    <div class="col-md-4"><h2 class="h6">Pengiriman</h2>
        <?php if ($s = $order['shipment']): ?><p class="mb-0"><?= esc($s['courier']) ?> · <?= esc($s['tracking_number']) ?></p><?= status_badge($s['shipment_status']) ?>
        <?php else: ?><p class="text-muted">Belum dikirim</p><?php endif ?></div>
</div>
<h2 class="h6">Riwayat Status</h2>
<ul class="list-unstyled small">
    <?php foreach ($order['logs'] as $log): ?><li><?= esc($log['created_at']) ?> · <?= status_label($log['order_status']) ?> (pembayaran: <?= status_label($log['payment_status']) ?>) oleh <?= esc($log['actor']) ?></li><?php endforeach ?>
</ul>
