<?php

namespace App\Libraries;

use Closure;
use CodeIgniter\Database\BaseConnection;

/**
 * Seluruh perubahan pesanan lewat kelas ini: dalam transaksi database,
 * dengan baris pesanan/produk dikunci dan transisi status divalidasi.
 */
class OrderService
{
    private BaseConnection $db;

    public function __construct()
    {
        $this->db = db_connect();
    }

    public function checkout(int $userId, int $addressId, ?string $notes = null): int
    {
        return $this->transaction(function () use ($userId, $addressId, $notes) {
            // Kunci keranjang harus menjadi pembacaan PERTAMA dalam transaksi: submit ganda menunggu
            // di sini, lalu membaca data terbaru dan mendapati keranjang kosong
            $cart = $this->lock('carts', 'user_id', $userId);

            $address = $this->db->table('addresses')->where(['id' => $addressId, 'user_id' => $userId])->get()->getRowArray()
                ?? throw new ShopException('Alamat pengiriman tidak valid.');

            $items = $cart ? $this->db->table('cart_items')->where('cart_id', $cart['id'])->orderBy('product_id')->get()->getResultArray() : [];
            if ($items === []) {
                throw new ShopException('Keranjang kosong.');
            }

            $lines    = [];
            $subtotal = 0;
            foreach ($items as $item) {
                // Harga, stok, dan status diambil dari database, bukan dari browser
                $product = $this->lock('products', 'id', $item['product_id']);
                $category = $this->db->table('categories')->where('id', $product['category_id'])->get()->getRowArray();

                if ($product['status'] !== 'active' || ! $category['is_active']) {
                    throw new ShopException("Produk {$product['name']} sudah tidak dijual.");
                }
                if ($item['quantity'] < 1 || $item['quantity'] > $product['stock']) {
                    throw new ShopException("Stok {$product['name']} tidak mencukupi (tersisa {$product['stock']}).");
                }

                $line = $product['price'] * $item['quantity'];
                $subtotal += $line;
                $lines[] = [
                    'product_id' => $product['id'], 'product_name' => $product['name'], 'price' => $product['price'],
                    'quantity' => $item['quantity'], 'subtotal' => $line,
                ];
            }

            $shipping = config('Shop')->shippingCost;
            $this->db->table('orders')->insert([
                'user_id'          => $userId,
                'address_id'       => $addressId,
                'shipping_address' => "{$address['recipient_name']} ({$address['phone']})\n{$address['address']}, {$address['city']}, {$address['province']} {$address['postal_code']}",
                'order_number'     => 'SE-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(4))),
                'order_date'       => date('Y-m-d H:i:s'),
                'subtotal'         => $subtotal,
                'shipping_cost'    => $shipping,
                'total'            => $subtotal + $shipping,
                'notes'            => $notes,
            ]);
            $orderId = (int) $this->db->insertID();

            foreach ($lines as $line) {
                $this->db->table('order_items')->insert($line + ['order_id' => $orderId]);
                $this->adjustStock($line['product_id'], -$line['quantity']);
            }

            $this->db->table('payments')->insert(['order_id' => $orderId, 'amount' => $subtotal + $shipping]);
            $this->db->table('cart_items')->where('cart_id', $cart['id'])->delete();
            $this->log($orderId, $userId);

            return $orderId;
        });
    }

    public function submitPayment(int $orderId, int $userId, string $proofFile): void
    {
        $this->change($orderId, $userId, ['pending_payment'], function ($order) use ($userId, $proofFile) {
            $this->assertOwner($order, $userId);
            $this->db->table('payments')->where('order_id', $order['id'])
                ->update(['proof_file' => $proofFile, 'payment_status' => 'submitted', 'verified_by' => null, 'verified_at' => null]);

            return 'waiting_verification';
        });
    }

    public function verifyPayment(int $orderId, int $adminId, bool $approve): void
    {
        $this->change($orderId, $adminId, ['waiting_verification'], function ($order) use ($adminId, $approve) {
            $this->db->table('payments')->where('order_id', $order['id'])->update([
                'payment_status' => $approve ? 'verified' : 'rejected',
                'verified_by'    => $adminId,
                'verified_at'    => date('Y-m-d H:i:s'),
            ]);

            return $approve ? 'processing' : 'pending_payment';
        });
    }

    public function ship(int $orderId, int $staffId, string $courier, string $tracking): void
    {
        $courier  = trim($courier);
        $tracking = trim($tracking);
        if ($courier === '' || $tracking === '' || mb_strlen($courier) > 50 || mb_strlen($tracking) > 80) {
            throw new ShopException('Kurir (maks. 50) dan nomor resi (maks. 80) wajib diisi.');
        }

        $this->change($orderId, $staffId, ['processing'], function ($order) use ($courier, $tracking) {
            $this->db->table('shipments')->insert([
                'order_id' => $order['id'], 'courier' => $courier, 'tracking_number' => $tracking, 'shipped_at' => date('Y-m-d H:i:s'),
            ]);

            return 'shipped';
        });
    }

    /** $ownerId diisi bila customer yang mengonfirmasi penerimaan. */
    public function complete(int $orderId, int $actorId, ?int $ownerId = null): void
    {
        $this->change($orderId, $actorId, ['shipped'], function ($order) use ($ownerId) {
            if ($ownerId !== null) {
                $this->assertOwner($order, $ownerId);
            }
            $this->db->table('shipments')->where('order_id', $order['id'])
                ->update(['shipment_status' => 'delivered', 'delivered_at' => date('Y-m-d H:i:s')]);

            return 'completed';
        });
    }

    /** Customer hanya sebelum membayar; admin sampai sebelum dikirim. Stok dikembalikan. */
    public function cancel(int $orderId, int $actorId, bool $isAdmin): void
    {
        $allowed = $isAdmin ? ['pending_payment', 'waiting_verification', 'processing'] : ['pending_payment'];

        $this->change($orderId, $actorId, $allowed, function ($order) use ($actorId, $isAdmin) {
            if (! $isAdmin) {
                $this->assertOwner($order, $actorId);
            }
            foreach ($this->db->table('order_items')->where('order_id', $order['id'])->orderBy('product_id')->get()->getResultArray() as $item) {
                $this->adjustStock($item['product_id'], (int) $item['quantity']);
            }

            return 'cancelled';
        });
    }

    private function change(int $orderId, int $actorId, array $from, Closure $apply): void
    {
        $this->transaction(function () use ($orderId, $actorId, $from, $apply) {
            $order = $this->lock('orders', 'id', $orderId) ?? throw new ShopException('Pesanan tidak ditemukan.');
            if (! in_array($order['order_status'], $from, true)) {
                throw new ShopException('Aksi tidak diizinkan untuk status pesanan saat ini.');
            }

            $status = $apply($order);
            $this->db->table('orders')->where('id', $orderId)->update(['order_status' => $status]);
            $this->log($orderId, $actorId);
        });
    }

    private function transaction(Closure $work)
    {
        $this->db->transException(true)->transBegin();

        try {
            $result = $work();
            $this->db->transCommit();

            return $result;
        } catch (\Throwable $e) {
            $this->db->transRollback();

            throw $e;
        }
    }

    private function lock(string $table, string $column, $value): ?array
    {
        $table = $this->db->prefixTable($table);

        return $this->db->query("SELECT * FROM {$table} WHERE {$column} = ? FOR UPDATE", [$value])->getRowArray();
    }

    private function adjustStock($productId, int $delta): void
    {
        $this->db->table('products')->where('id', $productId)->set('stock', 'stock + (' . $delta . ')', false)->update();
    }

    private function assertOwner(array $order, int $userId): void
    {
        if ((int) $order['user_id'] !== $userId) {
            throw new ShopException('Pesanan tidak ditemukan.');
        }
    }

    private function log(int $orderId, int $userId): void
    {
        $order = $this->db->table('orders')->where('id', $orderId)->get()->getRowArray();
        $payment = $this->db->table('payments')->where('order_id', $orderId)->get()->getRowArray();

        $this->db->table('order_logs')->insert([
            'order_id' => $orderId, 'user_id' => $userId, 'order_status' => $order['order_status'],
            'payment_status' => $payment['payment_status'], 'created_at' => date('Y-m-d H:i:s'),
        ]);
    }
}
