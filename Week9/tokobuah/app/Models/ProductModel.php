<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    public const DEFAULT_IMAGE = 'default.jpg';

    protected $table            = 'products';
    protected $primaryKey       = 'product_id';
    protected $useAutoIncrement = false;
    protected $allowedFields    = ['product_id', 'name', 'price', 'image', 'description'];

    /** Aturan validasi form produk. */
    public function rules(): array
    {
        return [
            'name'        => ['label' => 'Nama', 'rules' => 'required|max_length[255]'],
            'price'       => ['label' => 'Harga', 'rules' => 'required|is_natural|less_than_equal_to[2147483647]'],
            'description' => ['label' => 'Deskripsi', 'rules' => 'required'],
        ];
    }
}
