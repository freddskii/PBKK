<?php

namespace App\Controllers;

use App\Services\ReportService;

class DashboardController extends BaseController
{
    public function index()
    {
        if (user_role() === 'officer') {
            return redirect()->to('/admin/checkin');
        }

        return view('admin/dashboard', ['s' => (new ReportService())->stats(scoped_event_ids())]);
    }
}
