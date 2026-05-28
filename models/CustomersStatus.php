<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "customers_status".
 *
 * @property integer $customers_status_id
 * @property integer $language_id
 * @property string $customers_status_name
 * @property integer $customers_status_public
 * @property integer $customers_status_min_order
 * @property integer $customers_status_max_order
 * @property string $customers_status_image
 * @property string $customers_status_discount
 * @property string $customers_status_ot_discount_flag
 * @property string $customers_status_ot_discount
 * @property string $customers_status_graduated_prices
 * @property integer $customers_status_show_price
 * @property integer $customers_status_show_price_tax
 * @property integer $customers_status_add_tax_ot
 * @property string $customers_status_payment_unallowed
 * @property string $customers_status_shipping_unallowed
 * @property integer $customers_status_discount_attributes
 * @property integer $customers_fsk18
 * @property integer $customers_fsk18_display
 * @property integer $customers_status_write_reviews
 * @property integer $customers_status_read_reviews
 * @property string $customers_status_accumulated_limit
 */
class CustomersStatus extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'customers_status';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['customers_status_id', 'language_id', 'customers_status_payment_unallowed', 'customers_status_shipping_unallowed'], 'required'],
            [['customers_status_id', 'language_id', 'customers_status_public', 'customers_status_min_order', 'customers_status_max_order', 'customers_status_show_price', 'customers_status_show_price_tax', 'customers_status_add_tax_ot', 'customers_status_discount_attributes', 'customers_fsk18', 'customers_fsk18_display', 'customers_status_write_reviews', 'customers_status_read_reviews'], 'integer'],
            [['customers_status_discount', 'customers_status_ot_discount', 'customers_status_accumulated_limit'], 'number'],
            [['customers_status_name', 'customers_status_image', 'customers_status_payment_unallowed', 'customers_status_shipping_unallowed'], 'string', 'max' => 255],
            [['customers_status_ot_discount_flag', 'customers_status_graduated_prices'], 'string', 'max' => 1],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'customers_status_id' => 'Customers Status ID',
            'language_id' => 'Language ID',
            'customers_status_name' => 'Customers Status Name',
            'customers_status_public' => 'Customers Status Public',
            'customers_status_min_order' => 'Customers Status Min Order',
            'customers_status_max_order' => 'Customers Status Max Order',
            'customers_status_image' => 'Customers Status Image',
            'customers_status_discount' => 'Customers Status Discount',
            'customers_status_ot_discount_flag' => 'Customers Status Ot Discount Flag',
            'customers_status_ot_discount' => 'Customers Status Ot Discount',
            'customers_status_graduated_prices' => 'Customers Status Graduated Prices',
            'customers_status_show_price' => 'Customers Status Show Price',
            'customers_status_show_price_tax' => 'Customers Status Show Price Tax',
            'customers_status_add_tax_ot' => 'Customers Status Add Tax Ot',
            'customers_status_payment_unallowed' => 'Customers Status Payment Unallowed',
            'customers_status_shipping_unallowed' => 'Customers Status Shipping Unallowed',
            'customers_status_discount_attributes' => 'Customers Status Discount Attributes',
            'customers_fsk18' => 'Customers Fsk18',
            'customers_fsk18_display' => 'Customers Fsk18 Display',
            'customers_status_write_reviews' => 'Customers Status Write Reviews',
            'customers_status_read_reviews' => 'Customers Status Read Reviews',
            'customers_status_accumulated_limit' => 'Customers Status Accumulated Limit',
        ];
    }
}
