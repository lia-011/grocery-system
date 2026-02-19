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
        $this->setPrimaryKey('order_id');
        $this->setDisplayField('order_id');

        // 🔹 This association is required for contain()
        $this->belongsTo('Users', [
            'foreignKey' => 'user_id', // make sure your orders table has user_id column
            'joinType' => 'INNER',
        ]);

        $this->hasMany('OrderItems', [
            'foreignKey' => 'order_id',
        ]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('user_id')
            ->requirePresence('user_id', 'create')
            ->notEmptyString('user_id');

        $validator
            ->decimal('total_amount')
            ->requirePresence('total_amount', 'create')
            ->notEmptyString('total_amount');

        $validator
            ->dateTime('order_date')
            ->requirePresence('order_date', 'create')
            ->notEmptyDateTime('order_date');

        return $validator;
    }
}
