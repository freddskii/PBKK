<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table         = 'orders';
    protected $allowedFields = ['order_status', 'notes'];

    public function withRelations(): self
    {
        return $this->select('orders.*, users.name AS customer_name, payments.payment_status')
            ->join('users', 'users.id = orders.user_id')
            ->join('payments', 'payments.order_id = orders.id');
    }

    /** Header pesanan beserta item, pembayaran, pengiriman, dan riwayat status. */
    public function detail(int $id): ?array
    {
        $order = $this->withRelations()->where('orders.id', $id)->first();
        if (! $order) {
            return null;
        }

        $order['items']    = $this->db->table('order_items')->where('order_id', $id)->get()->getResultArray();
        $order['payment']  = model(PaymentModel::class)->where('order_id', $id)->first();
        $order['shipment'] = $this->db->table('shipments')->where('order_id', $id)->get()->getRowArray();
        $order['logs']     = $this->db->table('order_logs l')->select('l.*, u.name AS actor')
            ->join('users u', 'u.id = l.user_id')->where('order_id', $id)->orderBy('l.id')->get()->getResultArray();

        return $order;
    }
}
