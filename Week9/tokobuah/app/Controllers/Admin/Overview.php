<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProductModel;

class Overview extends BaseController
{
    public function index(): string
    {
        return view('admin/overview', ['totalProducts' => model(ProductModel::class)->countAllResults()]);
    }
}
