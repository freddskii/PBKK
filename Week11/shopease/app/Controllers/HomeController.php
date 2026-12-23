<?php

namespace App\Controllers;

class HomeController extends BaseController
{
    public function index(): string
    {
        // Data contoh; pada Week 12 data ini berasal dari database
        $products = [];
        foreach ([
            ['Headset Nirkabel', 'Elektronik', 275000], ['Keyboard Mekanikal', 'Elektronik', 450000],
            ['Jaket Hoodie', 'Fashion', 210000], ['Sepatu Sneakers', 'Fashion', 385000],
            ['Lampu Meja LED', 'Rumah Tangga', 149000], ['Buku Catatan A5', 'Alat Tulis', 28000],
        ] as [$name, $category, $price]) {
            $products[] = ['name' => $name, 'category_name' => $category, 'price' => $price, 'image' => null];
        }

        return view('frontend/home', [
            'categories' => ['Elektronik', 'Fashion', 'Rumah Tangga', 'Alat Tulis'],
            'featured'   => $products,
        ]);
    }
}
