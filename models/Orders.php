<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "orders".
 *
 * @property integer $orders_id
 * @property integer $customers_id
 * @property string $customers_cid
 * @property string $customers_vat_id
 * @property integer $customers_status
 * @property string $customers_status_name
 * @property string $customers_status_image
 * @property string $customers_status_discount
 * @property string $customers_name
 * @property string $customers_firstname
 * @property string $customers_secondname
 * @property string $customers_lastname
 * @property string $customers_company
 * @property string $customers_street_address
 * @property string $customers_suburb
 * @property string $customers_city
 * @property string $customers_postcode
 * @property string $customers_state
 * @property string $customers_country
 * @property string $customers_telephone
 * @property string $customers_email_address
 * @property integer $customers_address_format_id
 * @property string $delivery_name
 * @property string $delivery_firstname
 * @property string $delivery_secondname
 * @property string $delivery_lastname
 * @property string $delivery_company
 * @property string $delivery_street_address
 * @property string $delivery_suburb
 * @property string $delivery_city
 * @property string $delivery_postcode
 * @property string $delivery_state
 * @property string $delivery_country
 * @property string $delivery_country_iso_code_2
 * @property integer $delivery_address_format_id
 * @property string $billing_name
 * @property string $billing_firstname
 * @property string $billing_secondname
 * @property string $billing_lastname
 * @property string $billing_company
 * @property string $billing_street_address
 * @property string $billing_suburb
 * @property string $billing_city
 * @property string $billing_postcode
 * @property string $billing_state
 * @property string $billing_country
 * @property string $billing_country_iso_code_2
 * @property integer $billing_address_format_id
 * @property string $payment_method
 * @property string $cc_type
 * @property string $cc_owner
 * @property string $cc_number
 * @property string $cc_expires
 * @property string $cc_start
 * @property string $cc_issue
 * @property string $cc_cvv
 * @property string $comments
 * @property string $last_modified
 * @property string $date_purchased
 * @property integer $orders_status
 * @property string $orders_date_finished
 * @property string $currency
 * @property string $currency_value
 * @property integer $account_type
 * @property string $payment_class
 * @property string $shipping_method
 * @property string $shipping_class
 * @property string $customers_ip
 * @property string $language
 * @property integer $afterbuy_success
 * @property integer $afterbuy_id
 * @property string $refferers_id
 * @property integer $conversion_type
 * @property string $orders_ident_key
 * @property string $orig_reference
 * @property string $login_reference
 * @property string $order_tracking_code
 */
class Orders extends \yii\db\ActiveRecord
{
    const SCENARIO_INFO_SHORT = 'info_short';
    const SCENARIO_INFO_FULL = 'info_full';
    const SCENARIO_DELIVERY_CITY = 'delivery_city';
    const SCENARIO_DELIVERY_METHOD = 'delivery_method';
    const SCENARIO_PAYMENT = 'payment';
    const SCENARIO_MAKE = 'make';
    const SCENARIO_MAKE_SIMPLE = 'make_simple';


    public $kladr_id;


    function attributes()
    {
        $attributes = parent::attributes();
        $attributes[] = 'kladr_id';
        return $attributes;
    }

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'orders';
    }

    protected function copyAttributes()
    {
        $this->customers_name = implode(' ', [
                $this->customers_firstname,
                $this->customers_secondname,
                $this->customers_lastname,
            ]
        );

        $attributes = [
            'name', 'firstname', 'secondname', 'lastname', 'company', 'street_address', 'suburb', 'city', 'state', 'country', 'postcode', 'state'
        ];
        foreach ($attributes as $attribute) {
            $this->{'delivery_' . $attribute} = $this->{'customers_' . $attribute};
            $this->{'billing_' . $attribute} = $this->{'customers_' . $attribute};
        }
    }

    public function beforeSave($insert)
    {
        $session = Yii::$app->session;
        $this->customers_id = $this->customers_id ?: $session->get('customer_id');
        $this->customers_name = $this->customers_name ?: $this->customers_firstname;

        $this->customers_status_name = $this->customers_status_name ?: $session->get('customers_status')['customers_status_name'];
        $this->customers_status = $this->customers_status ?: $session->get('customers_status')['customers_status_id'];
        $this->customers_status_image = $this->customers_status_image ?: $session->get('customers_status')['customers_status_image'];

        if ($this->isNewRecord) {
            // $this->date_purchased = date('c');
            $this->date_purchased = date('Y-m-d H:i:s');
            $this->last_modified = date('Y-m-d H:i:s');
            $this->orders_date_finished = date('Y-m-d H:i:s');
            $this->customers_ip = Yii::$app->request->userIP;
        }
        return parent::beforeSave($insert);
    }

    public function beforeValidate()
    {
        $this->copyAttributes();

        if (!empty($this->customers_telephone)) {
            $this->customers_telephone = str_replace('_', '', $this->customers_telephone);
        }

        return true;
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['customers_id', 'customers_status', 'customers_address_format_id', 'delivery_address_format_id', 'billing_address_format_id', 'orders_status', 'account_type', 'afterbuy_success', 'afterbuy_id', 'conversion_type'], 'integer'],
            [['customers_status_discount', 'currency_value'], 'number'],
            // [['last_modified', 'date_purchased', 'orders_date_finished'], 'safe'],
            [['last_modified', 'date_purchased', 'orders_date_finished'], 'default', 'value'=>date('Y-m-d H:i:s')],
            [['orig_reference', 'login_reference'], 'string'],
            [['customers_cid', 'customers_status_name', 'customers_name', 'customers_firstname', 'customers_secondname', 'customers_lastname', 'customers_company', 'customers_street_address', 'customers_suburb', 'customers_city', 'customers_state', 'customers_country', 'customers_telephone', 'delivery_name', 'delivery_firstname', 'delivery_secondname', 'delivery_lastname', 'delivery_company', 'delivery_street_address', 'delivery_suburb', 'delivery_city', 'delivery_state', 'delivery_country', 'billing_name', 'billing_firstname', 'billing_secondname', 'billing_lastname', 'billing_company', 'billing_street_address', 'billing_suburb', 'billing_city', 'billing_state', 'billing_country', 'payment_method', 'cc_owner', 'cc_number', 'comments', 'payment_class', 'shipping_method', 'shipping_class', 'customers_ip', 'language', 'refferers_id', 'orders_ident_key'], 'string', 'max' => 255],
            [['customers_vat_id', 'cc_type'], 'string', 'max' => 20],
            [['customers_status_image'], 'string', 'max' => 64],
            [['customers_postcode', 'delivery_postcode', 'billing_postcode'], 'string', 'max' => 10],
            [['customers_email_address'], 'string', 'max' => 96],
            [['delivery_country_iso_code_2', 'billing_country_iso_code_2'], 'string', 'max' => 2],
            [['cc_expires', 'cc_start', 'cc_cvv'], 'string', 'max' => 4],
            [['cc_issue', 'currency'], 'string', 'max' => 3],
            [['order_tracking_code'], 'string', 'max' => 32],
            [['kladr_id'], 'string', 'max' => 100],
            [['customers_firstname'], 'match', 'pattern' => '/^[a-zA-Zа-яА-Я\s]*$/iu', 'message' => 'Поле «{attribute}» может содержать только буквы и пробелы.'],
//            ['customers_telephone', 'match', 'pattern' => '/^(\+\d{1,2}\s)?\(?\d{3}\)?[\s.-]?\d{3}[\s.-]?\d{4}$/iu', 'message' => 'Вы ввели неверный номер телефона, пример: +7&nbsp;(123)&nbsp;456-7890 или 81234567890'],
            ['customers_telephone', 'match', 'pattern' => '/^[\d\s\)\(\-+]*$/iu', 'message' => 'Вы ввели неверный номер телефона, пример: +7&nbsp;(123)&nbsp;456-7890 или 81234567890'],

            [['customers_email_address'], 'uniqueEmail'],

            // ### SCENARIOS ###

            // *** short info ***
            [['customers_firstname', 'customers_email_address', 'customers_telephone'], 'required', 'on' => self::SCENARIO_INFO_SHORT],
            [['customers_email_address'], 'email', 'on' => self::SCENARIO_INFO_SHORT],


            // *** make simple ***
            [['customers_firstname', 'customers_telephone'], 'required', 'on' => self::SCENARIO_MAKE_SIMPLE],
            [['customers_secondname', 'customers_lastname', 'customers_street_address', 'customers_postcode', 'customers_email_address', 'delivery_name', 'delivery_firstname', 'delivery_secondname', 'delivery_lastname', 'delivery_street_address', 'delivery_city', 'delivery_postcode', 'delivery_country', 'billing_name', 'billing_firstname', 'billing_secondname', 'billing_lastname', 'billing_street_address', 'billing_city', 'billing_postcode', 'billing_country', 'customers_ip'], 'default', 'value' => '-', 'on' => self::SCENARIO_MAKE_SIMPLE],
            [['payment_method', 'payment_class'], 'default', 'value' => 'cod', 'on' => self::SCENARIO_MAKE_SIMPLE],
            [['shipping_method', 'shipping_class'], 'default', 'value' => '', 'on' => self::SCENARIO_MAKE_SIMPLE],

            // *** delivery city ***
            [['customers_city'], 'required', 'on' => self::SCENARIO_DELIVERY_CITY], //'customers_postcode', 'customers_state'
            [['kladr_id'], 'required', 'on' => self::SCENARIO_DELIVERY_CITY, 'when' => function ($model) {
                return empty($model->customers_id);
            }, 'message' => 'К сожалению, система не может определить город. Пожалуйста, попробуйте заново выбрать город из списка, или обратитесь в магазин по телефону.'],
            [['customers_state'], 'required', 'on' => self::SCENARIO_DELIVERY_CITY,
                'message' => 'К сожалению, система не может определить вашу область. Пожалуйста, попробуйте заново выбрать город из списка, или обратитесь в магазин по телефону.'],
            [['customers_postcode'], 'safe', 'on' => self::SCENARIO_DELIVERY_CITY],

            // *** delivery method ***
            [['shipping_class'], 'required', 'on' => self::SCENARIO_DELIVERY_METHOD],
            [['shipping_method'], 'safe', 'on' => self::SCENARIO_DELIVERY_METHOD],
            [['shipping_method'], 'required', 'on' => self::SCENARIO_DELIVERY_METHOD, 'when' => function ($model) {
                return $model->shipping_class == 'deliverypoint';
            }, 'message' => 'Пожалуйста, выберите пункт самвывоза.'],

            // *** full info ***
            [['customers_firstname', 'customers_email_address', 'customers_telephone', 'customers_street_address'], 'required', 'on' => self::SCENARIO_INFO_FULL],
            [['customers_secondname', 'customers_lastname', 'comments'], 'safe', 'on' => self::SCENARIO_INFO_FULL],
            [['language'], 'default', 'value' => 'russian', 'on' => self::SCENARIO_INFO_FULL],

            [['customers_secondname', 'customers_lastname'], 'required', 'on' => self::SCENARIO_INFO_FULL, 'when' => function ($model) {
                return in_array($model->shipping_class, ['russianpostprepay_russianpostprepay', 'russianpostpf_russianpostpf', 'russianpostems_russianpostems', 'dellin_door', 'dellin_terminal0']);
            }, 'message' => 'Поле «{attribute}» обязательно для заполнения при оформлении доставки через Почту России, EMS или Деловые Линии.'],
            [['customers_secondname', 'customers_lastname'], 'match', 'pattern' => '/^[a-zA-Zа-яА-Я\s]*$/iu', 'on' => self::SCENARIO_INFO_FULL, 'when' => function ($model) {
                return in_array($model->shipping_class, ['russianpostprepay_russianpostprepay', 'russianpostpf_russianpostpf', 'russianpostems_russianpostems', 'dellin_door', 'dellin_terminal0']);
            }, 'message' => 'Поле «{attribute}» может содержать только буквы и пробелы.'],


            [['customers_postcode'], 'required', 'on' => self::SCENARIO_INFO_FULL, 'when' => function ($model) {
                return in_array($model->shipping_class, ['russianpostprepay_russianpostprepay', 'russianpostpf_russianpostpf', 'russianpostems_russianpostems']);
            }, 'message' => 'Пожалуйста, укажите индекс, это обязательное поле при оформлении доставки через Почту России и EMS.'],

            [['customers_postcode'], 'match', 'pattern' => '/^\d{6}$/i', 'on' => self::SCENARIO_INFO_FULL, 'when' => function ($model) {
                return in_array($model->shipping_class, ['russianpostprepay_russianpostprepay', 'russianpostpf_russianpostpf', 'russianpostems_russianpostems']);
            }, 'message' => 'Неверный формат индекса, пример: 123654.'],


            // *** payment ***
            [['payment_class'], 'required', 'on' => self::SCENARIO_PAYMENT],

            // *** MAKE ***
            [['customers_firstname', 'customers_telephone', 'customers_email_address', 'payment_class', 'shipping_class',], 'required', 'on' => self::SCENARIO_MAKE],
            [['payment_method'], 'default', 'value' => $this->payment_class, 'on' => self::SCENARIO_MAKE],

            [['language'], 'default', 'value' => 'russian', 'on' => [self::SCENARIO_MAKE, self::SCENARIO_MAKE_SIMPLE]],
            [['customers_secondname', 'customers_lastname', 'customers_street_address', 'customers_postcode', 'customers_email_address', 'delivery_name', 'delivery_firstname', 'delivery_secondname', 'delivery_lastname', 'delivery_street_address', 'delivery_city', 'delivery_postcode', 'delivery_country', 'billing_name', 'billing_firstname', 'billing_secondname', 'billing_lastname', 'billing_street_address', 'billing_city', 'billing_postcode', 'billing_country', 'payment_class', 'shipping_method', 'shipping_class', 'customers_ip'], 'default', 'value' => '-', 'on' => [self::SCENARIO_MAKE]],

            [['customers_country'], 'default', 'value' => 'Российская Федерация', 'on' => [self::SCENARIO_MAKE, self::SCENARIO_MAKE_SIMPLE]],
            [['customers_address_format_id', 'delivery_address_format_id', 'billing_address_format_id',], 'default', 'value' => 1, 'on' => [self::SCENARIO_MAKE, self::SCENARIO_MAKE_SIMPLE]],
            [['account_type'], 'default', 'value' => 0, 'on' => [self::SCENARIO_MAKE, self::SCENARIO_MAKE_SIMPLE]],
            [['afterbuy_success', 'afterbuy_id'], 'default', 'value' => 0, 'on' => [self::SCENARIO_MAKE, self::SCENARIO_MAKE_SIMPLE]],
            [['orders_status'], 'default', 'value' => 1, 'on' => [self::SCENARIO_MAKE, self::SCENARIO_MAKE_SIMPLE]],
            [['delivery_country_iso_code_2', 'billing_country_iso_code_2',], 'default', 'value' => 'RU', 'on' => [self::SCENARIO_MAKE, self::SCENARIO_MAKE_SIMPLE]],
            [['currency'], 'default', 'value' => 'RUB', 'on' => [self::SCENARIO_MAKE, self::SCENARIO_MAKE_SIMPLE]],
            [['currency_value'], 'default', 'value' => 1, 'on' => [self::SCENARIO_MAKE, self::SCENARIO_MAKE_SIMPLE]],
            [['conversion_type'], 'default', 'value' => 1, 'on' => [self::SCENARIO_MAKE, self::SCENARIO_MAKE_SIMPLE]],
            [['refferers_id'], 'default', 'value' => '0', 'on' => [self::SCENARIO_MAKE, self::SCENARIO_MAKE_SIMPLE]],
            [['customers_city'], 'default', 'value' => '', 'on' => [self::SCENARIO_MAKE, self::SCENARIO_MAKE_SIMPLE]],


        ];
    }

    public function uniqueEmail($attribute, $params)
    {
        $email = $this->$attribute;
        if (empty($email)) {
            return;
        }
        $customerId = Yii::$app->session->get('customer_id');
        $customer = Customers::findOne(['customers_email_address' => $email]);

        if ($customer && !$customerId) {
            $this->addError($attribute, 'Пользователь с таким email уже зарегистрирован, пожалуйста, <a style="display: inline" href="/login.php">авторизуйтесь</a> или введите другой email.');
        }

        if ($customer->customers_id != $customerId && $customer && $customerId) {
            $this->addError($attribute, 'Пользователь с таким email уже зарегистрирован, пожалуйста введите другой email.');
        }
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'orders_id' => 'Orders ID',
            'customers_id' => 'Customers ID',
            'customers_cid' => 'Customers Cid',
            'customers_vat_id' => 'Customers Vat ID',
            'customers_status' => 'Customers Status',
            'customers_status_name' => 'Имя',
            'customers_status_image' => 'Customers Status Image',
            'customers_status_discount' => 'Customers Status Discount',
            'customers_name' => 'Имя',
            'customers_firstname' => 'Имя',
            'customers_secondname' => 'Отчество',
            'customers_lastname' => 'Фамилия',
            'customers_company' => 'Customers Company',
            'customers_street_address' => 'Адрес',
            'customers_suburb' => 'Customers Suburb',
            'customers_city' => 'Город доставки',
            'customers_postcode' => 'Customers Postcode',
            'customers_state' => 'Customers State',
            'customers_country' => 'Customers Country',
            'customers_telephone' => 'Телефон',
            'customers_email_address' => 'Email',
            'customers_address_format_id' => 'Customers Address Format ID',
            'delivery_name' => 'Delivery Name',
            'delivery_firstname' => 'Delivery Firstname',
            'delivery_secondname' => 'Delivery Secondname',
            'delivery_lastname' => 'Delivery Lastname',
            'delivery_company' => 'Delivery Company',
            'delivery_street_address' => 'Delivery Street Address',
            // ---
            'delivery_suburb' => 'Delivery Suburb',
            'delivery_city' => 'Delivery City',
            'delivery_postcode' => 'Delivery Postcode',
            'delivery_state' => 'Delivery State',
            'delivery_country' => 'Delivery Country',
            'delivery_country_iso_code_2' => 'Delivery Country Iso Code 2',
            'delivery_address_format_id' => 'Delivery Address Format ID',
            'billing_name' => 'Billing Name',
            'billing_firstname' => 'Billing Firstname',
            'billing_secondname' => 'Billing Secondname',
            'billing_lastname' => 'Billing Lastname',
            'billing_company' => 'Billing Company',
            'billing_street_address' => 'Billing Street Address',
            'billing_suburb' => 'Billing Suburb',
            'billing_city' => 'Billing City',
            'billing_postcode' => 'Billing Postcode',
            'billing_state' => 'Billing State',
            'billing_country' => 'Billing Country',
            'billing_country_iso_code_2' => 'Billing Country Iso Code 2',
            'billing_address_format_id' => 'Billing Address Format ID',
            'payment_method' => 'Payment Method',
            'cc_type' => 'Cc Type',
            'cc_owner' => 'Cc Owner',
            'cc_number' => 'Cc Number',
            'cc_expires' => 'Cc Expires',
            'cc_start' => 'Cc Start',
            'cc_issue' => 'Cc Issue',
            'cc_cvv' => 'Cc Cvv',
            'comments' => 'Comments',
            'last_modified' => 'Last Modified',
            'date_purchased' => 'Date Purchased',
            'orders_status' => 'Orders Status',
            'orders_date_finished' => 'Orders Date Finished',
            'currency' => 'Currency',
            'currency_value' => 'Currency Value',
            'account_type' => 'Account Type',
            'payment_class' => 'Способ оплаты',
            'shipping_method' => 'Метод доставки',
            'shipping_class' => 'Способ доставки',
            'customers_ip' => 'Customers Ip',
            'language' => 'Language',
            'afterbuy_success' => 'Afterbuy Success',
            'afterbuy_id' => 'Afterbuy ID',
            'refferers_id' => 'Refferers ID',
            'conversion_type' => 'Conversion Type',
            'orders_ident_key' => 'Orders Ident Key',
            'orig_reference' => 'Orig Reference',
            'login_reference' => 'Login Reference',
            'order_tracking_code' => 'Order Tracking Code',
        ];
    }

    public function loadFromCustomer($customerId)
    {
        $this->customers_id = $customerId;
        /** @var Customers $customerModel */
        $customerModel = Customers::findOne($customerId);
        $this->customers_email_address = $customerModel->customers_email_address;
        $this->customers_telephone = $customerModel->customers_telephone;

        $addressModel = $customerModel->defaultAddress;
        $attrs = [
            'firstname', 'secondname', 'lastname', 'street_address', 'postcode', 'city', 'suburb', 'state'
        ];

        foreach ($attrs as $attr) {
            $this->{'customers_' . $attr} = $addressModel->{'entry_' . $attr};
        }
    }
}
