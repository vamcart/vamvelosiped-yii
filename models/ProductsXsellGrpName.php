<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "products_xsell_grp_name".
 *
 * @property integer $products_xsell_grp_name_id
 * @property integer $xsell_sort_order
 * @property integer $language_id
 * @property string $groupname
 */
class ProductsXsellGrpName extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'products_xsell_grp_name';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['products_xsell_grp_name_id'], 'required'],
            [['products_xsell_grp_name_id', 'xsell_sort_order', 'language_id'], 'integer'],
            [['groupname'], 'string', 'max' => 255],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'products_xsell_grp_name_id' => 'Products Xsell Grp Name ID',
            'xsell_sort_order' => 'Xsell Sort Order',
            'language_id' => 'Language ID',
            'groupname' => 'Groupname',
        ];
    }
}
