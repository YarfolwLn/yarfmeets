<?php

$params = require __DIR__ . '/params.php';
$db = require __DIR__ . '/db.php';

$config = [
    'id' => 'basic',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
    ],
    'components' => [
        'request' => [
            'cookieValidationKey' => getenv('APP_COOKIE_VALIDATION_KEY') ?: 'change-me-in-production',
            'baseUrl' => '',
            'parsers' => [
                'application/json' => 'yii\web\JsonParser',
            ],
        ],
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],
        'user' => [
            'identityClass' => 'app\models\User',
            'enableAutoLogin' => false,
            'enableSession' => false,
            'loginUrl' => null,
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'response' => [
            'format' => yii\web\Response::FORMAT_JSON,
            'on beforeSend' => function ($event) {
                $response = $event->sender;
                // Массивы данных (API-ответы) всегда отдаём JSON
                if ($response->format === yii\web\Response::FORMAT_HTML && is_array($response->data)) {
                    $response->format = yii\web\Response::FORMAT_JSON;
                }
                // Браузеру — HTML-страница ошибки Yii, API-клиенту — JSON
                if (is_string($response->data) && $response->statusCode >= 400) {
                    $accept = Yii::$app->request->getHeaders()->get('Accept', '');
                    if (strpos($accept, 'text/html') !== false) {
                        $response->format = yii\web\Response::FORMAT_RAW;
                        return;
                    }
                }
                $isJson = $response->format === yii\web\Response::FORMAT_JSON;
                $hasError = is_array($response->data) && isset($response->data['error']);
                if ($isJson && !$response->isRedirection
                    && !in_array($response->statusCode, [200, 201, 204], true) && !$hasError) {
                    $response->data = [
                        'error' => [
                            'code' => $response->statusCode,
                            'message' => $response->statusText,
                        ],
                    ];
                }
            },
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
        'mailer' => [
            'class' => 'yii\symfonymailer\Mailer',
            'useFileTransport' => true,
            'viewPath' => '@app/mail',
        ],
        'db' => $db,
        'pubgApiClient' => [
            'class' => 'app\components\PubgApiClient',
        ],
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'enableStrictParsing' => true,
            'rules' => [
                // Главная страница и /api
                '' => 'site/index',
                'api' => 'site/index',
                // Авторизация
                'POST register' => 'user/register',
                'POST login' => 'user/login',
                'POST logout' => 'user/logout',
                // Профиль
                'GET profile' => 'profile/view',
                'POST profile/update' => 'profile/update',
                'DELETE profile' => 'profile/delete',
                // Карточки
                'GET cards' => 'card/index',
                'POST cards/<id:\\d+>/like' => 'card/like',
                'POST cards/<id:\\d+>/dislike' => 'card/dislike',
                // Мэтчи
                'GET matches' => 'match/index',
                // Чат (только участники мэтча)
                'GET matches/<id:\\d+>/messages' => 'message/index',
                'POST matches/<id:\\d+>/messages' => 'message/create',
                'POST matches/<id:\\d+>/messages/read' => 'message/read',
                // PUBG
                'POST pubg/link' => 'pubg/link',
                // Справочники (guest и player)
                'GET games' => 'game/index',
                'GET games/<id:\\d+>/metrics' => 'game/metrics',
                // Игры пользователя (player)
                'GET profile/games' => 'player-game/index',
                'POST profile/games' => 'player-game/create',
                'PUT profile/games/<gameId:\\d+>' => 'player-game/update',
                'DELETE profile/games/<gameId:\\d+>' => 'player-game/delete',
                // Админ-панель (web-интерфейс)
                'admin' => 'admin/index',
                'admin/login' => 'admin/login',
                'admin/logout' => 'admin/logout',
                'admin/games' => 'admin/games',
                'admin/games/create' => 'admin/games-create',
                'admin/games/update' => 'admin/games-update',
                'admin/games/delete' => 'admin/games-delete',
                'admin/metrics' => 'admin/metrics',
                'admin/metrics/create' => 'admin/metrics-create',
                'admin/metrics/update' => 'admin/metrics-update',
                'admin/metrics/delete' => 'admin/metrics-delete',
                'admin/users' => 'admin/users',
                'admin/users/view' => 'admin/users-view',
                // Admin API (JSON, Bearer + role=admin)
                'GET admin-api' => 'admin-api/dashboard',
                'GET admin-api/dashboard' => 'admin-api/dashboard',
                'GET admin-api/games' => 'admin-api/games-index',
                'POST admin-api/games' => 'admin-api/games-create',
                'GET admin-api/games/<id:\\d+>/metrics' => 'admin-api/game-metrics',
                'GET admin-api/games/<id:\\d+>' => 'admin-api/game-view',
                'PUT admin-api/games/<id:\\d+>' => 'admin-api/game-update',
                'DELETE admin-api/games/<id:\\d+>' => 'admin-api/game-delete',
                'GET admin-api/metrics' => 'admin-api/metrics-index',
                'POST admin-api/metrics' => 'admin-api/metric-create',
                'PUT admin-api/metrics/<id:\\d+>' => 'admin-api/metric-update',
                'DELETE admin-api/metrics/<id:\\d+>' => 'admin-api/metric-delete',
                'GET admin-api/users' => 'admin-api/users-index',
                'GET admin-api/users/<id:\\d+>' => 'admin-api/user-view',
                'PUT admin-api/users/<id:\\d+>/role' => 'admin-api/user-role',
                // REST контроллеры
                [
                    'class' => 'yii\rest\UrlRule',
                    'controller' => ['user'],
                    'pluralize' => false,
                ],
                [
                    'class' => 'yii\rest\UrlRule',
                    'controller' => ['message'],
                    'pluralize' => false,
                ],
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