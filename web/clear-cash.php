<?php
require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/vendor/yiisoft/yii2/Yii.php';

$config = require __DIR__ . '/config/web.php';
$app = new yii\web\Application($config);

// Очищаем кеш
Yii::$app->cache->flush();

// Проверяем существование класса
if (class_exists('app\models\SignupForm')) {
    echo "✅ Класс SignupForm найден!<br>";
} else {
    echo "❌ Класс SignupForm НЕ найден!<br>";
    
    // Проверяем файл
    $file = __DIR__ . '/models/SignupForm.php';
    if (file_exists($file)) {
        echo "✅ Файл SignupForm.php существует<br>";
        echo "Путь: " . $file . "<br>";
        
        // Показываем первые несколько строк файла
        $lines = file($file);
        echo "<pre>";
        for ($i = 0; $i < min(10, count($lines)); $i++) {
            echo htmlspecialchars($lines[$i]);
        }
        echo "...</pre>";
    } else {
        echo "❌ Файл SignupForm.php НЕ существует по пути: " . $file . "<br>";
    }
}