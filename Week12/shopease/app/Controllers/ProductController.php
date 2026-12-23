<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class ProductController extends BaseController
{
    private const SORTS = [
        'newest'     => ['products.id', 'DESC'],
        'price_asc'  => ['products.price', 'ASC'],
        'price_desc' => ['products.price', 'DESC'],
        'name'       => ['products.name', 'ASC'],
    ];

    public function index(): string
    {
        $q        = trim((string) $this->request->getGet('q'));
        $category = (string) $this->request->getGet('category');
        $sort     = (string) $this->request->getGet('sort');
        $sort     = isset(self::SORTS[$sort]) ? $sort : 'newest';

        $products = model(ProductModel::class)->visible();
        if ($q !== '') {
            $products->like('products.name', $q);
        }
        if ($category !== '') {
            $products->where('categories.slug', $category);
        }

        return view('frontend/catalog', [
            'products'   => $products->orderBy(...self::SORTS[$sort])->paginate(8),
            'pager'      => $products->pager,
            'categories' => model(CategoryModel::class)->where('is_active', 1)->orderBy('name')->findAll(),
            'q'          => $q,
            'category'   => $category,
            'sort'       => $sort,
        ]);
    }

    public function show(string $slug): string
    {
        $product = model(ProductModel::class)->visible()->where('products.slug', $slug)->first()
            ?? throw PageNotFoundException::forPageNotFound();

        return view('frontend/product', ['product' => $product]);
    }
}
