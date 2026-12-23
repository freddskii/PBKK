<?php

namespace App\Models;

use App\Libraries\ShopException;
use CodeIgniter\Model;

class CartModel extends Model
{
    protected $table         = 'carts';
    protected $allowedFields = ['user_id'];
    protected $useTimestamps = true;

    public function idFor(int $userId): int
    {
        $cart = $this->where('user_id', $userId)->first();

        return (int) ($cart['id'] ?? $this->insert(['user_id' => $userId]));
    }

    public function items(int $userId): array
    {
        return $this->db->table('cart_items ci')
            ->select('ci.id, ci.product_id, ci.quantity, p.name, p.slug, p.price, p.stock, p.image')
            ->select("(p.status = 'active' AND cat.is_active = 1) AS available", false)
            ->join('carts c', 'c.id = ci.cart_id')
            ->join('products p', 'p.id = ci.product_id')
            ->join('categories cat', 'cat.id = p.category_id')
            ->where('c.user_id', $userId)
            ->orderBy('ci.id')
            ->get()->getResultArray();
    }

    public function add(int $userId, int $productId, int $quantity): void
    {
        $cartId = $this->idFor($userId);
        $item = $this->db->table('cart_items')->where(['cart_id' => $cartId, 'product_id' => $productId])->get()->getRowArray();

        $total = $quantity + (int) ($item['quantity'] ?? 0);
        $this->assertQuantity($productId, $quantity < 1 ? $quantity : $total);
        $now = date('Y-m-d H:i:s');

        $item
            ? $this->db->table('cart_items')->where('id', $item['id'])->update(['quantity' => $total, 'updated_at' => $now])
            : $this->db->table('cart_items')->insert(['cart_id' => $cartId, 'product_id' => $productId, 'quantity' => $total, 'created_at' => $now]);
    }

    public function setQuantity(int $userId, int $itemId, int $quantity): void
    {
        $item = $this->ownedItem($userId, $itemId);
        $this->assertQuantity((int) $item['product_id'], $quantity);
        $this->db->table('cart_items')->where('id', $itemId)->update(['quantity' => $quantity, 'updated_at' => date('Y-m-d H:i:s')]);
    }

    public function removeItem(int $userId, int $itemId): void
    {
        $this->ownedItem($userId, $itemId);
        $this->db->table('cart_items')->where('id', $itemId)->delete();
    }

    private function ownedItem(int $userId, int $itemId): array
    {
        $item = $this->db->table('cart_items ci')->select('ci.*')
            ->join('carts c', 'c.id = ci.cart_id')
            ->where(['ci.id' => $itemId, 'c.user_id' => $userId])
            ->get()->getRowArray();

        return $item ?? throw new ShopException('Item keranjang tidak ditemukan.');
    }

    /** BR-002 dan BR-003, diperiksa ulang di server. */
    private function assertQuantity(int $productId, int $quantity): void
    {
        $product = model(ProductModel::class)->visible()->where('products.id', $productId)->first()
            ?? throw new ShopException('Produk tidak tersedia.');

        if ($quantity < 1) {
            throw new ShopException('Jumlah minimal 1.');
        }
        if ($quantity > $product['stock']) {
            throw new ShopException("Stok {$product['name']} hanya {$product['stock']}.");
        }
    }
}
