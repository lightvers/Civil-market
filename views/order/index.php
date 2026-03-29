<?php

use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var array $orders */

$this->title = 'История заказов';
?>

<div class="titles">
    <h2><?= Html::encode($this->title) ?></h2>
</div>

<div class="container">
    <?php if (empty($orders)): ?>
        <div class="order-empty-section">
            <p class="order-empty-text">У вас пока нет заказов</p>
            <?= Html::a('Перейти в каталог', ['/site/catalog'], ['class' => 'admin-btn']) ?>
        </div>
    <?php else: ?>
        <div class="order-history-section">
            <table class="order-history-table">
                <thead>
                    <tr>
                        <th>№ заказа</th>
                        <th>Дата</th>
                        <th>Статус</th>
                        <th>Сумма</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><?= Html::encode($order->order_number) ?></td>
                        <td><?= Yii::$app->formatter->asDate($order->created_at) ?></td>
                        <td>
                            <span class="order-status-badge status-<?= $order->status_id ?>">
                                <?= Html::encode($order->status->name) ?>
                            </span>
                        </td>
                        <td><?= number_format($order->total_amount, 0, '.', ' ') ?> ₽</td>
                        <td>
                            <?= Html::a('Детали', ['/order/view', 'id' => $order->id], ['class' => 'admin-btn-small']) ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>