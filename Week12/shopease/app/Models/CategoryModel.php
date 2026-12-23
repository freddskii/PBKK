<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table         = 'categories';
    protected $allowedFields = ['name', 'slug', 'description', 'is_active'];
    protected $useTimestamps = true;
    protected $updatedField  = '';

    public function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = url_title($name, '-', true) ?: 'kategori';
        $slug = $base;

        for ($i = 2; $this->where('slug', $slug)->where('id !=', $ignoreId ?? 0)->first(); $i++) {
            $slug = $base . '-' . $i;
        }

        return $slug;
    }
}
