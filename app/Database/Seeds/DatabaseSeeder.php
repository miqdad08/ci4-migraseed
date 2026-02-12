<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Categories
        $categories = [
            ['name' => 'Elektronik', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['name' => 'Pakaian',    'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['name' => 'Makanan',    'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
        ];
        $this->db->table('categories')->insertBatch($categories);

        // Products
        $products = [
            ['category_id' => 1, 'name' => 'Laptop',     'price' => 7500000, 'stock' => 10, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['category_id' => 1, 'name' => 'Smartphone', 'price' => 3500000, 'stock' => 20, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['category_id' => 2, 'name' => 'Kaos',       'price' => 100000,  'stock' => 50, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['category_id' => 3, 'name' => 'Roti',       'price' => 15000,   'stock' => 100,'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
        ];
        $this->db->table('products')->insertBatch($products);

        // Customers
        $customers = [
            ['name' => 'John Doe', 'email' => 'john@example.com', 'phone' => '08123456789', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['name' => 'Jane Smith', 'email' => 'jane@example.com', 'phone' => '08129876543', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
        ];
        $this->db->table('customers')->insertBatch($customers);

        // Orders
        $orders = [
            ['customer_id' => 1, 'order_date' => date('Y-m-d H:i:s'), 'total' => 7500000, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['customer_id' => 2, 'order_date' => date('Y-m-d H:i:s'), 'total' => 3650000, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
        ];
        $this->db->table('orders')->insertBatch($orders);

        // Order Items
        $orderItems = [
            ['order_id' => 1, 'product_id' => 1, 'quantity' => 1, 'price' => 7500000, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['order_id' => 2, 'product_id' => 2, 'quantity' => 1, 'price' => 3500000, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['order_id' => 2, 'product_id' => 3, 'quantity' => 2, 'price' => 100000,  'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
        ];
        $this->db->table('order_items')->insertBatch($orderItems);
    }
}