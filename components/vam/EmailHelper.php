<?php
/**
 * Created by PhpStorm.
 * User: x
 * Date: 27.07.16
 * Time: 19:14
 */

namespace app\components\vam;


use order;
use vamTemplate;
use Yii;
use yii\base\Exception;
use yii\validators\EmailValidator;

class EmailHelper
{

    public static function sendNewOrderNotification($orderId, $toCustomer = true, $smsToCustomer = true, $toAdmin = true)
    {
        // initialize templates
        $vamTemplate = new vamTemplate;

        $order = new order($orderId);

        $vamTemplate->assign('address_label_customer', vam_address_format($order->customer['format_id'], $order->customer, 1, '', '<br />'));
        $vamTemplate->assign('address_label_shipping', vam_address_format($order->delivery['format_id'], $order->delivery, 1, '', '<br />'));
        if ($_SESSION['credit_covers'] != '1') {
            $vamTemplate->assign('address_label_payment', vam_address_format($order->billing['format_id'], $order->billing, 1, '', '<br />'));
        }
        $vamTemplate->assign('csID', $order->customer['csID']);


        $order_total = $order->getTotalData($orderId);
        $vamTemplate->assign('order_data', $order->getOrderData($orderId));
        $vamTemplate->assign('order_total', $order_total['data']);

        // assign language to template for caching
        $vamTemplate->assign('language', $_SESSION['language']);
        $vamTemplate->assign('tpl_path', 'templates/' . CURRENT_TEMPLATE . '/');
        $vamTemplate->assign('logo_path', HTTP_SERVER . DIR_WS_CATALOG . 'templates/' . CURRENT_TEMPLATE . '/img/');
        $vamTemplate->assign('oID', $orderId);

        if ($order->info['payment_method'] != '' && $order->info['payment_method'] != 'no_payment') {
            include(DIR_WS_LANGUAGES . $_SESSION['language'] . '/modules/payment/' . $order->info['payment_method'] . '.php');
            $payment_method = constant(strtoupper('MODULE_PAYMENT_' . $order->info['payment_method'] . '_TEXT_TITLE'));
        }
        $vamTemplate->assign('PAYMENT_METHOD', $payment_method);
        if ($order->info['shipping_method'] != '') {
            $shipping_method = $order->info['shipping_method'];
        }
        $vamTemplate->assign('SHIPPING_METHOD', $shipping_method);
        $vamTemplate->assign('DATE', vam_date_long($order->info['date_purchased']));

        $vamTemplate->assign('NAME', $order->customer['firstname']);
        $vamTemplate->assign('COMMENTS', $order->info['comments']);
        $vamTemplate->assign('EMAIL', $order->customer['email_address']);
        $vamTemplate->assign('PHONE', $order->customer['telephone']);

        $vamTemplate->assign('PAYMENT_INFO_HTML', constant(MODULE_PAYMENT_ . strtoupper($order->info['payment_method']) . _TEXT_DESCRIPTION));
        $vamTemplate->assign('PAYMENT_INFO_TXT', str_replace("<br />", "\n", constant(MODULE_PAYMENT_ . strtoupper($order->info['payment_method']) . _TEXT_DESCRIPTION)));

        // dont allow cache
        $vamTemplate->caching = false;

        $html_mail = $vamTemplate->fetch(CURRENT_TEMPLATE . '/mail/' . $_SESSION['language'] . '/order_mail.html');
        $txt_mail = $vamTemplate->fetch(CURRENT_TEMPLATE . '/mail/' . $_SESSION['language'] . '/order_mail.txt');

        // create subject
        $order_subject = str_replace('{$nr}', $orderId, EMAIL_BILLING_SUBJECT_ORDER);
        $order_subject = str_replace('{$date}', strftime(DATE_FORMAT_LONG), $order_subject);
        $order_subject = str_replace('{$lastname}', $order->customer['lastname'], $order_subject);
        $order_subject = str_replace('{$firstname}', $order->customer['firstname'], $order_subject);

        $errors = false;
        // send mail to customer
        $validator = new EmailValidator();
        if (isset($order->customer['email_address']) && $validator->validate($order->customer['email_address']) && $toCustomer) {
            try {
                vam_php_mail(EMAIL_BILLING_ADDRESS, EMAIL_BILLING_NAME, $order->customer['email_address'], $order->customer['firstname'] . ' ' . $order->customer['lastname'], '', EMAIL_BILLING_REPLY_ADDRESS, EMAIL_BILLING_REPLY_ADDRESS_NAME, '', '', $order_subject, $html_mail, $txt_mail);
            } catch (Exception $e) {
                $errors[] = 'Error while sending mail to customer: ' . $e->getMessage();
            }
        }

        // send mail to admin
        if($toAdmin) {
            $recipients = '';
            if (EMAIL_BILLING_FORWARDING_STRING) $recipients = explode(',', EMAIL_BILLING_FORWARDING_STRING);

            foreach ($recipients as $key => $value) {
                try {
                    vam_php_mail(EMAIL_BILLING_ADDRESS, EMAIL_BILLING_NAME, EMAIL_BILLING_ADDRESS, STORE_NAME, $value, $order->customer['email_address'], $order->customer['firstname'], '', '', $order_subject, $html_mail, $txt_mail);
                } catch (Exception $e) {
                    $errors[] = 'Error while sending mail to admin: ' . $e->getMessage();
                }
            }
        }


//Send whatsapp message

//Смотрим статус аккаунта whatsapp, что б отправка работала, статус должен быть authenticated
	    //$curl = curl_init();
	    //curl_setopt($curl, CURLOPT_URL, "https://eu26.chat-api.com/instance98353/status?token=e88e1szv1vn0yj8x");
	    //curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
	    //$data = curl_exec($curl);
	    
	    //curl_close($curl);
	    
	    //$data = json_decode($data);
	    
	    $whatsapp_phone = preg_replace("/[^0-9]/", "",$order->customer['telephone']);
	    $whatsapp_phone = substr_replace($whatsapp_phone, '7', 0, 1); 
	    
//if ($data->accountStatus == 'authenticated') {	    

// Смотрим номер телефона, зарегистрирован ли в whatsapp и как давно был активен
	    $curl = curl_init();
	    curl_setopt($curl, CURLOPT_URL, CHATAPI_URL."checkPhone?phone=".$whatsapp_phone."&token=".CHATAPI_TOKEN);
	    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
	    $data = curl_exec($curl);
	    
	    curl_close($curl);
	    
	    $data = json_decode($data);
	    
	    if (isset($data->result) && $data->result == 'exists') {

	    	//echo 'номер не зарегистрирован в whatsapp';

    //$datetime1 = new DateTime(date("Y-m-d H:i:s", $data->lastSeen));
    //$datetime2 = new DateTime();
    //$interval = $datetime1->diff($datetime2);
    //$days_ago = $interval->format('%a');	    	
	    	
	    	//if (isset($data->lastSeen) && $days_ago < 10) {
	    	//if (isset($data->lastSeen)) {

	    	//echo 'не было больше 10 дней в whatsapp';

	    	//} else {

	    	//echo 'всё хорошо, номер зарегистрирован, был в онлайне в последние 10 дней.';

    $request = array(
    
                     'phone' => $whatsapp_phone,
					      'body' => $vamTemplate->fetch(CURRENT_TEMPLATE . '/mail/' . $_SESSION['language'] . '/order_mail_whatsapp.html')
					      
					     );

    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, CHATAPI_URL.'sendMessage?token='.CHATAPI_TOKEN);
    curl_setopt($curl, CURLOPT_POST, true);
    curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($request));
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_TIMEOUT, 5);
    curl_setopt($curl, CURLOPT_CONNECTTIMEOUT, 5);
    curl_setopt($curl, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
    $data = curl_exec($curl);
    
    curl_close($curl);
    if($data === false)
    {
	//return 'error';
    }
    
    $js = json_decode($data, $assoc=true);

//echo var_dump($js);

//echo var_dump($js['sent']);


	    } else {



        // sms to customer
        if (defined('AVISOSMS_EMAIL') && AVISOSMS_EMAIL != '' && $smsToCustomer) {

            $html_mail_sms = $vamTemplate->fetch(CURRENT_TEMPLATE . '/mail/' . $_SESSION['language'] . '/order_mail_sms.html');
            $txt_mail_sms = $vamTemplate->fetch(CURRENT_TEMPLATE . '/mail/' . $_SESSION['language'] . '/order_mail_sms.txt');

            try {
                vam_php_mail(EMAIL_BILLING_ADDRESS, EMAIL_BILLING_NAME, AVISOSMS_EMAIL, $order->customer['firstname'] . ' ' . $order->customer['lastname'], '', EMAIL_BILLING_REPLY_ADDRESS, EMAIL_BILLING_REPLY_ADDRESS_NAME, '', '', $order->customer['telephone'], $html_mail_sms, $txt_mail_sms);
            } catch (Exception $e) {
                $errors[] = 'Error while sending sms to customer: ' . $e->getMessage();
            }
        }
	    	

	    }

	    
//}




        return $errors;

    }

}