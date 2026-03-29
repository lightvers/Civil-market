<?php

use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var array $categories */
/** @var array $popularProducts */
/** @var array $services */

$this->title = 'Интернет-магазин газового оборудования | Сивил-Маркет';
$this->registerMetaTag(['name' => 'description', 'content' => 'Купить газовое оборудование в интернет-магазине Сивил-Маркет. Газовые котлы, водонагреватели, радиаторы, дымоходы, сигнализаторы газа. Доставка по всей России.']);

// Оптимизация: предзагрузка критических ресурсов
$this->registerLinkTag(['rel' => 'preload', 'as' => 'image', 'href' => Yii::getAlias('@web/img/slider/slide1.webp'), 'fetchpriority' => 'high']);
$this->registerLinkTag(['rel' => 'preload', 'as' => 'font', 'href' => Yii::getAlias('@web/fonts/Comfortaa/Comfortaa.ttf'), 'crossorigin' => true]);
?>

<!-- Слайдер с WebP и lazy loading -->
<div class="slider">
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
                <a href="#top-item" class="slide-button">Смотреть все</a>
            </div>
        </div>
        
        <!-- Слайд 2 - с lazy loading -->
        <div class="slide">
            <picture>
                <source srcset="<?= Yii::getAlias('@web/img/slider/slide2.webp') ?>" type="image/webp">
                <img src="<?= Yii::getAlias('@web/img/slider/slide2.jpg') ?>" 
                     alt="Специальные предложения" 
                     class="slide-image"
                     width="1335" 
                     height="608"
                     loading="lazy">
            </picture>
            <div class="slide-content">
                <h2 class="slide-title">Монтаж газовых котлов</h2>
                <p class="slide-subtitle">Установка котла — от 5 000 ₽<br>Техническое обслуживание — от 3 000 ₽/год<br>Ремонт плит — от 1 500 ₽</p>
                <a href="#service-section" class="slide-button">Смотреть услуги</a>
            </div>
        </div>
        
        <!-- Слайд 3 - с lazy loading -->
        <div class="slide">
            <picture>
                <source srcset="<?= Yii::getAlias('@web/img/slider/slide3.webp') ?>" type="image/webp">
                <img src="<?= Yii::getAlias('@web/img/slider/slide3.jpg') ?>" 
                     alt="Новые поступления" 
                     class="slide-image"
                     width="1335" 
                     height="608"
                     loading="lazy">
            </picture>
            <div class="slide-content">
                <h2 class="slide-title">Водонагреватели</h2>
                <p class="slide-subtitle">Electrolux EWH 80 Formax — 15 990 ₽<br>Thermex Flat Plus 50 — 18 990 ₽<br>Газовая колонка Neva 4511 — 11 290 ₽</p>
                <a href="<?= Url::to(['/site/catalog']) ?>" class="slide-button">В каталог</a>
            </div>
        </div>
        
        <!-- Слайд 4 - с lazy loading -->
        <div class="slide">
            <picture>
                <source srcset="<?= Yii::getAlias('@web/img/slider/slide4.webp') ?>" type="image/webp">
                <img src="<?= Yii::getAlias('@web/img/slider/slide4.jpg') ?>" 
                     alt="Бесплатная доставка" 
                     class="slide-image"
                     width="1335" 
                     height="608"
                     loading="lazy">
            </picture>
            <div class="slide-content">
                <h2 class="slide-title">Обратная связь</h2>
                <p class="slide-subtitle">Заполните форму обратной связи прямо на сайте</p>
                <a href="<?= Url::to(['/site/contact']) ?>" class="slide-button">Написать</a>
            </div>
        </div>
    </div>
    
    <!-- Кнопки навигации с кешируемыми иконками -->
    <button class="slider-nav slider-prev">
        <i class="fa-solid fa-angle-left"  alt="Предыдущий слайд" style="font-size: 60px"></i>
    </button>
    <button class="slider-nav slider-next">
        <i class="fa-solid fa-angle-right"  alt="Следующий слайд" style="font-size: 60px"></i>
    </button>
    
    <!-- Индикаторы -->
    <div class="slider-indicators">
        <span class="indicator active" data-slide="0"></span>
        <span class="indicator" data-slide="1"></span>
        <span class="indicator" data-slide="2"></span>
        <span class="indicator" data-slide="3"></span>
    </div>
</div>

<div class="titles">
    <h2>Категории товаров</h2>
</div>

<!-- Секция категорий -->
<section class="popular-products">
    <div class="container">
        <div class="products-grid">
            <?php if (!empty($categories)): ?>
                <?php foreach ($categories as $category): ?>
                <a href="<?= Url::to(['/site/catalog', 'category_id' => $category->id]) ?>" style="text-decoration: none;">
                    <div class="product-card">
                        <div class="product-icon"></div>
                        <h3 class="product-name"><?= Html::encode($category->name) ?></h3>
                        <p class="product-description"><?= Html::encode($category->description) ?></p>
                    </div>
                </a>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="color: white; text-align: center; grid-column: 1 / -1;">
                    Категории временно отсутствуют
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php if (!empty($popularProducts)): ?>
<div class="titles">
    <h1>Популярные товары</h1>
</div>

<!-- Секция популярных товаров с оптимизированными картинками -->
<section class="top-items" id="top-item">
    
    <div class="catalog-cards1">
        <?php foreach ($popularProducts as $product): ?>
        <div class="catalog-card">
            <h4><?= Html::encode($product->name) ?></h4>
            <div class="arrows">
                <?php if ($product->image_url): ?>
                    <img class="item" 
                         src="<?= $product->image_url ?>" 
                         alt="<?= Html::encode($product->name) ?>" 
                         title="<?= Html::encode($product->name) ?>"
                         width="330" 
                         height="200"
                         loading="lazy">
                <?php else: ?>
                    <img class="item" 
                         src="<?= Yii::getAlias('@web/img/item.png') ?>" 
                         alt="Товар" 
                         title="Товар"
                         width="330" 
                         height="200"
                         loading="lazy">
                <?php endif; ?>
            </div>
            <div class="price" style="color: #FF6637; font-size: 20px; margin: 10px 0;">
                <?= number_format($product->price, 0, '.', ' ') ?> ₽
            </div>
            <a href="<?= Url::to(['/site/product', 'id' => $product->id]) ?>">
                <button>Подробнее</button> 
            </a>
        </div>
        <?php endforeach; ?>
     
    </div>
    <!-- Кнопка вне flex-контейнера -->
    <div style="max-width: 1300px; margin: 30px auto 0; padding: 0 20px;">
        <a href="<?= Url::to(['/site/catalog']) ?>" style="display: block;">
            <button class="view-all">Все товары</button>
        </a>
    </div>
</section>
<?php endif; ?>

<!-- Секция дополнительных услуг -->
<div class="titles">
    <h2>Дополнительные услуги</h2>
</div>

<section class="services-section" id="service-section">
    <div class="container">
        <div class="services-grid">
            <?php if (!empty($services)): ?>
                <?php foreach ($services as $service): ?>
    <a href="<?= Url::to(['/site/service', 'id' => $service->id]) ?>" class="service-item-link" style="text-decoration: none;">
        <div class="service-item">
            <div class="service-content">
                <h3 class="service-name"><?= Html::encode($service->name) ?></h3>
                <p class="service-desc"><?= Html::encode($service->description) ?></p>
                <button class="slide-button">Подробнее</button>
            </div>
        </div>
    </a>
<?php endforeach; ?>
            <?php else: ?>
                <div style="color: white; text-align: center; grid-column: 1 / -1; padding: 50px;">
                    <p>В данный момент услуги временно недоступны</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<div class="titles">
    <h2>Наши адреса</h2>
</div>

<!-- Секция с картой - оптимизированная -->
<section class="map-section">
    <div class="container">
        <div class="map-container">
            <div class="interactive-map">
                <iframe 
                    src="https://www.openstreetmap.org/export/embed.html?bbox=56.3508,58.4325,56.4508,58.4925&layer=mapnik&marker=58.4624764,56.4007589"
                    width="100%"
                    height="400" 
                    style="border: none; border-radius: 15px;"
                    loading="lazy"
                    title="Карта магазинов">
                </iframe>
            </div>
            <div class="map-info">
                <h3>Наши магазины</h3>
                <div class="address-list">
                    <div class="address-item">
                        <h4>Центральный магазин</h4>
                        <p>г. Добрянка, ул. Примерная, д. 123</p>
                        <p>Телефон: +7 (495) 123-45-67</p>
                        <p>Время работы: 9:00 - 21:00</p>
                    </div>
                    <div class="address-item">
                        <h4>Филиал на западе</h4>
                        <p>г. Добрянка, пр-т Западный, д. 456</p>
                        <p>Телефон: +7 (495) 765-43-21</p>
                        <p>Время работы: 10:00 - 20:00</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

