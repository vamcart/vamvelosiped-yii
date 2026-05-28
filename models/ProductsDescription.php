<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "products_description".
 *
 * @property integer $products_id
 * @property integer $language_id
 * @property string $products_name
 * @property string $products_description
 * @property string $products_short_description
 * @property string $products_keywords
 * @property string $products_meta_title
 * @property string $products_meta_description
 * @property string $products_meta_keywords
 * @property string $products_url
 * @property integer $products_viewed
 */
class ProductsDescription extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'products_description';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['language_id'], 'required'],
            [['language_id', 'products_viewed'], 'integer'],
            [['products_description', 'products_short_description', 'products_meta_title', 'products_meta_description', 'products_meta_keywords'], 'string'],
            [['products_name', 'products_keywords', 'products_url'], 'string', 'max' => 255],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'products_id' => 'Products ID',
            'language_id' => 'Language ID',
            'products_name' => 'Products Name',
            'products_description' => 'Products Description',
            'products_short_description' => 'Products Short Description',
            'products_keywords' => 'Products Keywords',
            'products_meta_title' => 'Products Meta Title',
            'products_meta_description' => 'Products Meta Description',
            'products_meta_keywords' => 'Products Meta Keywords',
            'products_url' => 'Products Url',
            'products_viewed' => 'Products Viewed',
        ];
    }
}
