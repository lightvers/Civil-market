<?php

$params = require __DIR__ . '/params.php';
$db = require __DIR__ . '/db.php';

$config = [
    'id' => 'basic',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'language' => 'ru-RU', // Добавляем русский язык
    'sourceLanguage' => 'en-US', // Исходный язык
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
    ],
    'components' => [
        'request' => [
            'cookieValidationKey' => 'OnFtrYXGdQDMomVgDgIMIhW8QkLnYV7T',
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
        'mailer' => [
            'class' => \yii\symfonymailer\Mailer::class,
            'viewPath' => '@app/mail',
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
        'captcha' => [
            'class' => 'yii\captcha\Captcha',
            'fontFile' => '@app/web/fonts/arial.ttf',
        ],
        'db' => $db,
        // Добавляем компонент для переводов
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
                // Главная
                '' => 'site/index',
                'search' => 'search/index',
                'search/autocomplete' => 'search/autocomplete',
                'product/<id:\d+>' => 'site/product',
                'catalog/<category_id:\d+>' => 'site/catalog',
                
                // Статические страницы
                'about' => 'site/about',
                'contact' => 'site/contact',
                'login' => 'site/login',
                'signup' => 'site/signup',
                'logout' => 'site/logout',
                'catalog' => 'site/catalog',
                'categories' => 'site/categories',
                'product/<id:\d+>' => 'site/product',
                
                // Корзина
                'cart' => 'cart/index',
                'cart/add' => 'cart/add',
                'cart/ajax-add' => 'cart/ajax-add',
                'cart/ajax-update' => 'cart/ajax-update',
                'cart/ajax-remove' => 'cart/ajax-remove',
                'cart/ajax-index' => 'cart/ajax-index',
                
                // Заказы
                'order' => 'order/index',
                'order/create' => 'order/create',
                'order/confirm' => 'order/confirm',
                'order/success' => 'order/success',
                
                // Админка
                'admin' => 'admin/default/index',
                'admin/<controller:\w+>' => 'admin/<controller>/index',
                'admin/<controller:\w+>/<action:\w+>' => 'admin/<controller>/<action>',
                'admin/<controller:\w+>/<action:\w+>/<id:\d+>' => 'admin/<controller>/<action>',
                
                // Пользовательский раздел
                'profile' => 'users/index',
                'profile/orders' => 'users/orders',
                'profile/edit' => 'users/edit',
            ],
        ],
    ],
    'params' => array_merge($params, [
        'icons' => '@vendor/fortawesome/font-awesome-free/svgs/{family}/{name}.svg',
    ]),
];

// Глобальная проверка для админки и корзины
$config['on beforeAction'] = function ($event) {
    $route = Yii::$app->controller->route;
    
    // Пропускаем все AJAX-запросы (ЭТО САМОЕ ВАЖНОЕ!)
    if (Yii::$app->request->isAjax) {
        return true;
    }
    
    // Пропускаем страницы входа и регистрации
    $allowedRoutes = [
        'site/login', 
        'site/signup', 
        'site/error',
        'site/contact', 
        'site/about', 
        'site/index',
        'site/catalog',
        'site/categories',
        'site/product',
        'cart/index',
        'search/index',
        'site/logout'
    ];
    if (in_array($route, $allowedRoutes)) {
        return true;
    }
    
    // Проверяем админские маршруты
    if (strpos($route, 'admin/') === 0) {
        if (Yii::$app->user->isGuest) {
            Yii::$app->response->redirect(['/site/login'])->send();
            Yii::$app->end();
        }
        
        if (Yii::$app->user->identity->role !== 'admin') {
            throw new \yii\web\ForbiddenHttpException('Доступ запрещен');
        }
    }
    
    // Для всех остальных страниц проверяем авторизацию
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