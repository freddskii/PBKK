<?php

namespace App\Services;

use Dompdf\Dompdf;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

/** E-ticket issuing, QR code, PDF, email and atomic check-in. */
class TicketService
{
    /** Base query: one row per e-ticket with booking, event and category info. */
    public function query()
    {
        return db_connect()->table('e_tickets et')
            ->select('et.*, b.booking_code, b.status AS booking_status, b.user_id, e.id AS event_id, e.event_name, e.event_date, e.start_time, e.end_time, e.venue, e.address, tc.ticket_name')
            ->join('booking_items bi', 'bi.id = et.booking_item_id')
            ->join('bookings b', 'b.id = bi.booking_id')
            ->join('events e', 'e.id = b.event_id')
            ->join('ticket_categories tc', 'tc.id = bi.ticket_category_id');
    }

    /** FR-045..047: one e-ticket per purchased seat, each with a unique code and a random QR token. Idempotent per booking. */
    public function issue(int $bookingId): int
    {
        $db = db_connect();
        $b  = $db->table('bookings')->where('id', $bookingId)->get()->getRowArray();
        if (! $b || $this->query()->where('b.id', $bookingId)->countAllResults() > 0) {
            return 0;
        }
        $names = preg_split('/\R/', trim((string) $b['attendee_names']), -1, PREG_SPLIT_NO_EMPTY);
        $i     = 0;
        foreach ($db->table('booking_items')->where('booking_id', $bookingId)->get()->getResultArray() as $it) {
            for ($n = 0; $n < (int) $it['quantity']; $n++) {
                $db->table('e_tickets')->insert([
                    'booking_item_id' => $it['id'],
                    'ticket_code'     => 'TK-' . strtoupper(bin2hex(random_bytes(5))),
                    'attendee_name'   => trim($names[$i++] ?? '') ?: $b['booker_name'],
                    'attendee_email'  => $b['booker_email'],
                    'qr_token'        => bin2hex(random_bytes(24)), // 48 hex chars, unguessable, not the ticket number
                    'status'          => 'Valid',
                    'issued_at'       => date('Y-m-d H:i:s'),
                ]);
            }
        }

        return $i;
    }

    public function qr(string $token): string
    {
        return (new PngWriter())->write(new QrCode($token, size: 220, margin: 5))->getDataUri();
    }

    /** FR-049: PDF with every field required by the PRD (code, booking, attendee, event, date, venue, category, QR, status). */
    public function pdf(array $tickets): string
    {
        foreach ($tickets as &$t) {
            $t['qr'] = $this->qr($t['qr_token']);
        }
        $pdf = new Dompdf();
        $pdf->loadHtml(view('tickets/pdf', ['tickets' => $tickets]));
        $pdf->setPaper('A5', 'portrait');
        $pdf->render();

        return $pdf->output();
    }

    /** FR-050 (optional): only attempts to send when SMTP is configured in .env; never breaks the payment flow. */
    public function email(int $bookingId): void
    {
        if (! env('email.SMTPHost')) {
            return;
        }

        try {
            $tickets = $this->query()->where('b.id', $bookingId)->get()->getResultArray();
            if (! $tickets) {
                return;
            }
            $mail = service('email');
            $mail->setTo($tickets[0]['attendee_email']);
            $mail->setSubject('Your TIKETIN e-tickets - ' . $tickets[0]['event_name']);
            $mail->setMessage('Thank you! Your e-tickets are attached. Booking ' . $tickets[0]['booking_code']);
            $mail->attach($this->pdf($tickets), 'attachment', 'tickets-' . $tickets[0]['booking_code'] . '.pdf', 'application/pdf');
            $mail->send(false);
        } catch (\Throwable $e) {
            log_message('error', 'E-ticket email failed: ' . $e->getMessage());
        }
    }

    /** FR-052..059: validate a scanned token for the selected event. Check-in itself is one atomic conditional UPDATE. */
    public function checkin(string $token, int $eventId, int $officerId): array
    {
        $db = db_connect();
        $t  = $this->query()->where('et.qr_token', trim($token))->get()->getRowArray();
        if (! $t) {
            return ['ok' => false, 'message' => 'INVALID: ticket not found.'];
        }
        $info = ['code' => $t['ticket_code'], 'attendee' => $t['attendee_name'], 'event' => $t['event_name'], 'category' => $t['ticket_name']];
        if ((int) $t['event_id'] !== $eventId) {
            return ['ok' => false, 'message' => "REJECTED: ticket is for another event ({$t['event_name']}).", 'ticket' => $info];
        }
        if ($t['booking_status'] !== 'Paid') {
            return ['ok' => false, 'message' => 'REJECTED: booking is not paid.', 'ticket' => $info];
        }
        if ($t['status'] === 'Cancelled') {
            return ['ok' => false, 'message' => 'REJECTED: ticket was cancelled.', 'ticket' => $info];
        }
        if ($t['status'] === 'Used') {
            return ['ok' => false, 'message' => 'REJECTED: already used at ' . $this->usedAt((int) $t['id']) . '.', 'ticket' => $info];
        }

        $db->transBegin();

        try {
            $db->query("UPDATE e_tickets SET status = 'Used' WHERE id = ? AND status = 'Valid'", [$t['id']]);
            if ($db->affectedRows() < 1) { // another officer scanned it a split second earlier
                $db->transRollback();

                return ['ok' => false, 'message' => 'REJECTED: already used at ' . $this->usedAt((int) $t['id']) . '.', 'ticket' => $info];
            }
            $db->table('check_ins')->insert(['e_ticket_id' => $t['id'], 'officer_id' => $officerId, 'checkin_time' => date('Y-m-d H:i:s'), 'status' => 'success']);
            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();

            return ['ok' => false, 'message' => 'Error while checking in, please retry.', 'ticket' => $info];
        }
        log_activity('checkin', "Ticket {$t['ticket_code']} (event #{$eventId})", $officerId);

        return ['ok' => true, 'message' => 'VALID: check-in successful.', 'ticket' => $info + ['time' => date('H:i:s')]];
    }

    private function usedAt(int $ticketId): string
    {
        $r = db_connect()->table('check_ins')->where('e_ticket_id', $ticketId)->get()->getRowArray();

        return $r['checkin_time'] ?? 'earlier';
    }
}
