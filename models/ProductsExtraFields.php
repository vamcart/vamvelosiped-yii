<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "products_extra_fields".
 *
 * @property integer $products_extra_fields_id
 * @property string $products_extra_fields_name
 * @property integer $products_extra_fields_order
 * @property integer $products_extra_fields_status
 * @property integer $languages_id
 */
class ProductsExtraFields extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'products_extra_fields';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['products_extra_fields_name'], 'required'],
            [['products_extra_fields_order', 'products_extra_fields_status', 'languages_id'], 'integer'],
            [['products_extra_fields_name'], 'string', 'max' => 255],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'products_extra_fields_id' => 'Products Extra Fields ID',
            'products_extra_fields_name' => 'Products Extra Fields Name',
            'products_extra_fields_order' => 'Products Extra Fields Order',
            'products_extra_fields_status' => 'Products Extra Fields Status',
            'languages_id' => 'Languages ID',
        ];
    }
}
