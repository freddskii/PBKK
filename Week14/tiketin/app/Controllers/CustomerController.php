<?php

namespace App\Controllers;

use App\Services\BookingService;
use App\Services\TicketService;

class CustomerController extends BaseController
{
    public function index()
    {
        (new BookingService())->expireOverdue();
        $db = db_connect();

        return view('customer/dashboard', [
            'counts'   => $db->query("SELECT COUNT(*) AS total, ISNULL(SUM(CASE WHEN status = 'Pending' THEN 1 ELSE 0 END),0) AS pending, ISNULL(SUM(CASE WHEN status = 'Paid' THEN 1 ELSE 0 END),0) AS paid FROM bookings WHERE user_id = ?", [user_id()])->getRowArray(),
            'recent'   => $db->query('SELECT TOP 5 b.*, e.event_name FROM bookings b JOIN events e ON e.id = b.event_id WHERE b.user_id = ? ORDER BY b.id DESC', [user_id()])->getResultArray(),
            'upcoming' => (new TicketService())->query()->where('b.user_id', user_id())->where('b.status', 'Paid')->where('et.status', 'Valid')->where('e.event_date >=', date('Y-m-d'))->orderBy('e.event_date')->limit(5)->get()->getResultArray(),
        ]);
    }
}
