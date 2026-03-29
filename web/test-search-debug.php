<?php
// web/test-search-debug.php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/bootstrap.php';

$config = require __DIR__ . '/../config/web.php';
$app = new yii\web\Application($config);

echo "<h2>Диагностика поиска</h2>";

$query = 'газ';
$searchTerm = '%' . $query . '%';

echo "<p>Поисковый запрос: <strong>" . htmlspecialchars($query) . "</strong></p>";
echo "<p>Search term: <strong>" . htmlspecialchars($searchTerm) . "</strong></p>";

// Проверяем соединение с БД
try {
    $db = Yii::$app->db;
    $db->open();
    echo "<p style='color:green'>✓ Подключение к БД успешно</p>";
} catch (Exception $e) {
    echo "<p style='color:red'>✗ Ошибка подключения: " . $e->getMessage() . "</p>";
}

// Метод 1: прямой SQL через Yii
echo "<h3>Метод 1: Прямой SQL через Yii::\$app->db</h3>";
$sql = "SELECT id, name, price FROM product WHERE name LIKE :searchTerm LIMIT 10";
$products = Yii::$app->db->createCommand($sql, [':searchTerm' => $searchTerm])->queryAll();
echo "Найдено товаров: " . count($products) . "<br>";
foreach ($products as $p) {
    echo "- ID: {$p['id']}, Название: {$p['name']}, Цена: {$p['price']}<br>";
}

// Метод 2: через ActiveRecord
echo "<h3>Метод 2: ActiveRecord Product::find()</h3>";
$products2 = Product::find()
    ->where(['like', 'name', $searchTerm])
    ->limit(10)
    ->all();
echo "Найдено товаров: " . count($products2) . "<br>";
foreach ($products2 as $p) {
    echo "- ID: {$p->id}, Название: {$p->name}, Цена: {$p->price}<br>";
}

// Проверяем все товары в базе
echo "<h3>Все товары в базе (первые 10):</h3>";
$allProducts = Product::find()->limit(10)->all();
foreach ($allProducts as $p) {
    echo "- ID: {$p->id}, Название: {$p->name}<br>";
}

// Проверяем кодировку
echo "<h3>Проверка кодировки:</h3>";
$encoding = Yii::$app->db->createCommand("SHOW VARIABLES LIKE 'character_set_connection'")->queryOne();
echo "character_set_connection: " . $encoding['Value'] . "<br>";

$encoding2 = Yii::$app->db->createCommand("SHOW VARIABLES LIKE 'collation_connection'")->queryOne();
echo "collation_connection: " . $encoding2['Value'] . "<br>";