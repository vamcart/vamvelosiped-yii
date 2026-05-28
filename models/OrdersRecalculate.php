<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "orders_recalculate".
 *
 * @property integer $orders_recalculate_id
 * @property integer $orders_id
 * @property string $n_price
 * @property string $b_price
 * @property string $tax
 * @property string $tax_rate
 * @property string $class
 */
class OrdersRecalculate extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'orders_recalculate';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['orders_id'], 'integer'],
            [['n_price', 'b_price', 'tax', 'tax_rate'], 'number'],
            [['class'], 'string', 'max' => 255],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'orders_recalculate_id' => 'Orders Recalculate ID',
            'orders_id' => 'Orders ID',
            'n_price' => 'N Price',
            'b_price' => 'B Price',
            'tax' => 'Tax',
            'tax_rate' => 'Tax Rate',
            'class' => 'Class',
        ];
    }
}
