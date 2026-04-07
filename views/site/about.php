<?php

use yii\helpers\Url;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\ContactMessage[] $messages */

$this->title = 'О компании | Сивил-Маркет';
$this->registerMetaTag(['name' => 'description', 'content' => 'Информация о компании Сивил-Маркет. 14 лет на рынке газового оборудования. Тысячи довольных клиентов. Сертифицированные товары, профессиональный монтаж, гарантия на всё.']);
?>

<!-- Заголовок страницы -->
<div class="titles">
    <h1>О компании</h1>
</div>

<!-- Секция "О компании" -->
<section class="about-section">
    <div class="container">
        <div class="about-card">
            <p>"Сивил-Маркет" — ваш надежный партнер в сфере газового оборудования. Работаем с 2010 года, тысячи довольных клиентов.</p>
            <p>Предлагаем только сертифицированное оборудование, профессиональный монтаж и обслуживание.</p>
        </div>
    </div>
</section>

<!-- Наши преимущества -->
<div class="titles">
    <h2>Почему мы?</h2>
</div>
<section class="about-section">
    <div class="container">
        <div class="about-card">
            <p>ООО «Сивил-Маркет» основано в 2010 году в Добрянке. Основное направление — продажа газового оборудования для отопления частных домов и квартир.</p>
            
            <p><strong>Цифры и факты:</strong></p>
            <ul>
                <li>14 лет работы на рынке (2010-2026)</li>
                <li>5 023 клиента за все время</li>
                <li>28 товаров в каталоге</li>
                <li>8 категорий оборудования</li>
                <li>12 брендов в ассортименте: Baxi, Vaillant, Bosch, Navien, Protherm, Ariston, Electrolux, Thermex, Global, Rifar, Kermi, Valtec</li>
                <li>Сертификаты соответствия на все товары</li>
                <li>Лицензия МЧС на монтаж газового оборудования №123-456</li>
            </ul>
            
            <p><strong>Услуги:</strong> монтаж газовых котлов (от 5 000 руб.), ремонт плит (от 1 500 руб.), ежегодное техническое обслуживание (от 3 000 руб.).</p>
            
            <p><strong>Гарантия:</strong> на оборудование — от 1 до 3 лет (зависит от бренда), на монтажные работы — 2 года.</p>
        </div>
    </div>
</section>

<div class="titles">
    <h2>Что говорят о нас</h2>
</div>

<!-- Секция с отзывами -->
<section class="reviews-section">
    <div class="container">
        <div class="reviews-grid">
            <?php if (!empty($messages)): ?>
                <?php foreach ($messages as $message): ?>
                    <div class="review-card">
                        <div class="review-header">
                            <span class="review-name">
                                <i class="fas fa-user"></i> <?= Html::encode($message->name) ?>
                            </span>
                            <span class="review-date">
                                <i class="far fa-calendar-alt"></i> <?= Yii::$app->formatter->asDate($message->created_at, 'dd.MM.yyyy') ?>
                            </span>
                        </div>
                        
                        <div class="review-subject">
                            <i class="fas fa-tag"></i> <?= Html::encode($message->subject) ?>
                        </div>
                        
                        <div class="review-body-container">
                            <div class="review-body">
                                <?= nl2br(Html::encode($message->body)) ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-reviews">
                    <i class="fas fa-comments" style="font-size: 48px; color: #36A8E3; margin-bottom: 20px;"></i>
                    <h3>Пока нет отзывов</h3>
                    <p>Будьте первым, кто оставит отзыв о нашей работе!</p>
                    <a href="<?= Url::to(['/site/contact']) ?>" class="view-all" style="display: inline-block; margin-top: 20px;">
                        Написать сообщение
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Подключаем Font Awesome для иконок -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">


<style>
/* Стили для отзывов со скроллом */
.review-body-container {
    margin-top: 15px;
    width: 100%;
    overflow: hidden; /* Предотвращаем выход за пределы */
}

.review-body {
    font-size: 14px;
    line-height: 1.6;
    color: #d4d4d4;
    max-height: 150px;
    overflow-y: auto;  /* Только вертикальный скролл */
    overflow-x: hidden; /* Убираем горизонтальный скролл */
    padding-right: 10px;
    word-wrap: break-word; /* Перенос длинных слов */
    word-break: break-word; /* Принудительный перенос */
    white-space: normal; /* Обычный перенос строк */
    width: 100%;
    box-sizing: border-box;
}

/* Стилизация вертикального скроллбара */
.review-body::-webkit-scrollbar {
    width: 6px;
    height: 6px;
}

.review-body::-webkit-scrollbar-thumb {
    background: #36A8E3;
    border-radius: 10px;
}

.review-body::-webkit-scrollbar-thumb:hover {
    background: #6bc4ff;
}

/* Также проверьте карточку отзыва */
.review-card {
    overflow: hidden; /* Чтобы ничего не вылезало */
    word-wrap: break-word;
}
</style>