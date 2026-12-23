<?php

namespace App\Controllers;

use App\Libraries\OrderService;
use App\Libraries\ShopException;
use App\Models\AddressModel;
use App\Models\CartModel;

class CheckoutController extends BaseController
{
    public function index()
    {
        $userId = (int) session('user_id');
        $items  = model(CartModel::class)->items($userId);
        if ($items === []) {
            return redirect()->to('/cart')->with('error', 'Keranjang kosong.');
        }

        return view('frontend/checkout', [
            'items'     => $items,
            'addresses' => model(AddressModel::class)->where('user_id', $userId)->orderBy('is_default', 'DESC')->findAll(),
            'shipping'  => config('Shop')->shippingCost,
        ]);
    }

    public function storeAddress()
    {
        $rules = [
            'recipient_name' => ['label' => 'Nama penerima', 'rules' => 'required|max_length[100]'],
            'phone'          => ['label' => 'Telepon', 'rules' => 'required|regex_match[/^[0-9+\- ]{8,20}$/]'],
            'address'        => ['label' => 'Alamat', 'rules' => 'required|max_length[255]'],
            'city'           => ['label' => 'Kota', 'rules' => 'required|max_length[100]'],
            'province'       => ['label' => 'Provinsi', 'rules' => 'required|max_length[100]'],
            'postal_code'    => ['label' => 'Kode pos', 'rules' => 'required|regex_match[/^\d{5}$/]'],
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userId    = (int) session('user_id');
        $addresses = model(AddressModel::class);
        $default   = $this->request->getPost('is_default') || ! $addresses->where('user_id', $userId)->first();
        if ($default) {
            $addresses->where('user_id', $userId)->set('is_default', 0)->update();
        }
        $addresses->insert($this->validator->getValidated() + ['user_id' => $userId, 'is_default' => (int) $default]);

        return redirect()->to('/checkout')->with('success', 'Alamat disimpan.');
    }

    public function store()
    {
        try {
            $orderId = (new OrderService())->checkout(
                (int) session('user_id'),
                (int) $this->request->getPost('address_id'),
                mb_substr(trim((string) $this->request->getPost('notes')), 0, 500) ?: null,
            );
        } catch (ShopException $e) {
            return redirect()->to('/cart')->with('error', $e->getMessage());
        }

        return redirect()->to('/orders/' . $orderId)->with('success', 'Pesanan dibuat. Silakan lakukan pembayaran.');
    }
}
