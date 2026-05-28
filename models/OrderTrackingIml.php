<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "order_tracking_iml".
 *
 * @property integer $orders_id
 * @property string $date_added
 * @property integer $tracking_status_id
 * @property string $StatusDate
 * @property integer $OrderStatus
 * @property integer $State
 * @property resource $data
 */
class OrderTrackingIml extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'order_tracking_iml';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['orders_id', 'tracking_status_id', 'StatusDate', 'OrderStatus', 'State', 'data'], 'required'],
            [['orders_id', 'tracking_status_id', 'OrderStatus', 'State'], 'integer'],
            [['date_added'], 'safe'],
            [['data'], 'string'],
            [['StatusDate'], 'string', 'max' => 32],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'orders_id' => 'Orders ID',
            'date_added' => 'Date Added',
            'tracking_status_id' => 'Tracking Status ID',
            'StatusDate' => 'Status Date',
            'OrderStatus' => 'Order Status',
            'State' => 'State',
            'data' => 'Data',
        ];
    }
}
