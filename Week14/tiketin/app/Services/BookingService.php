<?php

namespace App\Services;

/** Booking creation, stock reservation and expiry. All stock changes are atomic conditional UPDATEs. */
class BookingService
{
    /** @param array<int,int> $qty ticket_category_id => quantity */
    public function create(int $userId, int $eventId, array $qty, array $buyer, string $promoCode = ''): array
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

        // Discount is always recalculated here from the promo code: never taken from the form.
        $promo    = null;
        $discount = 0;
        if (trim($promoCode) !== '') {
            $q = $this->quotePromo($promoCode, $subtotal);
            if (! $q['ok']) {
                return ['ok' => false, 'error' => $q['error'], 'field' => 'promo_code'];
            }
            $promo    = $q['promo'];
            $discount = $q['discount'];
        }

        $fee   = $cfg->adminFee;
        $total = $subtotal + $fee - $discount; // Total = (price x qty) + admin fee - discount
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
            if ($promo) {
                // Atomic promo claim: succeeds only while the code is still usable and its quota is not used up
                $db->query('UPDATE promo_codes SET used_count = used_count + 1 WHERE id = ? AND is_active = 1 AND (quota IS NULL OR used_count < quota) AND valid_from <= ? AND valid_until >= ?', [$promo['id'], $now, $now]);
                if ($db->affectedRows() < 1) {
                    $db->transRollback();

                    return ['ok' => false, 'error' => "Promo code {$promo['code']} has just run out or is no longer valid.", 'field' => 'promo_code'];
                }
            }
            $db->table('bookings')->insert([
                'booking_code' => $code, 'user_id' => $userId, 'event_id' => $eventId,
                'booker_name' => $buyer['name'], 'booker_email' => $buyer['email'], 'booker_phone' => $buyer['phone'] ?: null,
                'attendee_names' => $buyer['attendees'] ?: null, 'booking_date' => $now,
                'subtotal' => $subtotal, 'admin_fee' => $fee, 'discount' => $discount, 'total_amount' => $total, // discount snapshot
                'promo_code_id' => $promo ? (int) $promo['id'] : null,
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
        log_activity('booking.create', "Booking {$code} total " . rupiah($total) . ($promo ? " (promo {$promo['code']} -" . rupiah($discount) . ')' : ''), $userId);

        return ['ok' => true, 'code' => $code];
    }

    /**
     * Validate a promo code against a ticket subtotal and compute its discount (server-side only).
     * The discount never exceeds the subtotal and never touches the admin fee.
     */
    public function quotePromo(string $code, int $subtotal): array
    {
        $code  = strtoupper(trim($code));
        $now   = date('Y-m-d H:i:s');
        $promo = $code === '' ? null : db_connect()->table('promo_codes')->where('code', $code)->get()->getRowArray();
        if (! $promo) {
            return ['ok' => false, 'error' => 'Promo code not found.', 'discount' => 0];
        }
        if (! (int) $promo['is_active']) {
            return ['ok' => false, 'error' => "Promo code {$code} is not active.", 'discount' => 0];
        }
        if ($now < $promo['valid_from']) {
            return ['ok' => false, 'error' => "Promo code {$code} is not valid yet.", 'discount' => 0];
        }
        if ($now > $promo['valid_until']) {
            return ['ok' => false, 'error' => "Promo code {$code} has expired.", 'discount' => 0];
        }
        if ($promo['quota'] !== null && (int) $promo['used_count'] >= (int) $promo['quota']) {
            return ['ok' => false, 'error' => "Promo code {$code} has been fully used.", 'discount' => 0];
        }
        if ($subtotal < (int) $promo['min_purchase']) {
            return ['ok' => false, 'error' => "Promo code {$code} needs a minimum purchase of " . rupiah($promo['min_purchase']) . '.', 'discount' => 0];
        }

        if ($promo['discount_type'] === 'percent') {
            $discount = (int) floor($subtotal * (float) $promo['discount_value'] / 100);
            if ($promo['max_discount'] !== null) {
                $discount = min($discount, (int) $promo['max_discount']);
            }
        } else {
            $discount = (int) $promo['discount_value'];
        }

        return ['ok' => true, 'promo' => $promo, 'discount' => max(0, min($discount, $subtotal))];
    }

    /** Ticket subtotal from DB prices (for the promo preview; the real checks happen in create()). */
    public function previewSubtotal(int $eventId, array $qty): int
    {
        $ids = array_keys(array_filter(array_map('intval', $qty), static fn ($q) => $q > 0));
        if (! $ids) {
            return 0;
        }
        $subtotal = 0;
        foreach (db_connect()->table('ticket_categories')->where('event_id', $eventId)->whereIn('id', $ids)->get()->getResultArray() as $tc) {
            $subtotal += (int) $tc['price'] * (int) $qty[$tc['id']];
        }

        return $subtotal;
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
            // give the promo usage back together with the stock
            $promoId = $db->table('bookings')->select('promo_code_id')->where('id', $bookingId)->get()->getRow()->promo_code_id ?? null;
            if ($promoId) {
                $db->query('UPDATE promo_codes SET used_count = used_count - 1 WHERE id = ? AND used_count > 0', [(int) $promoId]);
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
