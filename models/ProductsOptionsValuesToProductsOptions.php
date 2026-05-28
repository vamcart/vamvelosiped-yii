<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "products_options_values_to_products_options".
 *
 * @property integer $products_options_values_to_products_options_id
 * @property integer $products_options_id
 * @property integer $products_options_values_id
 */
class ProductsOptionsValuesToProductsOptions extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'products_options_values_to_products_options';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['products_options_id', 'products_options_values_id'], 'required'],
            [['products_options_id', 'products_options_values_id'], 'integer'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'products_options_values_to_products_options_id' => 'Products Options Values To Products Options ID',
            'products_options_id' => 'Products Options ID',
            'products_options_values_id' => 'Products Options Values ID',
        ];
    }
}
