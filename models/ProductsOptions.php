<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "products_options".
 *
 * @property integer $products_options_id
 * @property integer $language_id
 * @property string $products_options_name
 * @property integer $products_options_length
 * @property integer $products_options_size
 * @property integer $products_options_rows
 * @property integer $products_options_type
 * @property integer $sortorder
 */
class ProductsOptions extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'products_options';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['products_options_id', 'language_id', 'products_options_type'], 'required'],
            [['products_options_id', 'language_id', 'products_options_length', 'products_options_size', 'products_options_rows', 'products_options_type', 'sortorder'], 'integer'],
            [['products_options_name'], 'string', 'max' => 255],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'products_options_id' => 'Products Options ID',
            'language_id' => 'Language ID',
            'products_options_name' => 'Products Options Name',
            'products_options_length' => 'Products Options Length',
            'products_options_size' => 'Products Options Size',
            'products_options_rows' => 'Products Options Rows',
            'products_options_type' => 'Products Options Type',
            'sortorder' => 'Sortorder',
        ];
    }
}
