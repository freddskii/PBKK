<?php

namespace App\Controllers;

use App\Models\ProductModel;

class Page extends BaseController
{
    /** Pesan selamat datang berisi biodata; ganti dengan data Anda. */
    private const BIODATA = [
        'Nama'          => '(isi nama Anda)',
        'NRP'           => '(isi NRP Anda)',
        'Mata Kuliah'   => 'Pemrograman Berbasis Kerangka Kerja',
    ];

    public function index(): string
    {
        return view('site/home', ['biodata' => self::BIODATA, 'products' => model(ProductModel::class)->orderBy('name')->findAll()]);
    }

    public function about(): string
    {
        return view('site/about');
    }

    public function contact(): string
    {
        return view('site/contact');
    }
}
