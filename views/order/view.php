<?php

use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\Order $order */
/** @var app\models\OrderItem[] $items */

$this->title = 'Заказ №' . $order->order_number;
$this->registerCssFile('@web/css/order.css');
?>

<div class="titles">
    <h2>Заказ №<?= Html::encode($order->order_number) ?></h2>
</div>

<div class="container">
    <div class="order-container">
        <!-- Информация о заказе -->
        <div class="info-grid">
            <div class="info-section">
                <h3>Информация о заказе</h3>
                <p><strong>Номер заказа:</strong> <?= Html::encode($order->order_number) ?></p>
                <p><strong>Дата заказа:</strong> <?= Yii::$app->formatter->asDate($order->created_at) ?></p>
                <p><strong>Статус:</strong> 
                    <span class="status-badge status-<?= $order->status_id ?>">
                        <?= Html::encode($order->status->name) ?>
                    </span>
                </p>
            </div>
        </div>

        <!-- Товары в заказе -->
        <h3 class="items-title">Товары в заказе</h3>
        <table class="items-table">
            <thead>
                <tr>
                    <th>Товар</th>
                    <th>Цена</th>
                    <th>Количество</th>
                    <th class="text-right">Сумма</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= Html::encode($item->product->name ?? 'Товар удален') ?></td>
                    <td><?= number_format($item->price, 0, '.', ' ') ?> ₽</td>
                    <td><?= $item->quantity ?> шт.</td>
                    <td class="text-right"><?= number_format($item->price * $item->quantity, 0, '.', ' ') ?> ₽</td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" class="text-right"><strong>Итого:</strong></td>
                    <td class="text-right total-price"><?= number_format($order->total_amount, 0, '.', ' ') ?> ₽</td>
                </tr>
            </tfoot>
        </table>
        
        <div class="back-link">
            <?= Html::a('← Вернуться в профиль', ['/profile'], ['class' => 'btn-default']) ?>
        </div>
    </div>
</div>

<style>
/* Стили для info-section - растягивание на всю ширину */
.info-grid {
    display: block;
    width: 100%;
}

.info-section {
    background: rgba(54, 168, 227, 0.1);
    border-radius: 8px;
    padding: 20px;
    width: 100%;
    display: block;
    box-sizing: border-box;
    margin: 0;
}

/* Дополнительные стили для контейнера, если нужно */
.order-container {
    width: 100%;
    max-width: 100%;
}

.container {
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 15px;
    box-sizing: border-box;
}

/* Адаптив для мобильных */
@media (max-width: 768px) {
    .info-section {
        padding: 15px;
    }
}
</style>