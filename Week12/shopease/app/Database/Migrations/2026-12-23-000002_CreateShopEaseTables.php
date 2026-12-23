<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateShopEaseTables extends Migration
{
    private const TABLES = [
        'categories' => "name VARCHAR(100) NOT NULL,
            slug VARCHAR(120) NOT NULL UNIQUE,
            description TEXT NULL,
            is_active TINYINT(1) NOT NULL DEFAULT 1,
            created_at DATETIME NULL",
        'products' => "category_id INT UNSIGNED NOT NULL,
            name VARCHAR(150) NOT NULL,
            slug VARCHAR(180) NOT NULL UNIQUE,
            description TEXT NULL,
            price DECIMAL(12,2) NOT NULL,
            stock INT UNSIGNED NOT NULL DEFAULT 0,
            image VARCHAR(255) NULL,
            status ENUM('active','inactive') NOT NULL DEFAULT 'active',
            created_at DATETIME NULL, updated_at DATETIME NULL,
            KEY (name),
            FOREIGN KEY (category_id) REFERENCES categories(id)",
        'carts' => "user_id INT UNSIGNED NOT NULL UNIQUE,
            created_at DATETIME NULL, updated_at DATETIME NULL,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE",
        'cart_items' => "cart_id INT UNSIGNED NOT NULL,
            product_id INT UNSIGNED NOT NULL,
            quantity INT UNSIGNED NOT NULL,
            created_at DATETIME NULL, updated_at DATETIME NULL,
            UNIQUE KEY (cart_id, product_id),
            FOREIGN KEY (cart_id) REFERENCES carts(id) ON DELETE CASCADE,
            FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE",
        'addresses' => "user_id INT UNSIGNED NOT NULL,
            recipient_name VARCHAR(100) NOT NULL,
            phone VARCHAR(30) NOT NULL,
            address VARCHAR(255) NOT NULL,
            city VARCHAR(100) NOT NULL,
            province VARCHAR(100) NOT NULL,
            postal_code VARCHAR(10) NOT NULL,
            is_default TINYINT(1) NOT NULL DEFAULT 0,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE",
        'orders' => "user_id INT UNSIGNED NOT NULL,
            address_id INT UNSIGNED NOT NULL,
            shipping_address TEXT NOT NULL,
            order_number VARCHAR(30) NOT NULL UNIQUE,
            order_date DATETIME NOT NULL,
            subtotal DECIMAL(14,2) NOT NULL,
            shipping_cost DECIMAL(12,2) NOT NULL,
            total DECIMAL(14,2) NOT NULL,
            order_status ENUM('pending_payment','waiting_verification','processing','shipped','completed','cancelled') NOT NULL DEFAULT 'pending_payment',
            notes VARCHAR(500) NULL,
            KEY (order_date), KEY (order_status),
            FOREIGN KEY (user_id) REFERENCES users(id),
            FOREIGN KEY (address_id) REFERENCES addresses(id)",
        'order_items' => "order_id INT UNSIGNED NOT NULL,
            product_id INT UNSIGNED NOT NULL,
            product_name VARCHAR(150) NOT NULL,
            price DECIMAL(12,2) NOT NULL,
            quantity INT UNSIGNED NOT NULL,
            subtotal DECIMAL(14,2) NOT NULL,
            FOREIGN KEY (order_id) REFERENCES orders(id),
            FOREIGN KEY (product_id) REFERENCES products(id)",
        'payments' => "order_id INT UNSIGNED NOT NULL UNIQUE,
            method VARCHAR(50) NOT NULL DEFAULT 'bank_transfer',
            amount DECIMAL(14,2) NOT NULL,
            proof_file VARCHAR(255) NULL,
            payment_status ENUM('unpaid','submitted','verified','rejected') NOT NULL DEFAULT 'unpaid',
            verified_by INT UNSIGNED NULL,
            verified_at DATETIME NULL,
            FOREIGN KEY (order_id) REFERENCES orders(id),
            FOREIGN KEY (verified_by) REFERENCES users(id)",
        'shipments' => "order_id INT UNSIGNED NOT NULL UNIQUE,
            courier VARCHAR(50) NOT NULL,
            tracking_number VARCHAR(80) NOT NULL,
            shipment_status ENUM('shipped','delivered') NOT NULL DEFAULT 'shipped',
            shipped_at DATETIME NULL,
            delivered_at DATETIME NULL,
            FOREIGN KEY (order_id) REFERENCES orders(id)",
        // BR-012: jejak perubahan status (waktu dan pelaku)
        'order_logs' => "order_id INT UNSIGNED NOT NULL,
            user_id INT UNSIGNED NOT NULL,
            order_status VARCHAR(30) NOT NULL,
            payment_status VARCHAR(20) NOT NULL,
            created_at DATETIME NOT NULL,
            FOREIGN KEY (order_id) REFERENCES orders(id),
            FOREIGN KEY (user_id) REFERENCES users(id)",
    ];

    public function up()
    {
        foreach (self::TABLES as $name => $columns) {
            $table = $this->db->prefixTable($name);
            $columns = preg_replace('/REFERENCES (\w+)/', 'REFERENCES ' . $this->db->DBPrefix . '$1', $columns);
            $this->db->query("CREATE TABLE IF NOT EXISTS {$table} (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, {$columns}) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        }
    }

    public function down()
    {
        foreach (array_reverse(array_keys(self::TABLES)) as $name) {
            $this->forge->dropTable($name, true);
        }
    }
}
