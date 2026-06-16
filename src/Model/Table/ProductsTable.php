<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

class ProductsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('products');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');
        $this->addBehavior('Timestamp');
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->scalar('name')
            ->maxLength('name', 255)
            ->notEmptyString('name', 'Product name is required.');

        $validator
            ->scalar('category')
            ->allowEmptyString('category');

        $validator
            ->scalar('brand')
            ->allowEmptyString('brand');

        $validator
            ->decimal('price')
            ->greaterThanOrEqual('price', 0)
            ->notEmptyString('price', 'Price is required.');

        $validator
            ->scalar('sku')
            ->allowEmptyString('sku');

        $validator
            ->integer('stock')
            ->greaterThanOrEqual('stock', 0)
            ->allowEmptyString('stock');

        $validator
            ->inList('status', ['published', 'draft', 'archived'])
            ->notEmptyString('status');

        return $validator;
    }
}
