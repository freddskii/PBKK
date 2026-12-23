<?php

use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\Test\FeatureTestTrait;
use Tests\Support\ShopTestCase;

/**
 * @internal
 */
final class AccessTest extends ShopTestCase
{
    use FeatureTestTrait;

    private function as(int $userId): self
    {
        return $this->withSession(['user_id' => $userId, 'name' => 'Tes', 'role' => [1 => 'admin', 2 => 'operator', 3 => 'customer'][$userId]]);
    }

    public function testGuestIsRedirectedFromPrivatePages(): void
    {
        foreach (['cart', 'checkout', 'orders', 'admin', 'admin/orders', 'admin/products'] as $path) {
            $this->withSession([])->get($path)->assertRedirectTo('/login');
        }
    }

    public function testRolesAreEnforced(): void
    {
        foreach (['admin', 'admin/products', 'admin/orders', 'admin/reports'] as $path) {
            $this->as(self::CUSTOMER)->get($path)->assertStatus(403);
        }
        foreach (['admin', 'admin/products', 'admin/users', 'admin/reports', 'cart'] as $path) {
            $this->as(self::OPERATOR)->get($path)->assertStatus(403);
        }
        $this->as(self::OPERATOR)->get('admin/orders')->assertOK();
    }

    public function testDeactivatedAccountLosesAccessImmediately(): void
    {
        $this->db->table('users')->where('id', self::CUSTOMER)->update(['is_active' => 0]);
        $this->as(self::CUSTOMER)->get('orders')->assertRedirectTo('/login');
    }

    public function testEveryPageRenders(): void
    {
        $orderId = $this->placeOrder();
        $this->makeAddress();

        $pages = [
            0              => ['/', 'products?q=mouse&category=elektronik&sort=price_asc', 'products?page=2', 'products/mouse-wireless', 'login', 'register'],
            self::CUSTOMER => ['/', 'products/mouse-wireless', 'cart', 'orders', "orders/{$orderId}"],
            self::ADMIN    => ['admin', 'admin/products', 'admin/products/new', 'admin/products/1/edit', 'admin/categories', 'admin/categories/new',
                'admin/categories/1/edit', 'admin/orders', "admin/orders/{$orderId}", 'admin/users', 'admin/reports'],
        ];
        foreach ($pages as $user => $paths) {
            foreach ($paths as $path) {
                ($user ? $this->as($user) : $this->withSession([]))->get($path)->assertOK();
            }
        }

        model(\App\Models\CartModel::class)->add(self::CUSTOMER, 2, 1);
        $this->as(self::CUSTOMER)->get('cart')->assertSee('Mouse Wireless');
        $this->as(self::CUSTOMER)->get('checkout')->assertSee('Buat Pesanan');
    }

    public function testInactiveProductIsHidden(): void
    {
        $this->db->table('products')->where('id', 2)->update(['status' => 'inactive']);
        $this->get('products?q=Mouse')->assertDontSee('Mouse Wireless');

        $this->expectException(PageNotFoundException::class);
        $this->get('products/mouse-wireless');
    }

    public function testCustomerCannotOpenOthersOrder(): void
    {
        $orderId = $this->placeOrder();
        $this->db->table('users')->insert(['name' => 'Lain', 'email' => 'lain@shopease.test', 'password_hash' => 'x', 'role' => 'customer']);
        $other = $this->db->insertID();

        $this->expectException(PageNotFoundException::class);
        $this->withSession(['user_id' => $other, 'role' => 'customer', 'name' => 'Lain'])->get("orders/{$orderId}");
    }
}
