<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "customers_basket_attributes".
 *
 * @property integer $customers_basket_attributes_id
 * @property integer $customers_id
 * @property string $products_id
 * @property integer $products_options_id
 * @property integer $products_options_value_id
 * @property string $products_options_value_text
 */
class CustomersBasketAttributes extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'customers_basket_attributes';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['customers_id', 'products_options_id', 'products_options_value_id'], 'required'],
            [['customers_id', 'products_options_id', 'products_options_value_id'], 'integer'],
            [['products_id', 'products_options_value_text'], 'string'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'customers_basket_attributes_id' => 'Customers Basket Attributes ID',
            'customers_id' => 'Customers ID',
            'products_id' => 'Products ID',
            'products_options_id' => 'Products Options ID',
            'products_options_value_id' => 'Products Options Value ID',
            'products_options_value_text' => 'Products Options Value Text',
        ];
    }
}
