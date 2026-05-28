<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "products_specifications".
 *
 * @property integer $products_specification_id
 * @property integer $products_id
 * @property integer $specifications_id
 * @property integer $language_id
 * @property string $specification
 */
class ProductsSpecifications extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'products_specifications';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['products_id', 'specifications_id', 'language_id'], 'integer'],
            [['specification'], 'string', 'max' => 255],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'products_specification_id' => 'Products Specification ID',
            'products_id' => 'Products ID',
            'specifications_id' => 'Specifications ID',
            'language_id' => 'Language ID',
            'specification' => 'Specification',
        ];
    }
}
