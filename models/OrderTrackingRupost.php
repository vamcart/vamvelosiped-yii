<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "order_tracking_rupost".
 *
 * @property integer $orders_id
 * @property string $date_added
 * @property string $last_modified
 * @property integer $tracking_id
 * @property string $tracking_operation
 * @property integer $tracking_operation_id
 * @property string $tracking_date
 * @property string $tracking_where_index
 * @property string $tracking_where_ops
 * @property string $tracking_attribute
 * @property integer $tracking_attribute_id
 * @property string $tracking_weight
 * @property string $tracking_price
 * @property string $tracking_price_on_delivery
 * @property string $tracking_to_index
 * @property string $tracking_to_ops
 * @property integer $tracking_status_id
 */
class OrderTrackingRupost extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'order_tracking_rupost';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['orders_id', 'tracking_id', 'tracking_where_index', 'tracking_to_index'], 'required'],
            [['orders_id', 'tracking_id', 'tracking_operation_id', 'tracking_attribute_id', 'tracking_status_id'], 'integer'],
            [['date_added', 'last_modified'], 'safe'],
            [['tracking_operation', 'tracking_date', 'tracking_where_ops', 'tracking_attribute', 'tracking_weight', 'tracking_price', 'tracking_price_on_delivery', 'tracking_to_ops'], 'string', 'max' => 255],
            [['tracking_where_index', 'tracking_to_index'], 'string', 'max' => 6],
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
            'last_modified' => 'Last Modified',
            'tracking_id' => 'Tracking ID',
            'tracking_operation' => 'Tracking Operation',
            'tracking_operation_id' => 'Tracking Operation ID',
            'tracking_date' => 'Tracking Date',
            'tracking_where_index' => 'Tracking Where Index',
            'tracking_where_ops' => 'Tracking Where Ops',
            'tracking_attribute' => 'Tracking Attribute',
            'tracking_attribute_id' => 'Tracking Attribute ID',
            'tracking_weight' => 'Tracking Weight',
            'tracking_price' => 'Tracking Price',
            'tracking_price_on_delivery' => 'Tracking Price On Delivery',
            'tracking_to_index' => 'Tracking To Index',
            'tracking_to_ops' => 'Tracking To Ops',
            'tracking_status_id' => 'Tracking Status ID',
        ];
    }
}
