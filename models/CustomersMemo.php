<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "customers_memo".
 *
 * @property integer $memo_id
 * @property integer $customers_id
 * @property string $memo_date
 * @property string $memo_title
 * @property string $memo_text
 * @property integer $poster_id
 */
class CustomersMemo extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'customers_memo';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['customers_id', 'poster_id'], 'integer'],
            [['memo_date'], 'safe'],
            [['memo_title', 'memo_text'], 'string'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'memo_id' => 'Memo ID',
            'customers_id' => 'Customers ID',
            'memo_date' => 'Memo Date',
            'memo_title' => 'Memo Title',
            'memo_text' => 'Memo Text',
            'poster_id' => 'Poster ID',
        ];
    }
}
