<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "products_attributes_download".
 *
 * @property integer $products_attributes_id
 * @property string $products_attributes_filename
 * @property integer $products_attributes_maxdays
 * @property integer $products_attributes_maxcount
 * @property integer $products_attributes_is_pin
 */
class ProductsAttributesDownload extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'products_attributes_download';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['products_attributes_id'], 'required'],
            [['products_attributes_id', 'products_attributes_maxdays', 'products_attributes_maxcount', 'products_attributes_is_pin'], 'integer'],
            [['products_attributes_filename'], 'string', 'max' => 255],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'products_attributes_id' => 'Products Attributes ID',
            'products_attributes_filename' => 'Products Attributes Filename',
            'products_attributes_maxdays' => 'Products Attributes Maxdays',
            'products_attributes_maxcount' => 'Products Attributes Maxcount',
            'products_attributes_is_pin' => 'Products Attributes Is Pin',
        ];
    }
}
