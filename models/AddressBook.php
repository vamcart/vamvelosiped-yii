<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "address_book".
 *
 * @property integer $address_book_id
 * @property integer $customers_id
 * @property string $entry_gender
 * @property string $entry_company
 * @property string $entry_firstname
 * @property string $entry_secondname
 * @property string $entry_lastname
 * @property string $entry_street_address
 * @property string $entry_suburb
 * @property string $entry_postcode
 * @property string $entry_city
 * @property string $entry_state
 * @property integer $entry_country_id
 * @property integer $entry_zone_id
 * @property string $address_date_added
 * @property string $address_last_modified
 */
class AddressBook extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'address_book';
    }

    public function beforeSave($insert)
    {
        if($this->isNewRecord) {
            // $this->address_date_added = date('c');
            $this->address_date_added = date('Y-m-d H:i:s');
        }
        // $this->address_last_modified = date('c');
        $this->address_last_modified = date('Y-m-d H:i:s');
        return parent::beforeSave($insert);
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['customers_id'], 'required'],
            [['entry_gender', 'entry_firstname', 'entry_secondname', 'entry_lastname', 'entry_street_address', 'entry_postcode', 'entry_city'], 'safe'],
            [['entry_gender', 'entry_firstname', 'entry_secondname', 'entry_lastname', 'entry_street_address', 'entry_postcode', 'entry_city'], 'default', 'value' => '-'],
            [['customers_id', 'entry_country_id', 'entry_zone_id'], 'integer'],
            [['entry_country_id'],  'default', 'value' => 176],
            [['entry_zone_id'],  'default', 'value' => 0],
            // [['address_date_added', 'address_last_modified'], 'safe'],
            [['address_date_added', 'address_last_modified'], 'default', 'value'=>date('Y-m-d H:i:s')],
            [['entry_gender'], 'string', 'max' => 1],
            [['entry_company', 'entry_firstname', 'entry_secondname', 'entry_lastname', 'entry_street_address', 'entry_suburb', 'entry_city', 'entry_state'], 'string', 'max' => 255],
            [['entry_postcode'], 'string', 'max' => 10],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'address_book_id' => 'Address Book ID',
            'customers_id' => 'Customers ID',
            'entry_gender' => 'Entry Gender',
            'entry_company' => 'Entry Company',
            'entry_firstname' => 'Entry Firstname',
            'entry_secondname' => 'Entry Secondname',
            'entry_lastname' => 'Entry Lastname',
            'entry_street_address' => 'Entry Street Address',
            'entry_suburb' => 'Entry Suburb',
            'entry_postcode' => 'Entry Postcode',
            'entry_city' => 'Entry City',
            'entry_state' => 'Entry State',
            'entry_country_id' => 'Entry Country ID',
            'entry_zone_id' => 'Entry Zone ID',
            'address_date_added' => 'Address Date Added',
            'address_last_modified' => 'Address Last Modified',
        ];
    }
}
