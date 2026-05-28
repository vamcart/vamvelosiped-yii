<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "customers_status_history".
 *
 * @property integer $customers_status_history_id
 * @property integer $customers_id
 * @property integer $new_value
 * @property integer $old_value
 * @property string $date_added
 * @property integer $customer_notified
 */
class CustomersStatusHistory extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'customers_status_history';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['customers_id', 'new_value', 'old_value', 'customer_notified'], 'integer'],
            [['date_added'], 'safe'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'customers_status_history_id' => 'Customers Status History ID',
            'customers_id' => 'Customers ID',
            'new_value' => 'New Value',
            'old_value' => 'Old Value',
            'date_added' => 'Date Added',
            'customer_notified' => 'Customer Notified',
        ];
    }
}
