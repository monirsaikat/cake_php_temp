<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

class Order extends Entity
{
    protected array $_accessible = [
        'reference'          => true,
        'customer_name'      => true,
        'customer_initials'  => true,
        'status'             => true,
        'item_count'         => true,
        'total'              => true,
        'created'            => true,
    ];
}
