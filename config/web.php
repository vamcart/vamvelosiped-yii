<?php

Yii::setAlias('@vamBasePath', realpath(dirname(__FILE__) . '/../../'));

$config = [
    'id' => 'basic',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    // set target language to be Russian
    'language' => 'ru-RU',
    // set source language to be English
    'sourceLanguage' => 'en-US',
    'components' => [
        'order' => [
            'class' => 'app\components\vam\OrderHelper'
        ],
        'cart' => [
            'class' => 'app\components\vam\CartHelper'
        ],
        'price' => [
            'class' => 'app\components\vam\PriceHelper'
        ],
        'shipping' => [
            'class' => 'app\components\vam\ShippingHelper'
        ],
        'coupon' => [
            'class' => 'app\components\vam\CouponHelper'
        ],
        'customer' => [
            'class' => 'app\components\vam\CustomerHelper'
        ],
        'request' => [
            'cookieValidationKey' => 'CRJNiT4ELH8Fr9KofKBaPz8Mxv9TyXhw',
        ],
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error'],
                ],
            ],
        ],
        'db' => require(__DIR__ . '/db.php'),
        'urlManager' => [
            'class' => 'yii\web\UrlManager',
            'showScriptName' => false,
            'enablePrettyUrl' => true,
            'rules' => array(
                '<controller:\w+>/<id:\d+>' => '<controller>/view',
                '<controller:\w+>/<action:\w+>/<id:\d+>' => '<controller>/<action>',
                '<controller:\w+>/<action:\w+>' => '<controller>/<action>',
            ),
        ],

    ],
];

if (YII_ENV_DEV) {
    // configuration adjustments for 'dev' environment
    $config['bootstrap'][] = 'debug';
    $config['modules']['debug'] = [
        'class' => 'yii\debug\Module',
    ];

    $config['bootstrap'][] = 'gii';
    $config['modules']['gii'] = [
        'class' => 'yii\gii\Module',
    ];
}

return $config;
