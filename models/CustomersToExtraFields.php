<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "customers_to_extra_fields".
 *
 * @property integer $customers_id
 * @property integer $fields_id
 * @property string $value
 */
class CustomersToExtraFields extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'customers_to_extra_fields';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['customers_id', 'fields_id'], 'integer'],
            [['value'], 'string'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'customers_id' => 'Customers ID',
            'fields_id' => 'Fields ID',
            'value' => 'Value',
        ];
    }
}
