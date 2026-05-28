<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "products_vpe".
 *
 * @property integer $products_vpe_id
 * @property integer $language_id
 * @property string $products_vpe_name
 */
class ProductsVpe extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'products_vpe';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['products_vpe_id', 'language_id'], 'integer'],
            [['products_vpe_name'], 'string', 'max' => 255],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'products_vpe_id' => 'Products Vpe ID',
            'language_id' => 'Language ID',
            'products_vpe_name' => 'Products Vpe Name',
        ];
    }
}
