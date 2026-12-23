<?php

namespace Tests\Support;

use App\Database\Seeds\DatabaseSeeder;
use App\Models\CartModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;

abstract class ShopTestCase extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $namespace = 'App';
    protected $refresh   = true;
    protected $seed      = DatabaseSeeder::class;

    protected const ADMIN    = 1;
    protected const OPERATOR = 2;
    protected const CUSTOMER = 3;

    protected function setUp(): void
    {
        parent::setUp();
        helper(['url', 'form', 'shop']);
    }

    protected function makeAddress(int $userId = self::CUSTOMER): int
    {
        $this->db->table('addresses')->insert([
            'user_id' => $userId, 'recipient_name' => 'Penerima Contoh', 'phone' => '080000000000',
            'address' => 'Jl. Contoh 1', 'city' => 'Surabaya', 'province' => 'Jawa Timur', 'postal_code' => '60111',
        ]);

        return $this->db->insertID();
    }

    /** Customer demo memasukkan produk ke keranjang lalu checkout. */
    protected function placeOrder(int $productId = 1, int $quantity = 2): int
    {
        model(CartModel::class)->add(self::CUSTOMER, $productId, $quantity);

        return (new \App\Libraries\OrderService())->checkout(self::CUSTOMER, $this->makeAddress());
    }

    protected function stock(int $productId): int
    {
        return (int) $this->db->table('products')->where('id', $productId)->get()->getRow()->stock;
    }
}
