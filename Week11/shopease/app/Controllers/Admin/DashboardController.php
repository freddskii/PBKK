<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

/** Halaman contoh untuk memperlihatkan pembatasan role; fiturnya menyusul di Week 12. */
class DashboardController extends BaseController
{
    public function index(): string
    {
        return view('admin/dashboard', ['title' => 'Dashboard Admin']);
    }

    public function orders(): string
    {
        return view('admin/orders', ['title' => 'Pesanan']);
    }
}
