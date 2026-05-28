<?php

namespace app\controllers;

use app\components\JsonController;
use Yii;

class UserController extends JsonController
{
    public function actionGetIp()
    {
        $data['ip'] = Yii::$app->request->userIP;
        return $this->makeResponse($data);
    }
}
