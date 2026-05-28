<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "products_xsell".
 *
 * @property integer $ID
 * @property integer $products_id
 * @property integer $products_xsell_grp_name_id
 * @property integer $xsell_id
 * @property integer $sort_order
 */
class ProductsXsell extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'products_xsell';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['products_id', 'products_xsell_grp_name_id', 'xsell_id', 'sort_order'], 'integer'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'ID' => 'ID',
            'products_id' => 'Products ID',
            'products_xsell_grp_name_id' => 'Products Xsell Grp Name ID',
            'xsell_id' => 'Xsell ID',
            'sort_order' => 'Sort Order',
        ];
    }
}
