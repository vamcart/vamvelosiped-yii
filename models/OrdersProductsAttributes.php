<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "orders_products_attributes".
 *
 * @property integer $orders_products_attributes_id
 * @property integer $orders_id
 * @property integer $orders_products_id
 * @property string $products_options
 * @property string $products_options_values
 * @property string $options_values_price
 * @property string $price_prefix
 * @property string $weight_prefix
 * @property string $options_values_weight
 * @property integer $options_values_id
 * @property integer $options_id
 */
class OrdersProductsAttributes extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'orders_products_attributes';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['orders_id', 'orders_products_id', 'products_options', 'products_options_values', 'options_values_price', 'price_prefix', 'weight_prefix', 'options_values_id', 'options_id'], 'required'],
            [['orders_id', 'orders_products_id', 'options_values_id', 'options_id'], 'integer'],
            [['options_values_price', 'options_values_weight'], 'number'],
            [['products_options', 'products_options_values'], 'string', 'max' => 255],
            [['price_prefix', 'weight_prefix'], 'string', 'max' => 1],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'orders_products_attributes_id' => 'Orders Products Attributes ID',
            'orders_id' => 'Orders ID',
            'orders_products_id' => 'Orders Products ID',
            'products_options' => 'Products Options',
            'products_options_values' => 'Products Options Values',
            'options_values_price' => 'Options Values Price',
            'price_prefix' => 'Price Prefix',
            'weight_prefix' => 'Weight Prefix',
            'options_values_weight' => 'Options Values Weight',
            'options_values_id' => 'Options Values ID',
            'options_id' => 'Options ID',
        ];
    }
}
