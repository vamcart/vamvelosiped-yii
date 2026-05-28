<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "products_pins".
 *
 * @property integer $products_pin_id
 * @property integer $products_id
 * @property string $products_pin_code
 * @property integer $products_pin_used
 */
class ProductsPins extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'products_pins';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['products_id', 'products_pin_code'], 'required'],
            [['products_id', 'products_pin_used'], 'integer'],
            [['products_pin_code'], 'string', 'max' => 250],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'products_pin_id' => 'Products Pin ID',
            'products_id' => 'Products ID',
            'products_pin_code' => 'Products Pin Code',
            'products_pin_used' => 'Products Pin Used',
        ];
    }
}
