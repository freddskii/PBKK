<?php

namespace App\Services;

/** Booking creation, stock reservation and expiry. All stock changes are atomic conditional UPDATEs. */
class BookingService
{
    /** @param array<int,int> $qty ticket_category_id => quantity */
    public function create(int $userId, int $eventId, array $qty, array $buyer): array
    {
        $db  = db_connect();
        $cfg = config('Tiketin');
        $now = date('Y-m-d H:i:s');
        $this->expireOverdue();

        $event = $db->table('events')->where('id', $eventId)->where('status', 'published')->get()->getRowArray();
        if (! $event) {
            return ['ok' => false, 'error' => 'Event is not available.'];
        }

        $items = [];
        $subtotal = 0;
        foreach ($qty as $tcId => $q) {
            $q = (int) $q;
            if ($q === 0) {
                continue;
            }
            $tc = $db->table('ticket_categories')->where('id', (int) $tcId)->where('event_id', $eventId)->get()->getRowArray();
            if ($q < 0 || ! $tc || $tc['status'] !== 'active') {
                return ['ok' => false, 'error' => 'Invalid ticket selection.'];
            }
            if ($now < $tc['sale_start'] || $now > $tc['sale_end']) {
                return ['ok' => false, 'error' => "{$tc['ticket_name']} is not on sale right now."];
            }
            if ($q > (int) $tc['max_per_order']) {
                return ['ok' => false, 'error' => "Maximum {$tc['max_per_order']} {$tc['ticket_name']} tickets per order."];
            }
            $avail = (int) $tc['quota'] - (int) $tc['reserved_qty'] - (int) $tc['sold_qty'];
            if ($q > $avail) {
                return ['ok' => false, 'error' => "Only {$avail} {$tc['ticket_name']} ticket(s) left."];
            }
            $items[]  = ['id' => (int) $tc['id'], 'qty' => $q, 'price' => (int) $tc['price'], 'name' => $tc['ticket_name']];
            $subtotal += (int) $tc['price'] * $q;
        }
        if (! $items) {
            return ['ok' => false, 'error' => 'Select at least one ticket.'];
        }

        $fee   = $cfg->adminFee;
        $total = $subtotal + $fee - 0; // Total = (price x qty) + admin fee - discount
        $code  = 'TKT-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));

        $db->transBegin();

        try {
            foreach ($items as $it) {
                // Atomic reservation: succeeds only while Available = quota - reserved - sold >= qty
                $db->query('UPDATE ticket_categories SET reserved_qty = reserved_qty + ? WHERE id = ? AND quota - reserved_qty - sold_qty >= ?', [$it['qty'], $it['id'], $it['qty']]);
                if ($db->affectedRows() < 1) {
                    $db->transRollback();

                    return ['ok' => false, 'error' => "{$it['name']} just sold out or not enough stock left."];
                }
            }
            $db->table('bookings')->insert([
                'booking_code' => $code, 'user_id' => $userId, 'event_id' => $eventId,
                'booker_name' => $buyer['name'], 'booker_email' => $buyer['email'], 'booker_phone' => $buyer['phone'] ?: null,
                'attendee_names' => $buyer['attendees'] ?: null, 'booking_date' => $now,
                'subtotal' => $subtotal, 'admin_fee' => $fee, 'discount' => 0, 'total_amount' => $total,
                'status' => 'Pending', 'expired_at' => date('Y-m-d H:i:s', time() + $cfg->paymentMinutes * 60),
            ]);
            // (look the row up by its unique code: SCOPE_IDENTITY() is unreliable across separate SQL Server batches)
            $bookingId = (int) $db->table('bookings')->select('id')->where('booking_code', $code)->get()->getRow()->id;
            foreach ($items as $it) {
                $db->table('booking_items')->insert([
                    'booking_id' => $bookingId, 'ticket_category_id' => $it['id'], 'quantity' => $it['qty'],
                    'unit_price' => $it['price'], 'subtotal' => $it['price'] * $it['qty'], // price snapshot
                ]);
            }
            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Booking failed: ' . $e->getMessage());

            return ['ok' => false, 'error' => 'Could not create booking, please try again.'];
        }
        log_activity('booking.create', "Booking {$code} total " . rupiah($total), $userId);

        return ['ok' => true, 'code' => $code];
    }

    /** FR-034: expire Pending bookings past their deadline and release stock. Called lazily + by `php spark tiketin:expire`. */
    public function expireOverdue(): int
    {
        $db   = db_connect();
        $rows = $db->query("SELECT id FROM bookings WHERE status = 'Pending' AND expired_at < ?", [date('Y-m-d H:i:s')])->getResultArray();
        $n    = 0;
        foreach ($rows as $r) {
            $n += $this->release((int) $r['id'], 'Expired') ? 1 : 0;
        }

        return $n;
    }

    /** Move a Pending booking to Expired/Cancelled and give the reserved stock back (only once). */
    public function release(int $bookingId, string $newStatus): bool
    {
        $db = db_connect();
        $db->transBegin();

        try {
            $db->query("UPDATE bookings SET status = ? WHERE id = ? AND status = 'Pending'", [$newStatus, $bookingId]);
            if ($db->affectedRows() < 1) {
                $db->transRollback();

                return false;
            }
            foreach ($db->table('booking_items')->where('booking_id', $bookingId)->get()->getResultArray() as $it) {
                $db->query('UPDATE ticket_categories SET reserved_qty = reserved_qty - ? WHERE id = ? AND reserved_qty >= ?', [$it['quantity'], $it['ticket_category_id'], $it['quantity']]);
            }
            $db->query("UPDATE payments SET payment_status = 'Expired' WHERE booking_id = ? AND payment_status = 'Pending'", [$bookingId]);
            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Release failed: ' . $e->getMessage());

            return false;
        }

        return true;
    }
}
