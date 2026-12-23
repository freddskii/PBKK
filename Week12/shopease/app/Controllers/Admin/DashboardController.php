<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class DashboardController extends BaseController
{
    /** Penjualan = pesanan dengan pembayaran terverifikasi dan tidak dibatalkan. */
    private function sales()
    {
        return db_connect()->table('orders o')
            ->join('payments p', 'p.order_id = o.id')
            ->where('p.payment_status', 'verified')
            ->where('o.order_status !=', 'cancelled');
    }

    public function index(): string
    {
        $db = db_connect();

        return view('admin/dashboard', [
            'stats' => [
                'Produk'    => $db->table('products')->countAllResults(),
                'Pelanggan' => $db->table('users')->where('role', 'customer')->countAllResults(),
                'Pesanan'   => $db->table('orders')->countAllResults(),
                'Penjualan' => rupiah($this->sales()->selectSum('o.total', 'total')->get()->getRow()->total),
            ],
            'statuses' => $db->table('orders')->select('order_status, COUNT(*) AS jumlah')->groupBy('order_status')->get()->getResultArray(),
            'lowStock' => $db->table('products')->where('status', 'active')->where('stock <=', 10)->orderBy('stock')->limit(5)->get()->getResultArray(),
        ]);
    }

    public function report(): string
    {
        $date = static fn ($value, string $default) => is_string($value) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $value) ? $value : $default;
        $from   = $date($this->request->getGet('from'), date('Y-m-01'));
        $to     = $date($this->request->getGet('to'), date('Y-m-d'));
        $status = (string) $this->request->getGet('status');

        $orders = db_connect()->table('orders o')
            ->select('o.*, u.name AS customer_name, p.payment_status')
            ->join('users u', 'u.id = o.user_id')
            ->join('payments p', 'p.order_id = o.id')
            ->where('o.order_date >=', $from . ' 00:00:00')
            ->where('o.order_date <=', $to . ' 23:59:59');
        if ($status !== '') {
            $orders->where('o.order_status', $status);
        }
        $orders = $orders->orderBy('o.order_date', 'DESC')->get()->getResultArray();

        $verified = array_filter($orders, static fn ($o) => $o['payment_status'] === 'verified' && $o['order_status'] !== 'cancelled');

        return view('admin/report', [
            'orders' => $orders,
            'sales'  => array_sum(array_column($verified, 'total')),
            'paid'   => count($verified),
            'from'   => $from,
            'to'     => $to,
            'status' => $status,
        ]);
    }
}
