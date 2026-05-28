<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "orders_status_reminder".
 *
 * @property integer $id
 * @property integer $orders_status_id
 * @property integer $days
 * @property integer $template_mail
 * @property integer $template_sms
 * @property integer $orders_new_status_id
 * @property integer $once
 */
class OrdersStatusReminder extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'orders_status_reminder';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['orders_status_id'], 'required'],
            [['orders_status_id', 'days', 'template_mail', 'template_sms', 'orders_new_status_id', 'once'], 'integer'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'orders_status_id' => 'Orders Status ID',
            'days' => 'Days',
            'template_mail' => 'Template Mail',
            'template_sms' => 'Template Sms',
            'orders_new_status_id' => 'Orders New Status ID',
            'once' => 'Once',
        ];
    }
}
