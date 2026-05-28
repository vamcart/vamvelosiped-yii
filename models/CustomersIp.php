<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "customers_ip".
 *
 * @property integer $customers_ip_id
 * @property integer $customers_id
 * @property string $customers_ip
 * @property string $customers_ip_date
 * @property string $customers_host
 * @property string $customers_advertiser
 * @property string $customers_referer_url
 */
class CustomersIp extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'customers_ip';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['customers_id'], 'integer'],
            [['customers_ip_date'], 'safe'],
            [['customers_ip'], 'string', 'max' => 15],
            [['customers_host', 'customers_referer_url'], 'string', 'max' => 255],
            [['customers_advertiser'], 'string', 'max' => 30],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'customers_ip_id' => 'Customers Ip ID',
            'customers_id' => 'Customers ID',
            'customers_ip' => 'Customers Ip',
            'customers_ip_date' => 'Customers Ip Date',
            'customers_host' => 'Customers Host',
            'customers_advertiser' => 'Customers Advertiser',
            'customers_referer_url' => 'Customers Referer Url',
        ];
    }
}
