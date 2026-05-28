<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "products_parameters2products".
 *
 * @property integer $products_parameters_id
 * @property integer $products_id
 * @property integer $products_parameters_values_id
 * @property string $products_parameters2products_value
 * @property string $products_parameters2products_md5
 * @property integer $products_parameters2products_order
 */
class ProductsParameters2products extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'products_parameters2products';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['products_parameters_id', 'products_id', 'products_parameters_values_id'], 'required'],
            [['products_parameters_id', 'products_id', 'products_parameters_values_id', 'products_parameters2products_order'], 'integer'],
            [['products_parameters2products_value'], 'string', 'max' => 255],
            [['products_parameters2products_md5'], 'string', 'max' => 32],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'products_parameters_id' => 'Products Parameters ID',
            'products_id' => 'Products ID',
            'products_parameters_values_id' => 'Products Parameters Values ID',
            'products_parameters2products_value' => 'Products Parameters2products Value',
            'products_parameters2products_md5' => 'Products Parameters2products Md5',
            'products_parameters2products_order' => 'Products Parameters2products Order',
        ];
    }
}
