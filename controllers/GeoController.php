<?php

namespace app\controllers;

use app\components\JsonController;
use app\components\SessionTrait;
use Yii;

class GeoController extends JsonController
{
    use SessionTrait;

    protected $sessionId = 'geoData';


    public function actionSetCity()
    {
        $name = Yii::$app->request->post('name');
        $this->_params['cityName'] = $name;
        $this->saveToSession();
        return $this->makeResponse();
    }

    public function actionGetCity()
    {
        $this->loadFromSession();
        $data['cityName'] = $this->_params['cityName'];
        return $this->makeResponse($data);
    }


}
