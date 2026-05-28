<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "orders_products".
 *
 * @property integer $orders_products_id
 * @property integer $orders_id
 * @property integer $products_id
 * @property string $products_model
 * @property string $products_name
 * @property string $products_price
 * @property string $products_discount_made
 * @property string $products_shipping_time
 * @property string $final_price
 * @property string $products_tax
 * @property integer $products_quantity
 * @property integer $allow_tax
 */
class OrdersProducts extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'orders_products';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['orders_id', 'products_id', 'products_name', 'products_price', 'final_price', 'products_quantity'], 'required'],
            [['orders_id', 'products_id', 'products_quantity', 'allow_tax'], 'integer'],
            [['products_price', 'products_discount_made', 'final_price', 'products_tax'], 'number'],
            [['products_discount_made', 'final_price', 'products_tax'], 'default', 'value' => 0],
            [['allow_tax'], 'default', 'value' => 1],
            [['products_model', 'products_name', 'products_shipping_time'], 'string', 'max' => 255],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'orders_products_id' => 'Orders Products ID',
            'orders_id' => 'Orders ID',
            'products_id' => 'Products ID',
            'products_model' => 'Products Model',
            'products_name' => 'Products Name',
            'products_price' => 'Products Price',
            'products_discount_made' => 'Products Discount Made',
            'products_shipping_time' => 'Products Shipping Time',
            'final_price' => 'Final Price',
            'products_tax' => 'Products Tax',
            'products_quantity' => 'Products Quantity',
            'allow_tax' => 'Allow Tax',
        ];
    }
}
