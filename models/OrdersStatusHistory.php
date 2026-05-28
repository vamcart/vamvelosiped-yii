<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "orders_status_history".
 *
 * @property integer $orders_status_history_id
 * @property integer $orders_id
 * @property integer $orders_status_id
 * @property string $date_added
 * @property integer $customer_notified
 * @property string $comments
 * @property string $comments_sms
 * @property string $reminded_date
 * @property integer $admin_id
 */
class OrdersStatusHistory extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'orders_status_history';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['orders_id', 'orders_status_id', 'date_added'], 'required'],
            [['orders_id', 'orders_status_id', 'customer_notified', 'admin_id'], 'integer'],
            // [['date_added', 'reminded_date'], 'safe'],
            [['date_added', 'reminded_date'], 'default', 'value' => date('Y-m-d H:i:s')],
            [['comments', 'comments_sms'], 'string'],
            [['comments_sms', 'manager'], 'default', 'value' => ''],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'orders_status_history_id' => 'Orders Status History ID',
            'orders_id' => 'Orders ID',
            'orders_status_id' => 'Orders Status ID',
            'date_added' => 'Date Added',
            'customer_notified' => 'Customer Notified',
            'comments' => 'Comments',
            'comments_sms' => 'Comments Sms',
            'reminded_date' => 'Reminded Date',
            'admin_id' => 'Admin ID',
        ];
    }
}
