<?php

use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\Users $user */
/** @var array $orders */

$this->title = 'Личный кабинет';
$this->registerCssFile('@web/css/order.css');
?>

<div class="titles">
    <h2><?= Html::encode($this->title) ?></h2>
</div>

<div class="container">
    <!-- Информация о пользователе -->
    <div class="profile-data">
        <h3 class="profile-data__title">Мои данные</h3>
        
        <div class="profile-data__grid">
            <div>
                <p class="profile-data__label">Имя</p>
                <p class="profile-data__value"><?= Html::encode($user->first_name) ?></p>
            </div>
            <div>
                <p class="profile-data__label">Фамилия</p>
                <p class="profile-data__value"><?= Html::encode($user->last_name) ?></p>
            </div>
            <div>
                <p class="profile-data__label">Телефон</p>
                <p class="profile-data__value"><?= Html::encode($user->phone) ?></p>
            </div>
            <div>
                <p class="profile-data__label">Email</p>
                <p class="profile-data__value"><?= $user->email ? Html::encode($user->email) : '—' ?></p>
            </div>
        </div>
    </div>
    
    <!-- История заказов -->
    <div class="profile-orders">
        <h3 class="profile-orders__title">История заказов</h3>
        
        <?php if (empty($orders)): ?>
            <div class="profile-orders__empty">
                <p class="profile-orders__empty-text">У вас пока нет заказов</p>
                <?= Html::a('Перейти в каталог', ['/site/catalog'], ['class' => 'admin-btn']) ?>
            </div>
        <?php else: ?>
            <table class="profile-orders__table">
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
                            <span class="order-status order-status--<?= 
                                $order->status_id == 1 ? 'new' : 
                                ($order->status_id == 2 ? 'processing' : 
                                ($order->status_id == 3 ? 'completed' : 'cancelled')) 
                            ?>">
                                <?= Html::encode($order->status->name) ?>
                            </span>
                        </td>
                        <td><?= number_format($order->total_amount, 0, '.', ' ') ?> ₽</td>
                        <td>
                            <?= Html::a('Подробнее', ['/order/view', 'id' => $order->id], ['class' => 'profile-orders__details-btn']) ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
    
    <!-- Кнопка выхода -->
    <div class="logout-container">
        <?= Html::a(
            '<i class="fas fa-sign-out-alt"></i> Выйти из аккаунта', 
            ['/site/logout'], 
            [
                'class' => 'logout-btn',
                'data-method' => 'post',
                'data-confirm' => 'Вы уверены, что хотите выйти?'
            ]
        ) ?>
    </div>
</div>

<!-- Подключаем Font Awesome для иконок -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

<style>

</style>