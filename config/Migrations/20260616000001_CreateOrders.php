<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateOrders extends BaseMigration
{
    public function up(): void
    {
        $table = $this->table('orders');
        $table
            ->addColumn('reference', 'string', ['limit' => 20, 'null' => false])
            ->addColumn('customer_name', 'string', ['limit' => 100, 'null' => false])
            ->addColumn('customer_initials', 'string', ['limit' => 5, 'null' => false])
            ->addColumn('status', 'string', ['limit' => 20, 'null' => false])
            ->addColumn('item_count', 'integer', ['null' => false, 'default' => 1])
            ->addColumn('total', 'decimal', ['precision' => 10, 'scale' => 2, 'null' => false])
            ->addColumn('created', 'datetime', ['null' => true, 'default' => null])
            ->create();
    }

    public function down(): void
    {
        $this->table('orders')->drop()->save();
    }
}
