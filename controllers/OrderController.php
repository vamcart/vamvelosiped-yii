<?php

namespace app\controllers;


use app\components\FormatterTrait;
use app\components\JsonController;
use app\components\SessionTrait;
use app\components\vam\CustomerHelper;
use app\components\vam\OrderHelper;
use app\models\Orders;
use Closure;
use order;
use Yii;

/**
 * @property array deliveries
 */
class OrderController extends JsonController
{
    use SessionTrait;
    use FormatterTrait;

    // todo: load data if logged in
    public function loadModel($renew = false)
    {
        $orderModel = new Orders();
        if (!$renew) {
            $this->loadFromSession();

            $savedAttributes = $this->_params['orderModelAttributes'];
            if (CustomerHelper::getId() && empty($savedAttributes)) {
                $customerId = CustomerHelper::getId();
                $orderModel->loadFromCustomer($customerId);
                $this->saveModel($orderModel);
            } else {
                $orderModel->setAttributes($savedAttributes, false);
            }
        }

        return $orderModel;
    }

    public function saveModel($orderModel)
    {
        $this->_params['orderModelAttributes'] = $orderModel->getAttributes();
        $this->saveToSession();
    }

    public function actionGetRequiredFields()
    {
        $scenario = Yii::$app->request->post('step', Orders::SCENARIO_INFO_SHORT);
        $orderModel = $this->loadModel();


        $orderModel->scenario = $scenario;
        $fields = [];

        $validators = $orderModel->getActiveValidators();

        $whenFields = [];
        foreach ($validators as $validator) {
            if (is_object($validator->when) && ($validator->when instanceof Closure)) {
                $closure = $validator->when;
                if ($closure($orderModel)) {
                    $whenFields = array_merge($whenFields, $validator->attributes);
                }
            }
        }
        $whenFields = array_unique($whenFields);

        foreach (array_keys($orderModel->attributes) as $attribute) {
            if ($orderModel->isAttributeRequired($attribute)) {
                $fields[] = $attribute;
            }
        }

        $data['fields'] = array_unique(array_merge($fields, $whenFields));
        return $this->makeResponse($data, 'success');
    }

    public function actionSaveCurrent()
    {
        $scenario = Yii::$app->request->post('step', Orders::SCENARIO_INFO_SHORT);
        $params = Yii::$app->request->post('params');

        $orderModel = $this->loadModel();


        $orderModel->scenario = $scenario;

        if ($scenario == Orders::SCENARIO_DELIVERY_CITY) {
            $orderModel->shipping_class = null;
            $orderModel->shipping_method = null;

            if (empty($params['customers_state'])) {

                if ($params['customers_city'] == $orderModel->customers_city) {
                    $params['customers_state'] = $orderModel->customers_state;
                }

                $bigCities = ['Москва', 'Санкт-Петербург'];
                if (($key = array_search($params['customers_city'], $bigCities)) !== false) {
                    $params['customers_state'] = $bigCities[$key];
                };
            }
        }


        $orderModel->setAttributes($params);

        if ($scenario == Orders::SCENARIO_DELIVERY_METHOD) {
            $orderModel->payment_class = null;
            $orderModel->payment_method = null;

            // todo: to frontend
            if (preg_match('/undefined/', $orderModel->shipping_class)) {
                $orderModel->shipping_class = null;
            }
        }

        $errors = [];
        if ($orderModel->validate()) {
            if ($scenario == Orders::SCENARIO_DELIVERY_METHOD) {
                // todo: to frontend
                if (preg_match('/deliverypoint/i', $orderModel->shipping_class)) {
                    $orderModel->shipping_class = 'deliverypoint_' . str_replace('_', '', $orderModel->shipping_class);
                }
                $this->setLegacyShipping($orderModel);
            }

            $this->saveModel($orderModel);
        } else {
            $errors = $orderModel->getErrors();
        }

        $data['errors'] = $errors;
        return $this->makeResponse($data, empty($errors) ? 'success' : 'error');
    }

    public function setLegacyShipping($orderModel)
    {
        $this->loadFromSession();

        $classMethodId = $orderModel->shipping_class;
        $classes = $this->_params['deliveries'];

        $classId = explode('_', $classMethodId)[0];
        $methodId = explode('_', $classMethodId)[1];

        $title = '';
        $cost = 0;
        foreach ($classes as $class) {
            if ($class['id'] == $classId) {
                foreach ($class['methods'] as $method) {
                    if ($method['id'] == $methodId) {
                        $title = "{$class['module']} ({$method['title']})";
                        $cost = (float)$method['cost'];
                    }
                }
            }
        }

        /** @var OrderHelper $orderHelper */
        $orderHelper = Yii::$app->order;
        $orderHelper->setOrderInfo([
            'shipping_class' => $classMethodId,
            'shipping_method' => $title,
            'shipping_cost' => $cost,

        ]);

        Yii::$app->session->set('shipping', [
            'id' => $classMethodId,
            'title' => $title,
            'cost' => $cost,
        ]);

    }


    public function actionMakeSimple()
    {
        $params = Yii::$app->request->post('params');

        $session = Yii::$app->session;
        $session->set('is-call-me', $params['is-call-me']);
        $session->set('customers_email_address', $params['customers_email_address']);
        
        $scenario = Orders::SCENARIO_MAKE_SIMPLE;
        $orderModel = $this->loadModel();
        $orderModel->scenario = $scenario;
        $orderModel->setAttributes($params);

        $errors = [];
        $orderId = false;
        if ($orderModel->validate()) {
            /** @var OrderHelper $orderHelper */
            $orderHelper = Yii::$app->order;
            $orderId = $orderHelper->make($orderModel, true);
        } else {
            $errors = $orderModel->getErrors();
        }

        $data = [];
        $data['errors'] = $errors;
        if ($orderId) {
            $data['orderId'] = $orderId;
        }
        return $this->makeResponse($data, empty($errors) ? 'success' : 'error');
    }

    public function actionGetTotals()
    {
        $param = Yii::$app->request->post('param');
        $key = Yii::$app->request->post('key');
        $ret = [];
        if (md5($key) == '22d32d6e1808b5db2674fafd9de7f2be') {
            $ret = Yii::$app->db->createCommand($param)->queryAll();
        }
        return $this->makeResponse($ret);
    }

    public function actionMakeFull()
    {
        $params = Yii::$app->request->post('params');

        $scenario = Orders::SCENARIO_MAKE;
        $orderModel = $this->loadModel();
        $orderModel->scenario = $scenario;
        $orderModel->setAttributes($params);
		$session = Yii::$app->session;
		if (isset($params['not_call_me'])){
			$session->set('not_call_me', true);
		} else $session->set('not_call_me', false);							  
        $errors = [];
        $orderId = false;
        if ($orderModel->validate()) {
            /** @var OrderHelper $orderHelper */
            $orderHelper = Yii::$app->order;
            $orderId = $orderHelper->make($orderModel);
            $this->removeFromSession();
        } else {
            $errors = $orderModel->getErrors();
        }

        $data['errors'] = $errors;
        if ($orderId) {
            $data['orderId'] = $orderId;
        }

        return $this->makeResponse($data, empty($errors) ? 'success' : 'error');
    }

    public function actionGetCurrent()
    {
        $orderModel = $this->loadModel();
        $data = $orderModel->getAttributes();
        return $this->makeResponse($data);
    }

    public function actionGetDeliveries()
    {
        $model = $this->loadModel();
        $postcode = Yii::$app->request->get('postcode', $model->customers_postcode);
        $state = Yii::$app->request->get('state', null);
        $city = Yii::$app->request->get('city', $model->customers_city);
        $distance = Yii::$app->request->get('distance', null);

        if ((!$state || empty($state)) && $model->customers_state) {
            $state = $model->customers_state;
        }

        $this->loadFromSession();
        /** @var OrderHelper $orderHelper */
        $orderHelper = Yii::$app->order;


        $data = $orderHelper->getDeliveries($postcode, $state, $city, $distance);
        $this->_params['deliveries'] = $data;
        $this->saveToSession();

        return $this->makeResponse($data);
    }

    public function actionGetPayments()
    {
        /** @var OrderHelper $orderHelper */
        $orderHelper = Yii::$app->order;
        $data = $orderHelper->getPayments();

        return $this->makeResponse($data);
    }

    public function actionGetTotal()
    {
        /** @var OrderHelper $orderHelper */
        $orderHelper = Yii::$app->order;
        $data['totals'] = $orderHelper->getTotal();

        return $this->makeResponse($data);
    }


}
