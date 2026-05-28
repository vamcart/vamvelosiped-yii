<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "products_attributes".
 *
 * @property integer $products_attributes_id
 * @property integer $products_id
 * @property integer $options_id
 * @property integer $options_values_id
 * @property float $options_values_price
 * @property string $price_prefix
 * @property string $attributes_model
 * @property integer $attributes_stock
 * @property float $options_values_weight
 * @property string $weight_prefix
 * @property integer $sortorder
 *
 * @property ProductsOptions $option
 * @property ProductsOptionsValues $optionValue
 */
class ProductsAttributes extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'products_attributes';
    }

    public function getOption()
    {
        return $this->hasOne(ProductsOptions::className(), ['products_options_id' => 'options_id']);
    }

    public function getOptionValue()
    {
        return $this->hasOne(ProductsOptionsValues::className(), ['products_options_values_id' => 'options_values_id']);
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['products_id', 'options_id', 'options_values_id', 'options_values_price', 'price_prefix', 'options_values_weight', 'weight_prefix'], 'required'],
            [['products_id', 'options_id', 'options_values_id', 'attributes_stock', 'sortorder'], 'integer'],
            [['options_values_price', 'options_values_weight'], 'number'],
            [['price_prefix', 'weight_prefix'], 'string', 'max' => 1],
            [['attributes_model'], 'string', 'max' => 255],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'products_attributes_id' => 'Products Attributes ID',
            'products_id' => 'Products ID',
            'options_id' => 'Options ID',
            'options_values_id' => 'Options Values ID',
            'options_values_price' => 'Options Values Price',
            'price_prefix' => 'Price Prefix',
            'attributes_model' => 'Attributes Model',
            'attributes_stock' => 'Attributes Stock',
            'options_values_weight' => 'Options Values Weight',
            'weight_prefix' => 'Weight Prefix',
            'sortorder' => 'Sortorder',
        ];
    }
}
