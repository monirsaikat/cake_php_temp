<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

class Product extends Entity
{
    protected array $_accessible = [
        'name'        => true,
        'description' => true,
        'category'    => true,
        'brand'       => true,
        'price'       => true,
        'sku'         => true,
        'stock'       => true,
        'status'      => true,
        'created'     => true,
        'modified'    => true,
    ];
}
