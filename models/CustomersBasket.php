<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "customers_basket".
 *
 * @property integer $customers_basket_id
 * @property integer $customers_id
 * @property string $products_id
 * @property integer $customers_basket_quantity
 * @property string $final_price
 * @property string $customers_basket_date_added
 * @property string $customers_basket_timestamp_added
 */
class CustomersBasket extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'customers_basket';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['customers_id', 'customers_basket_quantity', 'final_price'], 'required'],
            [['customers_id', 'customers_basket_quantity'], 'integer'],
            [['products_id'], 'string'],
            [['final_price'], 'number'],
            [['customers_basket_timestamp_added'], 'safe'],
            [['customers_basket_date_added'], 'string', 'max' => 8],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'customers_basket_id' => 'Customers Basket ID',
            'customers_id' => 'Customers ID',
            'products_id' => 'Products ID',
            'customers_basket_quantity' => 'Customers Basket Quantity',
            'final_price' => 'Final Price',
            'customers_basket_date_added' => 'Customers Basket Date Added',
            'customers_basket_timestamp_added' => 'Customers Basket Timestamp Added',
        ];
    }
}
