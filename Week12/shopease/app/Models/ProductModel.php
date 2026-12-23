<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table         = 'products';
    protected $allowedFields = ['category_id', 'name', 'slug', 'description', 'price', 'stock', 'image', 'status'];
    protected $useTimestamps = true;

    /** BR-002: hanya produk aktif pada kategori aktif yang tampil dan bisa dibeli. */
    public function visible(): self
    {
        return $this->select('products.*, categories.name AS category_name')
            ->join('categories', 'categories.id = products.category_id')
            ->where('products.status', 'active')
            ->where('categories.is_active', 1);
    }

    public function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = url_title($name, '-', true) ?: 'produk';
        $slug = $base;

        for ($i = 2; $this->where('slug', $slug)->where('id !=', $ignoreId ?? 0)->first(); $i++) {
            $slug = $base . '-' . $i;
        }

        return $slug;
    }
}
