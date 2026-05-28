<?php
/**
 * Created by PhpStorm.
 * User: x
 * Date: 27.07.16
 * Time: 19:11
 */

namespace app\components\vam;

use app\components\FormatterTrait;
use app\components\SessionTrait;
use app\models\AddressBook;
use app\models\Customers;
use app\models\CustomersInfo;
use app\models\CustomersStatus;
use app\models\Orders;
use order;
use order_total;
use Yii;
use yii\base\Component;
use yii\base\Object;
use yii\db\Exception;

// vamshop functions
require_once(DIR_FS_INC . 'vam_get_country_list.inc.php');
require_once(DIR_FS_INC . 'vam_validate_email.inc.php');
require_once(DIR_FS_INC . 'vam_encrypt_password.inc.php');
require_once(DIR_FS_INC . 'vam_create_password.inc.php');
require_once(DIR_FS_INC . 'vam_get_geo_zone_code.inc.php');
require_once(DIR_FS_INC . 'vam_get_zone_name.inc.php');
require_once(DIR_FS_INC . 'vam_write_user_info.inc.php');
require_once(DIR_FS_INC . 'vam_random_charcode.inc.php');

// vamshop classes
//require(DIR_WS_CLASSES . 'order.php');


class CustomerHelper extends Component
{

    public static function getId()
    {
        $session = Yii::$app->session;
        return $session->get('customer_id');
    }

    public function createFromOrder(Orders $orderModel, $delivery)
    {
        $password = vam_RandomString(8);
        $dbPass = vam_encrypt_password($password);

        $email = $orderModel->customers_email_address;
        $sendEmail = true;
        if (empty($email) || $email == '-') {
            $email = uniqid();
            $sendEmail = false;
        }

        $transaction = Customers::getDb()->beginTransaction();
        try {
            $model = new Customers();
            $model->customers_firstname = $orderModel->customers_firstname;
            $model->customers_secondname = $orderModel->customers_secondname;
            $model->customers_lastname = $orderModel->customers_lastname;
            $model->customers_telephone = $orderModel->customers_telephone;
            $model->customers_email_address = $email;
            $model->customers_password = $dbPass;
            $model->customers_newsletter = 0;

            $model->customers_default_address_id = 0;

            if ($model->save()) {

                if ($sendEmail) {
                    // $this->sendNewAccountEmail($orderModel->customers_firstname, $password, $email);
                }
            } else {
                throw new Exception('error while creating customer' . var_export($model->getErrors(), true));
            }


            $addressParams = [
                'firstname' => $orderModel->customers_firstname,
                'secondname' => $orderModel->customers_secondname,
                'lastname' => $orderModel->customers_lastname,
                'street_address' => $orderModel->customers_street_address,
                'postcode' => $orderModel->customers_postcode,
                'city' => $orderModel->customers_city,
                'company' => $orderModel->customers_company,
                'suburb' => $orderModel->customers_suburb,
                'state' => $orderModel->customers_state,
                'country_id' => $delivery['country']['id'],
                'zone_id' => $delivery['zone_id'],
            ];

            $addressId = $this->createAddress($model->customers_id, $addressParams);

            if (!$addressId) {
                throw new Exception('error while creating address book entity');
            }
            $model->customers_default_address_id = $addressId;
            if (!$model->update()) {
                throw new Exception('error while updating customer' . var_export($model->getErrors(), true));
            }
            $this->createInfo($model->customers_id);

            $transaction->commit();
        } catch (\Exception $e) {
            $transaction->rollBack();
            throw $e;
        }

        return $model;
    }

    public function createAddress($customerId, $params = [])
    {
        $model = new AddressBook();
        $model->customers_id = $customerId;
        $model->entry_firstname = $params['firstname'];
        $model->entry_secondname = $params['secondname'];
        $model->entry_lastname = $params['lastname'];
        $model->entry_street_address = $params['street_address'];
        $model->entry_postcode = $params['postcode'];
        $model->entry_city = $params['city'];

        $model->entry_country_id = $params['country_id'];

        if (ACCOUNT_GENDER == 'true')
            $model->entry_gender = $params['gender'];

        if (ACCOUNT_GENDER == 'true')
            $model->entry_company = $params['company'];

        if (ACCOUNT_GENDER == 'true')
            $model->entry_suburb = $params['suburb'];

        if (ACCOUNT_STATE == 'true') {
            if ($params['zone_id'] > 0) {
                $model->entry_zone_id = $params['zone_id'];
                $model->entry_state = $params['state'];
            } else {
                $model->entry_zone_id = 0;
                $model->entry_state = $params['state'];
            }
        }

        if (!$model->save()) {
            throw new Exception('error while creating address book entity' . var_export($model->getErrors(), true));
        }
        return $model->address_book_id;
    }

    public function createInfo($customerId)
    {
        $model = new CustomersInfo();
        $model->customers_info_id = $customerId;
        if (!$model->save()) {
            throw new Exception('error while creating info entity' . var_export($model->getErrors(), true));
        }
    }


    public function sendNewAccountEmail($name, $password, $email)
    {
        if (SC_EMAIL_LOGIN_DATA == 'true') {
            $vamTemplate = new \vamTemplate;
            $vamTemplate->assign('language', Yii::$app->session->get('language'));
            $vamTemplate->assign('tpl_path', 'templates/' . CURRENT_TEMPLATE . '/');
            $vamTemplate->assign('logo_path', HTTP_SERVER . DIR_WS_CATALOG . 'templates/' . CURRENT_TEMPLATE . '/img/');
            $vamTemplate->assign('EMAIL_ADDRESS', $email);
            $vamTemplate->assign('PASSWORD', $password);
            $html_mail = $vamTemplate->fetch(CURRENT_TEMPLATE . '/mail/' . $_SESSION['language'] . '/create_account_mail.html');
            $vamTemplate->caching = 0;
            $txt_mail = $vamTemplate->fetch(CURRENT_TEMPLATE . '/mail/' . $_SESSION['language'] . '/create_account_mail.txt');
            vam_php_mail(EMAIL_SUPPORT_ADDRESS, EMAIL_SUPPORT_NAME, $email, $name, EMAIL_SUPPORT_FORWARDING_STRING, EMAIL_SUPPORT_REPLY_ADDRESS, EMAIL_SUPPORT_REPLY_ADDRESS_NAME, '', '', EMAIL_SUPPORT_SUBJECT, $html_mail, $txt_mail);
        }
    }
}