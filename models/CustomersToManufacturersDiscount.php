<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "customers_to_manufacturers_discount".
 *
 * @property integer $discount_id
 * @property integer $customers_id
 * @property integer $manufacturers_id
 * @property string $discount
 */
class CustomersToManufacturersDiscount extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'customers_to_manufacturers_discount';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['customers_id', 'manufacturers_id'], 'integer'],
            [['discount'], 'number'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'discount_id' => 'Discount ID',
            'customers_id' => 'Customers ID',
            'manufacturers_id' => 'Manufacturers ID',
            'discount' => 'Discount',
        ];
    }
}
