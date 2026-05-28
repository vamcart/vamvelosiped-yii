<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "customers_status_orders_status".
 *
 * @property integer $customers_status_id
 * @property integer $orders_status_id
 */
class CustomersStatusOrdersStatus extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'customers_status_orders_status';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['customers_status_id', 'orders_status_id'], 'integer'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'customers_status_id' => 'Customers Status ID',
            'orders_status_id' => 'Orders Status ID',
        ];
    }
}
