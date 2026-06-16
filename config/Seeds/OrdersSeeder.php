<?php
declare(strict_types=1);

use Migrations\AbstractSeed;

class OrdersSeeder extends AbstractSeed
{
    public function run(): void
    {
        $data = [
            [
                'reference'         => 'NX-7741',
                'customer_name'     => 'Amina Rahman',
                'customer_initials' => 'AM',
                'status'            => 'paid',
                'item_count'        => 3,
                'total'             => 248.00,
                'created'           => '2026-06-16 00:00:00',
            ],
            [
                'reference'         => 'NX-7740',
                'customer_name'     => 'Jamie Doyle',
                'customer_initials' => 'JD',
                'status'            => 'pending',
                'item_count'        => 1,
                'total'             => 89.50,
                'created'           => '2026-06-16 00:00:00',
            ],
            [
                'reference'         => 'NX-7739',
                'customer_name'     => 'Sofia Owens',
                'customer_initials' => 'SO',
                'status'            => 'paid',
                'item_count'        => 8,
                'total'             => 1320.00,
                'created'           => '2026-06-15 00:00:00',
            ],
            [
                'reference'         => 'NX-7738',
                'customer_name'     => 'Rohan Kapoor',
                'customer_initials' => 'RK',
                'status'            => 'refunded',
                'item_count'        => 2,
                'total'             => 54.00,
                'created'           => '2026-06-15 00:00:00',
            ],
            [
                'reference'         => 'NX-7737',
                'customer_name'     => 'Elena Vargas',
                'customer_initials' => 'EL',
                'status'            => 'shipped',
                'item_count'        => 5,
                'total'             => 412.75,
                'created'           => '2026-06-14 00:00:00',
            ],
            [
                'reference'         => 'NX-7736',
                'customer_name'     => 'Marcus Chen',
                'customer_initials' => 'MC',
                'status'            => 'paid',
                'item_count'        => 1,
                'total'             => 199.99,
                'created'           => '2026-06-14 00:00:00',
            ],
            [
                'reference'         => 'NX-7735',
                'customer_name'     => 'Priya Tandon',
                'customer_initials' => 'PT',
                'status'            => 'pending',
                'item_count'        => 4,
                'total'             => 760.20,
                'created'           => '2026-06-13 00:00:00',
            ],
        ];

        $this->table('orders')->insert($data)->saveData();
    }
}
