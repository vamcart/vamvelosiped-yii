<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "products_to_products_extra_fields".
 *
 * @property integer $products_id
 * @property integer $products_extra_fields_id
 * @property string $products_extra_fields_value
 */
class ProductsToProductsExtraFields extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'products_to_products_extra_fields';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['products_id', 'products_extra_fields_id'], 'required'],
            [['products_id', 'products_extra_fields_id'], 'integer'],
            [['products_extra_fields_value'], 'string', 'max' => 255],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'products_id' => 'Products ID',
            'products_extra_fields_id' => 'Products Extra Fields ID',
            'products_extra_fields_value' => 'Products Extra Fields Value',
        ];
    }
}
