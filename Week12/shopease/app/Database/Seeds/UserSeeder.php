<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        foreach ([['Admin Toko', 'admin', 'Admin123!'], ['Operator Toko', 'operator', 'Operator123!'], ['Customer Demo', 'customer', 'Customer123!']] as [$name, $role, $password]) {
            $email = $role . '@shopease.test';
            if ($this->db->table('users')->where('email', $email)->countAllResults() > 0) {
                continue; // aman dijalankan berulang kali
            }
            $this->db->table('users')->insert([
                'name' => $name, 'email' => $email, 'role' => $role,
                'password_hash' => password_hash($password, PASSWORD_DEFAULT), 'created_at' => date('Y-m-d H:i:s'),
            ]);
        }
    }
}
