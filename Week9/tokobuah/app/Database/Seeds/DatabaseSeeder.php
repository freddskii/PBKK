<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Akun demo lokal
        $this->db->table('user')->insert([
            'id' => uniqid(), 'name' => 'Administrator', 'email' => 'admin@tokobuah.test', 'username' => 'admin',
            'password' => password_hash('admin123', PASSWORD_DEFAULT),
        ]);

        foreach ([['Apel Malang', 28000], ['Jeruk Medan', 25000], ['Mangga Harum Manis', 32000], ['Pisang Cavendish', 22000], ['Semangka', 15000]] as [$name, $price]) {
            $this->db->table('products')->insert([
                'product_id' => uniqid('', true), 'name' => $name, 'price' => $price, 'description' => $name . ' segar, harga per kilogram.',
            ]);
        }
    }
}
