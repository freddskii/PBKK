<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTokobuahTables extends Migration
{
    public function up()
    {
        $this->db->query("CREATE TABLE products (
            product_id VARCHAR(64) NOT NULL PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            price INT NOT NULL,
            image VARCHAR(255) NOT NULL DEFAULT 'default.jpg',
            description TEXT NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        $this->db->query('CREATE TABLE user (
            id VARCHAR(32) NOT NULL PRIMARY KEY,
            name VARCHAR(32) NOT NULL,
            email VARCHAR(64) NOT NULL UNIQUE,
            username VARCHAR(64) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            avatar VARCHAR(64) DEFAULT NULL,
            created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
            last_login TIMESTAMP NULL DEFAULT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
    }

    public function down()
    {
        $this->forge->dropTable('products', true);
        $this->forge->dropTable('user', true);
    }
}
