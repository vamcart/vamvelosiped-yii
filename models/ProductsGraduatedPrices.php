<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "products_graduated_prices".
 *
 * @property integer $products_id
 * @property integer $quantity
 * @property string $unitprice
 */
class ProductsGraduatedPrices extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'products_graduated_prices';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['products_id', 'quantity'], 'integer'],
            [['unitprice'], 'number'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'products_id' => 'Products ID',
            'quantity' => 'Quantity',
            'unitprice' => 'Unitprice',
        ];
    }
}
