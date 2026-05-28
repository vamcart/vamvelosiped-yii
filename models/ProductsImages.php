<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "products_images".
 *
 * @property integer $image_id
 * @property integer $products_id
 * @property integer $image_nr
 * @property string $image_name
 * @property string $image_description
 */
class ProductsImages extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'products_images';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['products_id', 'image_nr', 'image_name'], 'required'],
            [['products_id', 'image_nr'], 'integer'],
            [['image_description'], 'string'],
            [['image_name'], 'string', 'max' => 254],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'image_id' => 'Image ID',
            'products_id' => 'Products ID',
            'image_nr' => 'Image Nr',
            'image_name' => 'Image Name',
            'image_description' => 'Image Description',
        ];
    }
}
