<?php
/**
 * Created by PhpStorm.
 * User: x
 * Date: 09.07.16
 * Time: 19:57
 */

namespace app\components;


use yii\web\Controller;
use yii\web\Response;

class JsonController extends Controller
{
    public function beforeAction($action)
    {
        $this->enableCsrfValidation = false;
        \Yii::$app->response->format = Response::FORMAT_JSON;
        return parent::beforeAction($action);
    }

    protected function makeResponse($data = null, $status = 'success')
    {
        $resp = [
            'status' => $status,
        ];
        if ($data) {
            $resp['data'] = $data;
        }
        return $resp;
    }
}