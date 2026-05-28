<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "customers".
 *
 * @property integer $customers_id
 * @property string $customers_cid
 * @property string $customers_vat_id
 * @property integer $customers_vat_id_status
 * @property string $customers_warning
 * @property integer $customers_status
 * @property string $customers_gender
 * @property string $customers_firstname
 * @property string $customers_secondname
 * @property string $customers_lastname
 * @property string $customers_dob
 * @property string $customers_email_address
 * @property integer $customers_default_address_id
 * @property string $customers_telephone
 * @property string $customers_fax
 * @property string $customers_password
 * @property string $customers_newsletter
 * @property string $customers_newsletter_mode
 * @property string $member_flag
 * @property string $delete_user
 * @property integer $account_type
 * @property string $password_request_key
 * @property string $payment_unallowed
 * @property string $shipping_unallowed
 * @property integer $refferers_id
 * @property string $customers_date_added
 * @property string $customers_last_modified
 * @property string $orig_reference
 * @property string $login_reference
 * @property string $login_tries
 * @property string $login_time
 * @property string $customers_username
 * @property integer $customers_fid
 * @property integer $customers_sid
 * @property string $customers_personal_discount
 *
 *
 * @property AddressBook defaultAddress
 * @property CustomersStatus customersStatus
 *
 *
 */
class Customers extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'customers';
    }

    public function beforeSave($insert)
    {
        if($this->isNewRecord) {
            // $this->customers_date_added = date('c');
            $this->customers_date_added = date('Y-m-d H:i:s');
        }
        return parent::beforeSave($insert);
    }

    public function getDefaultAddress()
    {
        return $this->hasOne(AddressBook::className(), ['address_book_id' => 'customers_default_address_id']);
    }

    public function getCustomersStatus()
    {
        return $this->hasOne(CustomersStatus::className(), ['customers_status_id' => 'customers_status']);
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['customers_vat_id_status', 'customers_status', 'customers_default_address_id', 'account_type', 'refferers_id', 'customers_fid', 'customers_sid'], 'integer'],
            [[
//                'customers_gender',
                'customers_firstname',
//                'customers_secondname',
//                'customers_lastname',
                'customers_email_address',
//                'customers_default_address_id',
                'customers_telephone', 'customers_password',
//                'password_request_key',
//                'payment_unallowed',
//                'shipping_unallowed'
            ], 'required'],
            [['password_request_key'], 'default', 'value'=>""],
            // [['customers_dob', 'customers_date_added', 'customers_last_modified', 'login_time'], 'safe'],
            [['customers_dob', 'customers_date_added', 'customers_last_modified', 'login_time'], 'default', 'value'=>date('Y-m-d H:i:s')],
            [['orig_reference', 'login_reference'], 'string'],
            [['customers_personal_discount'], 'number'],
            [['customers_cid', 'customers_warning', 'customers_firstname', 'customers_secondname', 'customers_lastname', 'customers_telephone', 'customers_fax', 'password_request_key', 'payment_unallowed', 'shipping_unallowed'], 'string', 'max' => 255],
            [['customers_vat_id'], 'string', 'max' => 20],
            ['customers_gender', 'default', 'value'=>'m'],
            // [['customers_gender', 'member_flag', 'delete_user'], 'string', 'max' => 1],
            [['member_flag', 'delete_user'], 'string', 'max' => 1],
            [['customers_email_address'], 'string', 'max' => 96],
            [['customers_password'], 'string', 'max' => 40],
            [['login_tries'], 'string', 'max' => 2],
            [['customers_username'], 'string', 'max' => 64],

            [['customers_firstname', 'customers_secondname', 'customers_lastname', 'customers_email_address', 'customers_telephone', 'payment_unallowed', 'shipping_unallowed'], 'default', 'value' => '-'],
            [['customers_newsletter', 'customers_newsletter_mode'], 'default', 'value' => 0],
//            [['customers_email_address'], 'email'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'customers_id' => 'Customers ID',
            'customers_cid' => 'Customers Cid',
            'customers_vat_id' => 'Customers Vat ID',
            'customers_vat_id_status' => 'Customers Vat Id Status',
            'customers_warning' => 'Customers Warning',
            'customers_status' => 'Customers Status',
            'customers_gender' => 'Customers Gender',
            'customers_firstname' => 'Customers Firstname',
            'customers_secondname' => 'Customers Secondname',
            'customers_lastname' => 'Customers Lastname',
            'customers_dob' => 'Customers Dob',
            'customers_email_address' => 'Customers Email Address',
            'customers_default_address_id' => 'Customers Default Address ID',
            'customers_telephone' => 'Customers Telephone',
            'customers_fax' => 'Customers Fax',
            'customers_password' => 'Customers Password',
            'customers_newsletter' => 'Customers Newsletter',
            'customers_newsletter_mode' => 'Customers Newsletter Mode',
            'member_flag' => 'Member Flag',
            'delete_user' => 'Delete User',
            'account_type' => 'Account Type',
            'password_request_key' => 'Password Request Key',
            'payment_unallowed' => 'Payment Unallowed',
            'shipping_unallowed' => 'Shipping Unallowed',
            'refferers_id' => 'Refferers ID',
            'customers_date_added' => 'Customers Date Added',
            'customers_last_modified' => 'Customers Last Modified',
            'orig_reference' => 'Orig Reference',
            'login_reference' => 'Login Reference',
            'login_tries' => 'Login Tries',
            'login_time' => 'Login Time',
            'customers_username' => 'Customers Username',
            'customers_fid' => 'Customers Fid',
            'customers_sid' => 'Customers Sid',
            'customers_personal_discount' => 'Customers Personal Discount',
        ];
    }
}
