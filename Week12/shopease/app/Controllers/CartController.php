<?php

namespace App\Controllers;

use App\Libraries\ShopException;
use App\Models\CartModel;

class CartController extends BaseController
{
    public function index(): string
    {
        return view('frontend/cart', ['items' => model(CartModel::class)->items((int) session('user_id'))]);
    }

    public function add()
    {
        return $this->attempt(fn (CartModel $cart, int $user) => $cart->add(
            $user,
            (int) $this->request->getPost('product_id'),
            (int) $this->request->getPost('quantity'),
        ), 'Produk ditambahkan ke keranjang.');
    }

    public function update(int $itemId)
    {
        return $this->attempt(fn (CartModel $cart, int $user) => $cart->setQuantity($user, $itemId, (int) $this->request->getPost('quantity')), 'Keranjang diperbarui.');
    }

    public function remove(int $itemId)
    {
        return $this->attempt(fn (CartModel $cart, int $user) => $cart->removeItem($user, $itemId), 'Item dihapus.');
    }

    private function attempt(\Closure $action, string $message)
    {
        try {
            $action(model(CartModel::class), (int) session('user_id'));
        } catch (ShopException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()->back()->with('success', $message);
    }
}
