<?php

namespace App\Controllers;

use App\Services\PaymentService;

class PaymentController extends BaseController
{
    // ---- Customer
    public function create()
    {
        $b = db_connect()->table('bookings')->where('booking_code', (string) $this->request->getPost('booking_code'))->where('user_id', user_id())->get()->getRowArray();
        $p = $b ? (new PaymentService())->create($b, (string) $this->request->getPost('method')) : null;
        if (! $p) {
            return redirect()->back()->with('error', 'This booking can no longer be paid (expired, cancelled or already paid).');
        }

        return redirect()->to('/customer/payments/' . $p['payment_reference']);
    }

    public function show(string $ref)
    {
        $p = $this->own($ref);

        return view('customer/payment', ['p' => $p, 'b' => db_connect()->table('bookings')->where('id', $p['booking_id'])->get()->getRowArray()]);
    }

    /** Sandbox gateway buttons: sends a signed callback through the same path as a real webhook. */
    public function simulate(string $ref)
    {
        $p = $this->own($ref);
        $s = $this->request->getPost('result') === 'paid' ? 'paid' : 'failed';
        [$code, $msg] = (new PaymentService())->simulate($p, $s);

        return redirect()->to('/customer/payments/' . $ref)->with($code === 200 ? 'success' : 'error', "Gateway: {$msg}");
    }

    // ---- Gateway webhook: no session; trust comes only from the HMAC signature
    public function webhook()
    {
        [$code, $msg] = (new PaymentService())->handleCallback((string) $this->request->getBody(), $this->request->getHeaderLine('X-Signature'));

        return $this->response->setStatusCode($code)->setJSON(['message' => $msg]);
    }

    // ---- Admin / organizer
    public function adminIndex()
    {
        $ids = scoped_event_ids();
        $q   = db_connect()->table('payments p')->select('p.*, b.booking_code, b.status AS booking_status, e.event_name')
            ->join('bookings b', 'b.id = p.booking_id')->join('events e', 'e.id = b.event_id')->orderBy('p.id', 'DESC');
        if ($ids !== null) {
            $q->whereIn('e.id', $ids);
        }

        return view('admin/payments', ['payments' => $q->get()->getResultArray()]);
    }

    /** Manual confirmation (optional method in PRD §4.5). */
    public function verify(int $id)
    {
        $p = db_connect()->table('payments p')->select('p.*, b.event_id')->join('bookings b', 'b.id = p.booking_id')->where('p.id', $id)->get()->getRowArray();
        if (! $p || ! can_manage_event((int) $p['event_id'])) {
            return service('response')->setStatusCode(403)->setBody('403 Forbidden');
        }
        [$code, $msg] = (new PaymentService())->simulate($p, 'paid');
        log_activity('payment.manual', "Payment {$p['payment_reference']}: {$msg}");

        return redirect()->back()->with($code === 200 ? 'success' : 'error', $msg);
    }

    private function own(string $ref): array
    {
        $p = db_connect()->table('payments p')->select('p.*')->join('bookings b', 'b.id = p.booking_id')
            ->where('p.payment_reference', $ref)->where('b.user_id', user_id())->get()->getRowArray();
        if (! $p) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return $p;
    }
}
