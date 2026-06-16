<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

class OrdersTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('orders');
        $this->setDisplayField('reference');
        $this->setPrimaryKey('id');
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->scalar('reference')
            ->maxLength('reference', 20)
            ->notEmptyString('reference');

        $validator
            ->scalar('customer_name')
            ->maxLength('customer_name', 100)
            ->notEmptyString('customer_name');

        $validator
            ->scalar('customer_initials')
            ->maxLength('customer_initials', 5)
            ->notEmptyString('customer_initials');

        $validator
            ->scalar('status')
            ->inList('status', ['paid', 'pending', 'shipped', 'refunded'])
            ->notEmptyString('status');

        $validator
            ->integer('item_count')
            ->notEmptyString('item_count');

        $validator
            ->decimal('total')
            ->notEmptyString('total');

        return $validator;
    }
}
