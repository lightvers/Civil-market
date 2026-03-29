<?php

use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\Service $service */

$this->title = Html::encode($service->name) . ' | Услуги | Сивил-Маркет';
$this->registerMetaTag(['name' => 'description', 'content' => Html::encode($service->description) . ' Профессиональные услуги по установке, ремонту и обслуживанию газового оборудования в Добрянке и Пермском крае.']);
$this->registerCssFile('@web/css/service.css');
?>

<div class="titles">
    <h2><?= Html::encode($service->name) ?></h2>
</div>

<div class="container">
    <div class="service-back-link">
        <?= Html::a('← Назад на главную', ['/site/index'], ['class' => 'btn-back']) ?>
    </div>

    <div class="service-card">
        <div class="service-card__grid">
            <div class="service-card__info">
                <h3 class="service-card__title"><?= Html::encode($service->name) ?></h3>
                <p class="service-card__description"><?= Html::encode($service->description) ?></p>
                <p class="service-card__description">Телефон для связи: +79999999999</p>
            </div>
            <div class="service-card__icon">
                <div class="service-card__circle">
                    <i class="fa-solid fa-screwdriver-wrench" style="font-size: 80px"></i>
                </div>
            </div>
        </div>
    </div>
</div>