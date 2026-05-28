<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "shipping_status".
 *
 * @property integer $shipping_status_id
 * @property integer $language_id
 * @property string $shipping_status_name
 * @property string $shipping_status_image
 */
class ShippingStatus extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'shipping_status';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['shipping_status_id', 'language_id', 'shipping_status_name', 'shipping_status_image'], 'required'],
            [['shipping_status_id', 'language_id'], 'integer'],
            [['shipping_status_name', 'shipping_status_image'], 'string', 'max' => 255],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'shipping_status_id' => 'Shipping Status ID',
            'language_id' => 'Language ID',
            'shipping_status_name' => 'Shipping Status Name',
            'shipping_status_image' => 'Shipping Status Image',
        ];
    }
}
