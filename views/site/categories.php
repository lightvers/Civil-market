<?php

use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var array $categories */

$this->title = 'Категории товаров | Сивил-Маркет';
$this->registerMetaTag(['name' => 'description', 'content' => 'Все категории газового оборудования в интернет-магазине Сивил-Маркет. Газовые котлы, водонагреватели, радиаторы, дымоходы и другие товары для газоснабжения.']);

?>
<div class="titles">
    <h1>Все категории</h1>
</div>

<section class="top-items">
    <div class="catalog-cards">
        <?php foreach ($categories as $category): ?>
        <a href="<?= Url::to(['/site/catalog', 'category_id' => $category->id]) ?>" class="catalog-card" style="text-decoration: none;">
            <!-- Фоновое изображение -->
            <div class="catalog-card-bg" style="background-image: url('<?= $category->img ?: Yii::getAlias('@web/img/item.png') ?>');"></div>
            
            <!-- Полупрозрачный блок с текстом -->
            <div class="catalog-card-content">
                <h4 class="catalog-card-title"><?= Html::encode($category->name) ?></h4>
                <p class="catalog-card-description"><?= Html::encode($category->description) ?></p>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
</section>

<!-- Секция дополнительных услуг -->
<div class="titles">
    <h2>Дополнительные услуги</h2>
</div>
<section class="services-section">
    <div class="container">
        <div class="services-grid">
            <?php if (!empty($services)): ?>
                <?php foreach ($services as $service): ?>
                    <div class="service-item">
                        <div class="service-content">
                            <h3 class="service-name"><?= Html::encode($service->name) ?></h3>
                            <p class="service-desc"><?= Html::encode($service->description) ?></p>
                            <button class="slide-button" onclick="location.href='<?= Url::to(['/site/service', 'id' => $service->id]) ?>'">Подробнее</button>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="color: white; text-align: center; grid-column: 1 / -1; padding: 50px;">
                    <p>В данный момент услуги временно недоступны</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Слайдер с WebP и lazy loading -->
<div class="slider1">
    <div class="slider-container">
        <!-- Слайд 1 - с WebP и размерами -->
        <div class="slide">
            <picture>
                <source srcset="<?= Yii::getAlias('@web/img/slider/slide1.webp') ?>" type="image/webp">
                <img src="<?= Yii::getAlias('@web/img/slider/slide1.png') ?>" 
                     alt="Рекламный баннер" 
                     class="slide-image"
                     width="1335" 
                     height="608"
                     fetchpriority="high">
            </picture>
            <div class="slide-content">
                <h2 class="slide-title">Газовые котлы со склада</h2>
                <p class="slide-subtitle">Baxi ECO-4s 24F — 58 990 ₽ со скидкой<br>Vaillant turboTEC pro — 78 900 ₽<br>Bosch Gaz 6000 — 64 900 ₽</p>
                <a href="<?= Url::to(['/site/catalog']) ?>" class="slide-button">В каталог</a>
            </div>
        </div>
    </div>
</div>