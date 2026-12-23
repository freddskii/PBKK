<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;

class HomeController extends BaseController
{
    public function index(): string
    {
        return view('frontend/home', [
            'categories' => model(CategoryModel::class)->where('is_active', 1)->orderBy('name')->findAll(),
            'featured'   => model(ProductModel::class)->visible()->where('products.stock >', 0)->orderBy('products.id', 'DESC')->findAll(8),
        ]);
    }
}
