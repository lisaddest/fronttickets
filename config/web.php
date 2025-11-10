<?php

$params = require __DIR__ . '/params.php';
$db = require __DIR__ . '/db.php';

$config = [
    'id' => 'ticket-system',
    'name' => 'Sistema de Tickets',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
    ],
    'components' => [
        'request' => [
            'cookieValidationKey' => 'your-secret-key-here',
        ],
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],
        'user' => [
            'identityClass' => 'app\models\User',
            'enableAutoLogin' => true,
            'loginUrl' => ['auth/login'],
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'mailer' => [
            'class' => 'yii\swiftmailer\Mailer',
            'useFileTransport' => true,
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'db' => $db,
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [
                '' => 'site/index',
                'login' => 'auth/login',
                'logout' => 'auth/logout',
                'admin' => 'admin/index',
                'admin/estadisticas' => 'admin/statistics',
                'admin/solicitudes' => 'admin/tickets',
                'admin/activities' => 'activity/index',
                'admin/tablets' => 'tablet/index',
                'admin/tickets/<id:\w+>' => 'admin/view-ticket',
                'admin/tickets/<id:\w+>/edit' => 'admin/edit-ticket',
                'admin/tickets/<id:\w+>/update' => 'admin/update-ticket',
                'admin/tickets/<id:\w+>/delete' => 'admin/delete-ticket',
                'admin/tickets/update-status' => 'admin/update-status',
                'activity/download-excel' => 'activity/download-excel',
                'tablet/download-word/<id:\d+>' => 'tablet/download-word',
            ],
        ],
    ],
    'params' => $params,
];

if (YII_ENV_DEV) {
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
