<?php

use yii\helpers\Url;

// Устанавливаем часовой пояс Екатеринбург (UTC+5)
date_default_timezone_set('UTC');

$params = require __DIR__ . '/params.php';
$db = require __DIR__ . '/db.php';

$config = [
    'id' => 'basic',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'language' => 'ru-RU',
    'sourceLanguage' => 'en-US',
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
    ],
    'components' => [
        'request' => [
            'cookieValidationKey' => 'OnFtrYXGdQDMomVgDgIMIhW8QkLnYV7T',
            'enableCsrfValidation' => true,
            'parsers' => [
                'application/json' => 'yii\web\JsonParser',
            ],
        ],
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],
        'user' => [
            'identityClass' => 'app\models\Users',
            'enableAutoLogin' => true,
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning'],
                ],
                [
                    'class' => 'yii\log\FileTarget',
                    'categories' => ['order-notification'],
                    'logFile' => '@runtime/logs/order-notification.log',
                    'logVars' => [],
                ],
            ],
        ],
        'captcha' => [
            'class' => 'yii\captcha\Captcha',
            'fontFile' => '@app/web/fonts/arial.ttf',
        ],
        'db' => $db,
        'i18n' => [
            'translations' => [
                'yii' => [
                    'class' => 'yii\i18n\PhpMessageSource',
                    'sourceLanguage' => 'en-US',
                    'basePath' => '@app/messages',
                ],
                'app*' => [
                    'class' => 'yii\i18n\PhpMessageSource',
                    'basePath' => '@app/messages',
                    'sourceLanguage' => 'en-US',
                    'fileMap' => [
                        'app' => 'app.php',
                        'app/error' => 'error.php',
                    ],
                ],
            ],
        ],
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [
                '' => 'site/index',
                'search' => 'search/index',
                'search/autocomplete' => 'search/autocomplete',
                'product/<id:\d+>' => 'site/product',
                'catalog/<category_id:\d+>' => 'site/catalog',
                'about' => 'site/about',
                'contact' => 'site/contact',
                'login' => 'site/login',
                'signup' => 'site/signup',
                'logout' => 'site/logout',
                'catalog' => 'site/catalog',
                'categories' => 'site/categories',
                'cart' => 'cart/index',
                'cart/add' => 'cart/add',
                'cart/ajax-add' => 'cart/ajax-add',
                'cart/ajax-update' => 'cart/ajax-update',
                'cart/ajax-remove' => 'cart/ajax-remove',
                'cart/ajax-index' => 'cart/ajax-index',
                'order' => 'order/index',
                'order/create' => 'order/create',
                'order/confirm' => 'order/confirm',
                'order/success' => 'order/success',
                'order/view/<id:\d+>' => 'order/view',
                'order/history' => 'order/history',
                'notification/get-unread-count' => 'notification/get-unread-count',
                'notification/mark-all-as-read' => 'notification/mark-all-as-read',
                'admin' => 'admin/default/index',
                'admin/<controller:\w+>' => 'admin/<controller>/index',
                'admin/<controller:\w+>/<action:\w+>' => 'admin/<controller>/<action>',
                'admin/<controller:\w+>/<action:\w+>/<id:\d+>' => 'admin/<controller>/<action>',
                'profile' => 'users/index',
                'profile/orders' => 'users/orders',
                'profile/edit' => 'users/edit',
            ],
        ],
        'as orderChecker' => [
        'class' => 'yii\base\ActionFilter',
        'beforeAction' => function ($action) {
            // Проверяем просроченные заказы (но не чаще раза в 5 минут)
            $cacheKey = 'last_order_check_time';
            $lastCheck = Yii::$app->cache->get($cacheKey);
            
            if (!$lastCheck || (time() - $lastCheck) > 300) { // 5 минут
                Yii::$app->cache->set($cacheKey, time());
                
                // Отменяем все просроченные заказы
                $expiredOrders = \app\models\Order::find()
                    ->where(['status_id' => \app\models\OrderStatus::STATUS_NEW])
                    ->andWhere(['<=', 'expires_at', gmdate('Y-m-d H:i:s')])
                    ->all();
                
                foreach ($expiredOrders as $order) {
                    $order->autoCancel();
                }
            }
            
            return true;
        },
    ],
     'formatter' => [
        'class' => 'yii\i18n\Formatter',
        'defaultTimeZone' => 'Asia/Yekaterinburg', // Для отображения времени по Екатеринбургу
        'dateFormat' => 'php:d.m.Y',
        'datetimeFormat' => 'php:d.m.Y H:i:s',
        'timeFormat' => 'php:H:i:s',
    ],
    ],
    'params' => array_merge($params, [
        'icons' => '@vendor/fortawesome/fontawesome-free/svgs/{family}/{name}.svg',
        'adminEmail' => 'admin@example.com',
        'shopName' => 'Ваш Магазин',
        'supportEmail' => 'support@example.com',
    ]),
];

// ========== ГЛОБАЛЬНАЯ ПРОВЕРКА АВТОРИЗАЦИИ (ИСПРАВЛЕНА) ==========
$config['on beforeAction'] = function ($event) {
    $route = Yii::$app->controller->route;
    
    // Определяем AJAX-запрос более точно
    $isAjax = Yii::$app->request->isAjax || 
              (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && 
               $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest') ||
              Yii::$app->request->get('_ajax') === '1';
    
    // AJAX-запросы всегда пропускаем (возвращаем JSON-ответы)
    if ($isAjax) {
        return true;
    }
    
    // Публичные маршруты (доступны без авторизации)
    $publicRoutes = [
        // Главные страницы
        'site/index',
        'site/catalog',
        'site/categories',
        'site/product',
        'site/about',
        'site/contact',
        'site/error',
        'site/service',
        'site/team',
        'site/pay-delivery',
        'site/sales',
        'site/messages',
        'site/search-products',
        // Авторизация
        'site/login',
        'site/signup',
        'site/logout',
        // Поиск
        'search/index',
        'search/autocomplete',
        // Корзина (GET запросы)
        'cart/index',
        'cart/ajax-index',
        'cart/add',
        'cart/ajax-add',
        'cart/ajax-update',
        'cart/ajax-remove',
    ];
    
    if (in_array($route, $publicRoutes)) {
        return true;
    }
    
    // Проверка для админки
    if (strpos($route, 'admin/') === 0) {
        if (Yii::$app->user->isGuest) {
            Yii::$app->response->redirect(['/site/login'])->send();
            Yii::$app->end();
        }
        
        if (Yii::$app->user->identity->role !== 'admin') {
            throw new \yii\web\ForbiddenHttpException('Доступ запрещен');
        }
        return true;
    }
    
    // Проверка для уведомлений
    if (strpos($route, 'notification/') === 0) {
        if (Yii::$app->user->isGuest) {
            // Если это AJAX-запрос на получение счетчика, возвращаем 0
            if ($route === 'notification/get-unread-count') {
                Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                Yii::$app->response->data = ['count' => 0];
                Yii::$app->response->send();
                Yii::$app->end();
            }
            Yii::$app->response->redirect(['/site/login'])->send();
            Yii::$app->end();
        }
        return true;
    }
    
    // Проверка для заказов
    if (strpos($route, 'order/') === 0) {
        if (Yii::$app->user->isGuest) {
            Yii::$app->response->redirect(['/site/login'])->send();
            Yii::$app->end();
        }
        return true;
    }
    
    // Проверка для профиля пользователя
    if (strpos($route, 'users/') === 0) {
        if (Yii::$app->user->isGuest) {
            Yii::$app->response->redirect(['/site/login'])->send();
            Yii::$app->end();
        }
        return true;
    }
    
    // Для всех остальных страниц - проверяем авторизацию
    if (Yii::$app->user->isGuest) {
        Yii::$app->response->redirect(['/site/login'])->send();
        Yii::$app->end();
    }
};

if (YII_ENV_DEV) {
    $config['bootstrap'][] = 'debug';
    $config['modules']['debug'] = [
        'class' => 'yii\debug\Module',
        'allowedIPs' => ['127.0.0.1', '::1'],
    ];

    $config['bootstrap'][] = 'gii';
    $config['modules']['gii'] = [
        'class' => 'yii\gii\Module',
        'allowedIPs' => ['127.0.0.1', '::1', '192.168.0.*'],
        'generators' => [
            'crud' => [
                'class' => 'yii\gii\generators\crud\Generator',
                'templates' => [
                    'siteTemplate' => '@app/views/templates/crud',
                    'default' => '@vendor/yiisoft/yii2-gii/src/generators/crud/default',
                ]
            ],
            'model' => [
                'class' => 'yii\gii\generators\model\Generator',
                'templates' => [
                    'siteTemplate' => '@app/views/templates/model',
                    'default' => '@vendor/yiisoft/yii2-gii/src/generators/model/default',
                ]
            ],
        ],
    ];
}

return $config;