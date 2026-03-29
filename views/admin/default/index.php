<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Панель администратора';
?>

<div class="titles">
    <h2><?= Html::encode($this->title) ?></h2>
</div>

<div class="container" style="text-align: center;">
    <div style="margin: 40px 0;">
        <?= Html::a('Категории', ['/admin/category'], ['class' => 'admin-btn']) ?>
        <?= Html::a('Товары', ['/admin/product'], ['class' => 'admin-btn']) ?>
        <?= Html::a('Хар-ки товаров', ['/admin/product-spec'], ['class' => 'admin-btn']) ?>
        <?= Html::a('Статусы товаров', ['/admin/product-status'], ['class' => 'admin-btn']) ?>
        <?= Html::a('Заказы', ['/admin/order'], ['class' => 'admin-btn']) ?>
        <?= Html::a('Статусы заказов', ['/admin/order-status'], ['class' => 'admin-btn']) ?>
        <?= Html::a('Пользователи', ['/admin/users'], ['class' => 'admin-btn']) ?>
        <?= Html::a('Сообщения', ['/admin/contact-message'], ['class' => 'admin-btn']) ?>
    </div>
    
    <div style="background: #08101a; border: 1px solid #36A8E3; border-radius: 10px; padding: 20px;">
        <p style="color: white; margin: 0;">Выберите раздел для управления</p>
    </div>
</div>