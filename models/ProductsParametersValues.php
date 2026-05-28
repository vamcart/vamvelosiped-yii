<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "products_parameters_values".
 *
 * @property integer $products_parameters_values_id
 * @property integer $products_parameters_id
 * @property string $parameters_value
 */
class ProductsParametersValues extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'products_parameters_values';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['products_parameters_id', 'parameters_value'], 'required'],
            [['products_parameters_id'], 'integer'],
            [['parameters_value'], 'string', 'max' => 255],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'products_parameters_values_id' => 'Products Parameters Values ID',
            'products_parameters_id' => 'Products Parameters ID',
            'parameters_value' => 'Parameters Value',
        ];
    }
}
