<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "orders_products_download".
 *
 * @property integer $orders_products_download_id
 * @property integer $orders_id
 * @property integer $orders_products_id
 * @property string $orders_products_filename
 * @property integer $download_maxdays
 * @property integer $download_count
 * @property integer $download_is_pin
 * @property string $download_pin_code
 */
class OrdersProductsDownload extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'orders_products_download';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['orders_id', 'orders_products_id', 'download_maxdays', 'download_count', 'download_is_pin'], 'integer'],
            [['orders_products_filename', 'download_pin_code'], 'string', 'max' => 255],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'orders_products_download_id' => 'Orders Products Download ID',
            'orders_id' => 'Orders ID',
            'orders_products_id' => 'Orders Products ID',
            'orders_products_filename' => 'Orders Products Filename',
            'download_maxdays' => 'Download Maxdays',
            'download_count' => 'Download Count',
            'download_is_pin' => 'Download Is Pin',
            'download_pin_code' => 'Download Pin Code',
        ];
    }
}
