<?php

namespace App\Services;

/** Payment attempts + gateway callback processing (signature, amount check, idempotency, ticket issuing). */
class PaymentService
{
    public const METHODS = ['Virtual Account', 'QRIS', 'E-Wallet', 'Bank Transfer'];

    public function sign(string $raw): string
    {
        return hash_hmac('sha256', $raw, config('Tiketin')->webhookSecret);
    }

    /** FR-037: a booking may have several payment attempts. */
    public function create(array $booking, string $method): ?array
    {
        if ($booking['status'] !== 'Pending' || $booking['expired_at'] < date('Y-m-d H:i:s') || ! in_array($method, self::METHODS, true)) {
            return null;
        }
        $db  = db_connect();
        $ref = 'PAY-' . strtoupper(bin2hex(random_bytes(6)));
        $db->table('payments')->insert([
            'booking_id' => $booking['id'], 'payment_reference' => $ref, 'payment_method' => $method,
            'amount' => $booking['total_amount'], 'payment_status' => 'Pending', 'created_at' => date('Y-m-d H:i:s'),
        ]);

        return $db->table('payments')->where('payment_reference', $ref)->get()->getRowArray();
    }

    /** Sandbox gateway / manual confirmation: build a callback and push it through the same verified path. */
    public function simulate(array $payment, string $status): array
    {
        $raw = json_encode([
            'gateway_event_id'  => 'EVT-' . bin2hex(random_bytes(8)),
            'payment_reference' => $payment['payment_reference'],
            'amount'            => (int) $payment['amount'],
            'status'            => $status, // paid | failed | expired
        ]);

        return $this->handleCallback($raw, $this->sign($raw));
    }

    /** @return array{0:int,1:string} HTTP status + message */
    public function handleCallback(string $raw, string $signature): array
    {
        $db    = db_connect();
        $now   = date('Y-m-d H:i:s');
        $valid = $signature !== '' && hash_equals($this->sign($raw), $signature);
        $d     = json_decode($raw, true);
        $d     = is_array($d) ? $d : [];

        $eventId = isset($d['gateway_event_id']) ? substr((string) $d['gateway_event_id'], 0, 60) : null;
        $payment = isset($d['payment_reference'])
            ? $db->table('payments')->where('payment_reference', (string) $d['payment_reference'])->get()->getRowArray() : null;

        // Replay / duplicate protection (also enforced by the unique index on payment_logs)
        if ($valid && $eventId && $db->table('payment_logs')->where('gateway_event_id', $eventId)->where('signature_valid', 1)->countAllResults() > 0) {
            return [200, 'Duplicate event ignored'];
        }
        try {
            $db->table('payment_logs')->insert([
                'payment_id' => $payment['id'] ?? null, 'gateway_event_id' => $eventId, 'payload' => $raw,
                'signature_valid' => $valid ? 1 : 0, 'processed_at' => $now,
            ]);
        } catch (\Throwable $e) {
            return [200, 'Duplicate event ignored']; // lost a race against the unique index
        }

        if (! $valid) {
            return [401, 'Invalid signature'];
        }
        if (! $payment) {
            return [404, 'Unknown payment reference'];
        }
        if ((int) ($d['amount'] ?? -1) !== (int) $payment['amount']) {
            return [422, 'Amount mismatch'];
        }
        $status = (string) ($d['status'] ?? '');
        if (! in_array($status, ['paid', 'failed', 'expired'], true)) {
            return [422, 'Unknown status'];
        }

        if ($status !== 'paid') { // FR-043: failed/expired attempt; the booking stays Pending until its own deadline
            $db->query("UPDATE payments SET payment_status = ? WHERE id = ? AND payment_status = 'Pending'", [$status === 'failed' ? 'Failed' : 'Expired', $payment['id']]);

            return [200, 'Payment marked ' . $status];
        }

        $bid = (int) $payment['booking_id'];
        $db->transBegin();

        try {
            $db->query("UPDATE payments SET payment_status = 'Paid', paid_at = ? WHERE id = ? AND payment_status IN ('Pending','Expired')", [$now, $payment['id']]);
            if ($db->affectedRows() < 1) { // already Paid/Failed -> idempotent no-op, never issue tickets twice
                $db->transRollback();

                return [200, 'Payment already processed'];
            }
            $db->query("UPDATE bookings SET status = 'Paid' WHERE id = ? AND status = 'Pending'", [$bid]);
            if ($db->affectedRows() < 1) { // paid after the booking expired/was cancelled: keep the record, issue nothing
                $db->transCommit();
                log_activity('payment.late', "Payment {$payment['payment_reference']} received for non-pending booking #{$bid}: refund needed");

                return [409, 'Booking is no longer pending (refund needed)'];
            }
            foreach ($db->table('booking_items')->where('booking_id', $bid)->get()->getResultArray() as $it) {
                // reserved -> sold
                $db->query('UPDATE ticket_categories SET reserved_qty = reserved_qty - ?, sold_qty = sold_qty + ? WHERE id = ? AND reserved_qty >= ?', [$it['quantity'], $it['quantity'], $it['ticket_category_id'], $it['quantity']]);
            }
            $db->query("UPDATE payments SET payment_status = 'Expired' WHERE booking_id = ? AND id <> ? AND payment_status = 'Pending'", [$bid, $payment['id']]);
            (new TicketService())->issue($bid);
            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Callback processing failed: ' . $e->getMessage());

            return [500, 'Processing error'];
        }
        log_activity('payment.paid', "Payment {$payment['payment_reference']} -> booking #{$bid} Paid");
        (new TicketService())->email($bid);

        return [200, 'Paid, tickets issued'];
    }
}
