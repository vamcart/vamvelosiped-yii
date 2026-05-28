<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "orders_total".
 *
 * @property integer $orders_total_id
 * @property integer $orders_id
 * @property string $title
 * @property string $text
 * @property string $value
 * @property string $class
 * @property integer $sort_order
 */
class OrdersTotal extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'orders_total';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['orders_id', 'title', 'sort_order'], 'required'],
            [['class', 'text'], 'default', 'value' => ' '],
            [['value'], 'default', 'value' => 0],
            [['orders_id', 'sort_order'], 'integer'],
            [['value'], 'number'],
            [['title', 'text', 'class'], 'string', 'max' => 255],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'orders_total_id' => 'Orders Total ID',
            'orders_id' => 'Orders ID',
            'title' => 'Title',
            'text' => 'Text',
            'value' => 'Value',
            'class' => 'Class',
            'sort_order' => 'Sort Order',
        ];
    }
}
