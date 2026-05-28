<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "products_notifications".
 *
 * @property integer $products_id
 * @property integer $customers_id
 * @property string $date_added
 */
class ProductsNotifications extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'products_notifications';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['products_id', 'customers_id', 'date_added'], 'required'],
            [['products_id', 'customers_id'], 'integer'],
            [['date_added'], 'safe'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'products_id' => 'Products ID',
            'customers_id' => 'Customers ID',
            'date_added' => 'Date Added',
        ];
    }
}
