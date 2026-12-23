<?php

namespace App\Controllers;

use App\Libraries\OrderService;
use App\Libraries\ShopException;
use App\Models\OrderModel;
use App\Models\PaymentModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class OrderController extends BaseController
{
    public function index(): string
    {
        $orders = model(OrderModel::class)->withRelations()->where('orders.user_id', session('user_id'));

        return view('frontend/orders', ['orders' => $orders->orderBy('orders.id', 'DESC')->paginate(10), 'pager' => $orders->pager]);
    }

    public function show(int $id): string
    {
        return view('frontend/order', ['order' => $this->find($id)]);
    }

    public function pay(int $id)
    {
        $this->find($id);

        $rules = ['proof' => ['label' => 'Bukti pembayaran', 'rules' => 'uploaded[proof]|max_size[proof,2048]|ext_in[proof,jpg,jpeg,png,pdf]|mime_in[proof,image/jpeg,image/png,application/pdf]']];
        if (! $this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        // Disimpan di writable/ (di luar public) dengan nama acak
        $file = $this->request->getFile('proof');
        $name = $file->getRandomName();
        $file->move(WRITEPATH . 'uploads/proofs', $name);

        return $this->act(
            fn (OrderService $orders, int $user) => $orders->submitPayment($id, $user, $name),
            'Bukti pembayaran terkirim.',
            static fn () => unlink(WRITEPATH . 'uploads/proofs/' . $name),
        );
    }

    public function complete(int $id)
    {
        return $this->act(fn (OrderService $orders, int $user) => $orders->complete($id, $user, $user), 'Pesanan selesai. Terima kasih.');
    }

    public function cancel(int $id)
    {
        return $this->act(fn (OrderService $orders, int $user) => $orders->cancel($id, $user, false), 'Pesanan dibatalkan.');
    }

    public function proof(int $id)
    {
        if (session('role') !== 'admin') {
            $this->find($id);
        }

        $payment = model(PaymentModel::class)->where('order_id', $id)->first();
        $path    = WRITEPATH . 'uploads/proofs/' . basename((string) ($payment['proof_file'] ?? ''));
        if (! is_file($path)) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $this->response
            ->setContentType(mime_content_type($path))
            ->setHeader('Content-Disposition', 'inline; filename="' . basename($path) . '"')
            ->setBody(file_get_contents($path));
    }

    /** BR-006: pesanan milik orang lain diperlakukan seperti tidak ada. */
    private function find(int $id): array
    {
        $order = model(OrderModel::class)->detail($id);
        if (! $order || (int) $order['user_id'] !== (int) session('user_id')) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $order;
    }

    private function act(\Closure $action, string $message, ?\Closure $onFailure = null)
    {
        try {
            $action(new OrderService(), (int) session('user_id'));
        } catch (ShopException $e) {
            $onFailure && $onFailure();

            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()->back()->with('success', $message);
    }
}
