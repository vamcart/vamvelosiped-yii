<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "products_parameters".
 *
 * @property integer $products_parameters_id
 * @property string $products_parameters_name
 * @property string $products_parameters_title
 * @property integer $products_parameters_order
 * @property integer $categories_id
 * @property string $products_parameters_type
 * @property integer $products_parameters_group
 * @property integer $products_parameters_useinsearch
 * @property string $products_parameters_intervals
 * @property string $products_parameters_titlename
 * @property string $products_parameters_titlesuff
 * @property integer $products_parameters_useinsdesc
 * @property integer $products_parameters_maxopened
 */
class ProductsParameters extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'products_parameters';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['products_parameters_order', 'categories_id', 'products_parameters_group', 'products_parameters_useinsearch', 'products_parameters_useinsdesc', 'products_parameters_maxopened'], 'integer'],
            [['products_parameters_type', 'products_parameters_intervals'], 'string'],
            [['products_parameters_name', 'products_parameters_title', 'products_parameters_titlename'], 'string', 'max' => 255],
            [['products_parameters_titlesuff'], 'string', 'max' => 10],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'products_parameters_id' => 'Products Parameters ID',
            'products_parameters_name' => 'Products Parameters Name',
            'products_parameters_title' => 'Products Parameters Title',
            'products_parameters_order' => 'Products Parameters Order',
            'categories_id' => 'Categories ID',
            'products_parameters_type' => 'Products Parameters Type',
            'products_parameters_group' => 'Products Parameters Group',
            'products_parameters_useinsearch' => 'Products Parameters Useinsearch',
            'products_parameters_intervals' => 'Products Parameters Intervals',
            'products_parameters_titlename' => 'Products Parameters Titlename',
            'products_parameters_titlesuff' => 'Products Parameters Titlesuff',
            'products_parameters_useinsdesc' => 'Products Parameters Useinsdesc',
            'products_parameters_maxopened' => 'Products Parameters Maxopened',
        ];
    }
}
