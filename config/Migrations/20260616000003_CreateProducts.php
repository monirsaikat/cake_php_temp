<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateProducts extends BaseMigration
{
    public function up(): void
    {
        $table = $this->table('products');
        $table
            ->addColumn('name', 'string', ['limit' => 255, 'null' => false])
            ->addColumn('description', 'text', ['null' => true, 'default' => null])
            ->addColumn('category', 'string', ['limit' => 100, 'null' => true, 'default' => null])
            ->addColumn('brand', 'string', ['limit' => 100, 'null' => true, 'default' => null])
            ->addColumn('price', 'decimal', ['precision' => 10, 'scale' => 2, 'null' => false, 'default' => '0.00'])
            ->addColumn('sku', 'string', ['limit' => 50, 'null' => true, 'default' => null])
            ->addColumn('stock', 'integer', ['null' => false, 'default' => 0])
            ->addColumn('status', 'string', ['limit' => 20, 'null' => false, 'default' => 'draft'])
            ->addColumn('created', 'datetime', ['null' => true, 'default' => null])
            ->addColumn('modified', 'datetime', ['null' => true, 'default' => null])
            ->create();

        $now = date('Y-m-d H:i:s');
        $this->table('products')->insert([
            ['name' => 'Wireless Noise-Cancelling Headphones', 'description' => 'Premium over-ear headphones with 30h battery life.', 'category' => 'Electronics', 'brand' => 'Nexus', 'price' => 299.00, 'sku' => 'NX-0001', 'stock' => 45,  'status' => 'published', 'created' => $now, 'modified' => $now],
            ['name' => 'Classic Denim Jacket',                 'description' => 'Relaxed-fit jacket in organic cotton denim.',           'category' => 'Apparel',     'brand' => 'Nexus', 'price' => 89.00,  'sku' => 'NX-0002', 'stock' => 120, 'status' => 'published', 'created' => $now, 'modified' => $now],
            ['name' => 'Ceramic Coffee Mug Set',               'description' => 'Set of 4 hand-thrown mugs, dishwasher safe.',           'category' => 'Home & Living','brand' => 'Nexus', 'price' => 34.99,  'sku' => 'NX-0003', 'stock' => 200, 'status' => 'published', 'created' => $now, 'modified' => $now],
            ['name' => 'JavaScript: The Good Parts',           'description' => 'Essential guide to the best features of JavaScript.',   'category' => 'Books',       'brand' => "O'Reilly",'price' => 29.99,  'sku' => 'NX-0004', 'stock' => 78,  'status' => 'draft',     'created' => $now, 'modified' => $now],
            ['name' => 'Smart Watch Series 3',                  'description' => 'Always-on AMOLED display, GPS, 5ATM water-resistant.',  'category' => 'Electronics', 'brand' => 'Nexus', 'price' => 449.00, 'sku' => 'NX-0005', 'stock' => 23,  'status' => 'published', 'created' => $now, 'modified' => $now],
        ])->saveData();
    }

    public function down(): void
    {
        $this->table('products')->drop()->save();
    }
}
