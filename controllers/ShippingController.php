<?php

namespace app\controllers;

// vamshop functions
require_once(DIR_FS_INC . 'vam_calculate_tax.inc.php');
require_once(DIR_FS_INC . 'vam_address_label.inc.php');
require_once(DIR_FS_INC . 'changedatain.inc.php');

// vamshop classes
require(DIR_WS_CLASSES . 'order.php');
require(DIR_WS_CLASSES . 'order_total.php');
require(DIR_WS_CLASSES . 'payment.php');
require(DIR_WS_CLASSES . 'shipping.php');


use app\components\JsonController;
use app\components\SessionTrait;
use app\models\ShippingDeliverypoint;
use order;
use Yii;

class ShippingController extends JsonController
{

    public function actionGetDeliveryPoints($city = null)
    {
        $city = Yii::$app->request->get('city');
        $models = ShippingDeliverypoint::find()
            ->where(['city' => $city])
            ->all();
        $data = $models;
        return $this->makeResponse($data);
    }

    public function actionCreateSimple() {

    }


}
