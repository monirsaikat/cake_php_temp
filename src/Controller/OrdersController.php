<?php
declare(strict_types=1);

namespace App\Controller;

class OrdersController extends AppController
{
    public function index(): void
    {
        $this->paginate = [
            'limit' => 10,
            'order' => ['Orders.id' => 'DESC'],
        ];

        $orders = $this->paginate($this->fetchTable('Orders'));
        $this->set(compact('orders'));
    }
}
