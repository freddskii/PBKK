<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/** Data contoh untuk demonstrasi. Semua akun dan alamat bersifat fiktif. */
class ShopSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        if ($this->db->table('categories')->countAllResults() > 0) {
            return; // data toko sudah ada
        }

        $catalog = [
            'Elektronik' => [['Headset Nirkabel', 275000, 25], ['Mouse Wireless', 125000, 40], ['Keyboard Mekanikal', 450000, 15], ['Power Bank 10000 mAh', 189000, 30]],
            'Fashion'    => [['Kaos Polos Katun', 65000, 100], ['Jaket Hoodie', 210000, 35], ['Topi Baseball', 55000, 60], ['Sepatu Sneakers', 385000, 12]],
            'Rumah Tangga' => [['Botol Minum 750 ml', 79000, 50], ['Lampu Meja LED', 149000, 20], ['Rak Buku Mini', 230000, 8]],
            'Alat Tulis' => [['Buku Catatan A5', 28000, 200], ['Pulpen Gel Isi 12', 36000, 150]],
        ];

        foreach ($catalog as $category => $products) {
            $this->db->table('categories')->insert(['name' => $category, 'slug' => url_title($category, '-', true), 'description' => 'Produk ' . strtolower($category), 'created_at' => $now]);
            $categoryId = $this->db->insertID();

            foreach ($products as [$name, $price, $stock]) {
                $this->db->table('products')->insert([
                    'category_id' => $categoryId, 'name' => $name, 'slug' => url_title($name, '-', true),
                    'description' => $name . ' berkualitas untuk kebutuhan sehari-hari.',
                    'price' => $price, 'stock' => $stock, 'created_at' => $now,
                ]);
            }
        }
    }
}
