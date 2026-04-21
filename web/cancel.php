<?php
// cancel.php - простой файл для отмены заказа

require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/vendor/yiisoft/yii2/Yii.php';

$config = require __DIR__ . '/config/web.php';
$app = new yii\web\Application($config);

// Проверка что пользователь админ
if (Yii::$app->user->isGuest || !Yii::$app->user->can('admin')) {
    die("Доступ запрещен");
}

// ID заказа из URL
$orderId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$orderId) {
    die("Укажите ID заказа: cancel.php?id=123");
}

echo "<h1>Отмена заказа #{$orderId}</h1>";

// Проверяем существует ли заказ
$order = Yii::$app->db->createCommand("SELECT * FROM `order` WHERE id = :id", [':id' => $orderId])->queryOne();

if (!$order) {
    die("Заказ не найден");
}

echo "<p>Заказ найден. Текущий статус: " . $order['status_id'] . "</p>";

if ($order['status_id'] == 4) {
    die("Заказ уже отменен");
}

if ($order['status_id'] == 3) {
    die("Нельзя отменить завершенный заказ");
}

// Получаем товары в заказе
$items = Yii::$app->db->createCommand("SELECT * FROM order_item WHERE order_id = :order_id", [':order_id' => $orderId])->queryAll();

echo "<h2>Товары в заказе:</h2>";
foreach ($items as $item) {
    echo "<p>Товар ID: {$item['product_id']}, количество: {$item['quantity']}</p>";
}

// Возвращаем товары на склад
$transaction = Yii::$app->db->beginTransaction();

try {
    foreach ($items as $item) {
        // Обновляем остаток
        $sql = "UPDATE product SET stock_quantity = stock_quantity + :quantity WHERE id = :product_id";
        Yii::$app->db->createCommand($sql, [
            ':quantity' => $item['quantity'],
            ':product_id' => $item['product_id']
        ])->execute();
        
        echo "<p>✓ Товар {$item['product_id']}: +{$item['quantity']} шт.</p>";
    }
    
    // Меняем статус заказа
    Yii::$app->db->createCommand("UPDATE `order` SET status_id = 4 WHERE id = :id", [':id' => $orderId])->execute();
    
    $transaction->commit();
    
    echo "<h2 style='color: green;'>✓ Заказ #{$orderId} успешно отменен! Товары возвращены на склад.</h2>";
    
} catch (Exception $e) {
    $transaction->rollBack();
    echo "<h2 style='color: red;'>Ошибка: " . $e->getMessage() . "</h2>";
}

echo "<br><a href='/admin/order/view?id={$orderId}'>Вернуться к заказу</a>";