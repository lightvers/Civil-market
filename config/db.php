<?php

return [
    'class' => 'yii\db\Connection',
    'dsn' => 'mysql:host=localhost;dbname=Civil-market',
    'username' => 'root',
    'password' => '',
    'charset' => 'utf8',
    'enableSchemaCache' => false,
    
    // Устанавливаем MySQL в UTC
    'attributes' => [
        PDO::ATTR_STRINGIFY_FETCHES => false,
    ],
    'on afterOpen' => function($event) {
        $event->sender->createCommand("SET time_zone = '+00:00'")->execute();
    },
];