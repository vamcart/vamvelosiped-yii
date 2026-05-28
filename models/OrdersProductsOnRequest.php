<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "orders_products_on_request".
 *
 * @property integer $opid
 * @property string $date_added
 * @property integer $admin_id
 * @property string $date_requested
 * @property string $date_stock
 * @property string $doc_number
 * @property string $comment
 * @property integer $suppliers_id
 */
class OrdersProductsOnRequest extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'orders_products_on_request';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['opid', 'admin_id'], 'required'],
            [['opid', 'admin_id', 'suppliers_id'], 'integer'],
            [['date_added', 'date_requested', 'date_stock'], 'safe'],
            [['doc_number'], 'string', 'max' => 16],
            [['comment'], 'string', 'max' => 255],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'opid' => 'Opid',
            'date_added' => 'Date Added',
            'admin_id' => 'Admin ID',
            'date_requested' => 'Date Requested',
            'date_stock' => 'Date Stock',
            'doc_number' => 'Doc Number',
            'comment' => 'Comment',
            'suppliers_id' => 'Suppliers ID',
        ];
    }
}
