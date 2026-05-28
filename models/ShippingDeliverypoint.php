<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "shipping_deliverypoint".
 *
 * @property integer $id
 * @property integer $zone_id
 * @property string $city
 * @property string $address
 * @property string $geo
 * @property double $handling
 * @property double $free
 * @property string $cost
 * @property string $comments
 */
class ShippingDeliverypoint extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'shipping_deliverypoint';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['zone_id', 'city', 'address', 'geo', 'handling', 'free', 'cost', 'comments'], 'required'],
            [['zone_id'], 'integer'],
            [['handling', 'free'], 'number'],
            [['cost', 'comments'], 'string'],
            [['city', 'address'], 'string', 'max' => 255],
            [['geo'], 'string', 'max' => 32],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'zone_id' => 'Zone ID',
            'city' => 'City',
            'address' => 'Address',
            'geo' => 'Geo',
            'handling' => 'Handling',
            'free' => 'Free',
            'cost' => 'Cost',
            'comments' => 'Comments',
        ];
    }
}
