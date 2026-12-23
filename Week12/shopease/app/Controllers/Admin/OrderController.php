<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\OrderService;
use App\Libraries\ShopException;
use App\Models\OrderModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class OrderController extends BaseController
{
    public function index(): string
    {
        $status = (string) $this->request->getGet('status');
        $q      = trim((string) $this->request->getGet('q'));

        $orders = model(OrderModel::class)->withRelations();
        if ($status !== '') {
            $orders->where('orders.order_status', $status);
        }
        if ($q !== '') {
            $orders->groupStart()->like('order_number', $q)->orLike('users.name', $q)->groupEnd();
        }

        return view('admin/orders', [
            'orders' => $orders->orderBy('orders.id', 'DESC')->paginate(10),
            'pager'  => $orders->pager,
            'status' => $status,
            'q'      => $q,
        ]);
    }

    public function show(int $id): string
    {
        $order = model(OrderModel::class)->detail($id) ?? throw PageNotFoundException::forPageNotFound();

        return view('admin/order', ['order' => $order]);
    }

    public function verify(int $id)
    {
        $approve = $this->request->getPost('decision') === 'approve';

        return $this->act(
            fn (OrderService $orders, int $user) => $orders->verifyPayment($id, $user, $approve),
            $approve ? 'Pembayaran diterima.' : 'Bukti pembayaran ditolak.',
        );
    }

    public function ship(int $id)
    {
        return $this->act(fn (OrderService $orders, int $user) => $orders->ship(
            $id,
            $user,
            (string) $this->request->getPost('courier'),
            (string) $this->request->getPost('tracking_number'),
        ), 'Pengiriman dicatat.');
    }

    public function complete(int $id)
    {
        return $this->act(fn (OrderService $orders, int $user) => $orders->complete($id, $user), 'Pesanan diselesaikan.');
    }

    public function cancel(int $id)
    {
        return $this->act(fn (OrderService $orders, int $user) => $orders->cancel($id, $user, true), 'Pesanan dibatalkan dan stok dikembalikan.');
    }

    private function act(\Closure $action, string $message)
    {
        try {
            $action(new OrderService(), (int) session('user_id'));
        } catch (ShopException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()->back()->with('success', $message);
    }
}
