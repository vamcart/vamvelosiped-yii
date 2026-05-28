<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "products_to_categories".
 *
 * @property integer $products_id
 * @property integer $categories_id
 */
class ProductsToCategories extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'products_to_categories';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['products_id', 'categories_id'], 'required'],
            [['products_id', 'categories_id'], 'integer'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'products_id' => 'Products ID',
            'categories_id' => 'Categories ID',
        ];
    }
}
