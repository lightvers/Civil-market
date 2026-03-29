<?php

use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */

$this->title = 'Заказ оформлен';
?>


<div class="container">
<div class="titles" style="margin-top: 50px;">
    <h2><?= Html::encode($this->title) ?></h2>
</div>

    <div class="order-success-section">
        
       <i class="fa-solid fa-check" style="color: #36A8E3; font-size: 60px;"></i>
        
        <h3 class="order-success-title">Спасибо за ваш заказ!</h3>
        
        <p class="order-success-text">
            Ваш заказ успешно оформлен. В ближайшее время с вами свяжется менеджер для подтверждения.
        </p>
        
        <div class="order-success-buttons">
            <?= Html::a('Продолжить покупки', ['/site/catalog'], ['class' => 'admin-btn']) ?>
            <?= Html::a('История заказов', ['/profile'], ['class' => 'admin-btn order-history-btn']) ?>
        </div>
    </div>
</div>