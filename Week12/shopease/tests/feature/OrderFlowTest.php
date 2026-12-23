<?php

use App\Libraries\OrderService;
use App\Libraries\ShopException;
use App\Models\CartModel;
use Tests\Support\ShopTestCase;

/**
 * @internal
 */
final class OrderFlowTest extends ShopTestCase
{
    private function assertRejected(Closure $action): void
    {
        try {
            $action();
            $this->fail('Seharusnya ditolak.');
        } catch (ShopException $e) {
            $this->assertNotSame('', $e->getMessage());
        }
    }

    public function testCheckoutStoresSnapshotTotalAndReducesStock(): void
    {
        $orderId = $this->placeOrder(1, 2); // Headset 275.000, stok 25
        $this->db->table('products')->where('id', 1)->update(['price' => 999999, 'name' => 'Berubah']);

        $this->seeInDatabase('orders', ['id' => $orderId, 'subtotal' => 550000, 'total' => 565000, 'order_status' => 'pending_payment']);
        $this->seeInDatabase('order_items', ['order_id' => $orderId, 'product_name' => 'Headset Nirkabel', 'price' => 275000, 'quantity' => 2, 'subtotal' => 550000]);
        $this->seeInDatabase('payments', ['order_id' => $orderId, 'payment_status' => 'unpaid']);
        $this->assertSame(23, $this->stock(1));
        $this->assertSame([], model(CartModel::class)->items(self::CUSTOMER));
    }

    public function testInsufficientStockRollsBackEverything(): void
    {
        $cart = model(CartModel::class);
        $cart->add(self::CUSTOMER, 1, 2);
        $cart->add(self::CUSTOMER, 2, 5);
        $this->db->table('products')->where('id', 2)->update(['stock' => 4]);

        $this->assertRejected(fn () => (new OrderService())->checkout(self::CUSTOMER, $this->makeAddress()));

        $this->seeNumRecords(0, 'orders', []);
        $this->seeNumRecords(0, 'order_items', []);
        $this->assertSame(25, $this->stock(1));
        $this->assertCount(2, $cart->items(self::CUSTOMER));
    }

    public function testDoubleSubmitAndForeignAddressAreRejected(): void
    {
        $this->placeOrder();
        $this->assertRejected(fn () => (new OrderService())->checkout(self::CUSTOMER, $this->makeAddress()));

        model(CartModel::class)->add(self::CUSTOMER, 1, 1);
        $this->assertRejected(fn () => (new OrderService())->checkout(self::CUSTOMER, $this->makeAddress(self::ADMIN)));
        $this->seeNumRecords(1, 'orders', []);
    }

    public function testCartRejectsBadQuantityAndInactiveProduct(): void
    {
        $cart = model(CartModel::class);
        $this->assertRejected(fn () => $cart->add(self::CUSTOMER, 1, 0));
        $this->assertRejected(fn () => $cart->add(self::CUSTOMER, 1, -3));
        $this->assertRejected(fn () => $cart->add(self::CUSTOMER, 1, 26));

        $this->db->table('products')->where('id', 1)->update(['status' => 'inactive']);
        $this->assertRejected(fn () => $cart->add(self::CUSTOMER, 1, 1));
        $this->assertSame([], $cart->items(self::CUSTOMER));
    }

    public function testFullLifecycleWithRejectionThenApproval(): void
    {
        $orders = new OrderService();
        $id     = $this->placeOrder();

        $this->assertRejected(fn () => $orders->ship($id, self::OPERATOR, 'JNE', 'X1')); // belum dibayar

        $orders->submitPayment($id, self::CUSTOMER, 'a.png');
        $orders->verifyPayment($id, self::ADMIN, false);
        $this->seeInDatabase('orders', ['id' => $id, 'order_status' => 'pending_payment']);
        $this->seeInDatabase('payments', ['order_id' => $id, 'payment_status' => 'rejected']);

        $orders->submitPayment($id, self::CUSTOMER, 'b.png');
        $orders->verifyPayment($id, self::ADMIN, true);
        $this->seeInDatabase('payments', ['order_id' => $id, 'payment_status' => 'verified', 'verified_by' => self::ADMIN]);

        $orders->ship($id, self::OPERATOR, 'JNE', 'RESI123');
        $orders->complete($id, self::CUSTOMER, self::CUSTOMER);

        $this->seeInDatabase('orders', ['id' => $id, 'order_status' => 'completed']);
        $this->seeInDatabase('shipments', ['order_id' => $id, 'shipment_status' => 'delivered']);
        $this->seeNumRecords(7, 'order_logs', ['order_id' => $id]);
        $this->assertRejected(fn () => $orders->cancel($id, self::ADMIN, true));
    }

    public function testCancelRestoresStockAndRespectsOwnership(): void
    {
        $orders = new OrderService();
        $id     = $this->placeOrder(1, 3);

        $this->assertRejected(fn () => $orders->cancel($id, self::OPERATOR, false)); // bukan pemilik
        $orders->cancel($id, self::CUSTOMER, false);

        $this->assertSame(25, $this->stock(1));
        $this->assertRejected(fn () => $orders->cancel($id, self::CUSTOMER, false)); // stok tidak kembali dua kali
        $this->assertSame(25, $this->stock(1));
    }
}
