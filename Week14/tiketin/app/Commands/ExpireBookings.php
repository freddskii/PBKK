<?php

namespace App\Commands;

use App\Services\BookingService;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

/** php spark tiketin:expire  - schedule it every minute (Windows Task Scheduler / cron). Pages also expire lazily. */
class ExpireBookings extends BaseCommand
{
    protected $group       = 'TIKETIN';
    protected $name        = 'tiketin:expire';
    protected $description = 'Expire overdue Pending bookings and release their reserved stock.';

    public function run(array $params)
    {
        helper('tiketin');
        CLI::write('Expired bookings: ' . (new BookingService())->expireOverdue());
    }
}
