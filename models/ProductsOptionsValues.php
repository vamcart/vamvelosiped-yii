<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "products_options_values".
 *
 * @property integer $products_options_values_id
 * @property integer $language_id
 * @property string $products_options_values_name
 * @property string $products_options_values_description
 * @property string $products_options_values_text
 * @property string $products_options_values_image
 * @property string $products_options_values_link
 */
class ProductsOptionsValues extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'products_options_values';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['products_options_values_id', 'language_id'], 'required'],
            [['products_options_values_id', 'language_id'], 'integer'],
            [['products_options_values_description'], 'string'],
            [['products_options_values_name', 'products_options_values_text', 'products_options_values_image', 'products_options_values_link'], 'string', 'max' => 255],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'products_options_values_id' => 'Products Options Values ID',
            'language_id' => 'Language ID',
            'products_options_values_name' => 'Products Options Values Name',
            'products_options_values_description' => 'Products Options Values Description',
            'products_options_values_text' => 'Products Options Values Text',
            'products_options_values_image' => 'Products Options Values Image',
            'products_options_values_link' => 'Products Options Values Link',
        ];
    }
}
