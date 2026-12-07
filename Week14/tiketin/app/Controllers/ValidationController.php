<?php

namespace App\Controllers;

use App\Services\TicketService;

/** QR validation / check-in for admin, organizer (own events) and officer (assigned events). */
class ValidationController extends BaseController
{
    public function index()
    {
        $ids = scoped_event_ids();
        $db  = db_connect();
        $ev  = $db->table('events')->select('id, event_name, event_date')->where('status', 'published')->orderBy('event_date');
        $hist = $db->table('check_ins ci')->select('ci.checkin_time, et.ticket_code, et.attendee_name, e.event_name, u.name AS officer')
            ->join('e_tickets et', 'et.id = ci.e_ticket_id')->join('booking_items bi', 'bi.id = et.booking_item_id')->join('bookings b', 'b.id = bi.booking_id')
            ->join('events e', 'e.id = b.event_id')->join('users u', 'u.id = ci.officer_id')->orderBy('ci.id', 'DESC')->limit(15);
        $recap = $db->table('e_tickets et')->select("e.event_name, COUNT(*) AS issued, SUM(CASE WHEN et.status = 'Used' THEN 1 ELSE 0 END) AS used", false)
            ->join('booking_items bi', 'bi.id = et.booking_item_id')->join('bookings b', 'b.id = bi.booking_id')->join('events e', 'e.id = b.event_id')->groupBy('e.event_name');
        if ($ids !== null) {
            $ev->whereIn('id', $ids);
            $hist->whereIn('e.id', $ids);
            $recap->whereIn('e.id', $ids);
        }

        return view('admin/checkin', ['events' => $ev->get()->getResultArray(), 'history' => $hist->get()->getResultArray(), 'recap' => $recap->get()->getResultArray()]);
    }

    public function scan()
    {
        $eventId = (int) $this->request->getPost('event_id');
        if (! can_checkin_event($eventId)) {
            $res = ['ok' => false, 'message' => 'REJECTED: you are not assigned to this event.'];
        } else {
            $res = (new TicketService())->checkin((string) $this->request->getPost('token'), $eventId, user_id());
        }

        return $this->response->setJSON($res + ['csrf' => csrf_hash()]); // CSRF token rotates on each request
    }
}
