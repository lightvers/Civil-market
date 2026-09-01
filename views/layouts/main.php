<?php

/** @var yii\web\View $this */
/** @var string $content */

use yii\helpers\Html;
use yii\helpers\Url;
use sjaakp\icon\Icon;
use app\widgets\NotificationWidget;

$this->registerCsrfMetaTags();
$this->registerMetaTag(['charset' => Yii::$app->charset], 'charset');
$this->registerMetaTag(['name' => 'viewport', 'content' => 'width=device-width, initial-scale=1, shrink-to-fit=no']);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= Html::encode($this->title) ?></title>
    <?= Html::csrfMetaTags() ?>

    <!-- Подключаем Font Awesome 6 (бесплатно) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    
    <!-- КРИТИЧЕСКИЙ CSS -->
    <style>
        /* Стили для шапки и первого экрана */
        .header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 70px;
            background: #333;
            z-index: 1000;
        }
        .logo a { color: white; text-decoration: none; }
        .nav a { color: white; margin: 0 10px; text-decoration: none; }
        .slider { position: relative; width: 100%; overflow: hidden; }
        .slide-image { width: 100%; height: auto; }
        
        /* Стили для уведомлений */
        .notification-icon {
            position: relative;
            cursor: pointer;
        }
        .notification-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #dc3545;
            color: white;
            border-radius: 50%;
            padding: 2px 6px;
            font-size: 10px;
            font-weight: bold;
        }
        .dropdown-menu-notifications {
            width: 350px;
            max-height: 400px;
            overflow-y: auto;
        }
        .notification-item {
            white-space: normal;
            padding: 10px;
            border-bottom: 1px solid #eee;
        }
        .notification-item.unread {
            background-color: #f0f8ff;
        }
        .notification-item:hover {
            background-color: #f5f5f5;
        }
    </style>  
    
    <link rel="stylesheet" href="/css/style.css">
    <link rel="stylesheet" href="/css/order.css">
    
    <?php $this->head() ?>
</head>
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-K2DES1VRWY"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-K2DES1VRWY');
</script>
<body>
<?php $this->beginBody() ?>

<!-- Это подключит скрытый спрайт со всеми иконками -->
    <?= Icon::symbols($this) ?>

<!-- Yandex.Metrika counter -->
<script type="text/javascript">
    (function(m,e,t,r,i,k,a){
        m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
        m[i].l=1*new Date();
        for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j].src === r) { return; }}
        k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)
    })(window, document,'script','https://mc.yandex.ru/metrika/tag.js?id=107186349', 'ym');

    ym(107186349, 'init', {ssr:true, webvisor:true, clickmap:true, ecommerce:"dataLayer", referrer: document.referrer, url: location.href, accurateTrackBounce:true, trackLinks:true});
</script>
<noscript><div><img src="https://mc.yandex.ru/watch/107186349" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
<!-- /Yandex.Metrika counter -->

<!-- Шапка (header) -->
<header class="header">
    <div class="logo"><a href="<?= Url::to(['/site/index']) ?>">Сивил-Маркет</a></div>
    
    <div class="burger-menu">
        <span class="burger-line"></span>
        <span class="burger-line"></span>
        <span class="burger-line"></span>
    </div>
    
    <nav class="nav">
        <a href="<?= Url::to(['/site/index']) ?>" <?= Yii::$app->controller->route == 'site/index' ? 'style="color: #36A8E3"' : '' ?>>Главная</a>
        <a href="<?= Url::to(['/site/categories']) ?>" <?= Yii::$app->controller->route == 'site/categories' ? 'style="color: #36A8E3"' : '' ?>>Категории</a>
        <a href="<?= Url::to(['/site/catalog']) ?>" <?= Yii::$app->controller->route == 'site/catalog' ? 'style="color: #36A8E3"' : '' ?>>Каталог</a>
        <a href="<?= Url::to(['/site/contact']) ?>" <?= Yii::$app->controller->route == 'site/contact' ? 'style="color: #36A8E3"' : '' ?>>Контакты</a>
        <a href="<?= Url::to(['/site/about']) ?>" <?= Yii::$app->controller->route == 'site/about' ? 'style="color: #36A8E3"' : '' ?>>О нас</a>
        
        <!-- Пункт меню Профиль с проверкой авторизации -->
        <?php if (Yii::$app->user->isGuest): ?>
            <a href="<?= Url::to(['/site/login']) ?>" <?= Yii::$app->controller->route == 'site/login' ? 'style="color: #36A8E3"' : '' ?> class="pro">Профиль</a>
        <?php else: ?>
            <a href="<?= Url::to(['/users/index']) ?>" <?= Yii::$app->controller->route == 'users/index' ? 'style="color: #36A8E3"' : '' ?> class="pro">Профиль</a>
        <?php endif; ?>
    </nav>
    
    <div class="icons">
        <div class="search-container">
            <i class="fa-brands fa-sistrix" alt="Поиск" title="Поиск" style="font-size: 24px;"></i>
        </div>
        
        <a href="<?= Url::to(['/cart/index']) ?>" class="cart-icon-container" style="font-size: 20px; text-decoration: none; position: relative; display: inline-block;">
            <i class="fa-solid fa-basket-shopping" alt="Корзина" title="Корзина"></i>
            <?php 
            $cartCount = 0;
            if (!Yii::$app->user->isGuest) {
                $cart = \app\models\Cart::find()->where(['user_id' => Yii::$app->user->id])->one();
                if ($cart) {
                    $cartCount = $cart->getItemsCount();
                }
            }
            if ($cartCount > 0): ?>
                <span class="cart-badge"><?= $cartCount ?></span>
            <?php endif; ?>
        </a>       
        
        <!-- Уведомления -->
        <?php if (!Yii::$app->user->isGuest): ?>
            <?= NotificationWidget::widget() ?>
        <?php endif; ?>
        
        <?php if (Yii::$app->user->isGuest): ?>
            <!-- Для неавторизованных: иконка ведет на страницу входа -->
            <a href="<?= Url::to(['/site/login']) ?>" style="display: inline-block; text-decoration: none;">
                <i class="fa-regular fa-circle-user" style="font-size: 24px;" alt="Войти" title="Войти"></i>
            </a>
            <a class="cabinet" href="<?= Url::to(['/site/login']) ?>">Войти</a>
            <a class="cabinet" href="<?= Url::to(['/site/signup']) ?>" style="margin-left: 10px;">Зарегистрироваться</a>
        <?php else: ?>
            <div style="display: flex; align-items: center; gap: 10px">
                <!-- Для авторизованных: иконка ведет в профиль -->
                <a href="<?= Url::to(['/users/index']) ?>" style="display: flex; align-items: center; text-decoration: none;">
                     <i class="fa-regular fa-circle-user"  style="font-size: 24px;" alt="Профиль" title="Личный кабинет"></i>
                    <span style="color: white; margin: 0 10px;"><?= Html::encode(Yii::$app->user->identity->first_name) ?></span>
                </a>
                
                <?= Html::a('Выйти', ['/site/logout'], [
                    'class' => 'cabinet',
                    'data' => ['method' => 'post']
                ]) ?>
                
                <?php if (Yii::$app->user->identity->role == 'admin'): ?>
                    <a class="cabinet" href="<?= Url::to(['/admin/default/index']) ?>" style="margin-left: 15px;">Админ-панель</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</header>

<!-- Поле поиска вынесено отдельно после хедера -->
<div class="search-field">
    <input type="text" placeholder="Поиск товаров...">
    <button class="search-close">×</button>
</div>

<!-- Контент страницы -->
<div class="content-wrapper">
<main role="main">
    <?= $content ?>
</main>
</div>

<!-- Подвал (footer) -->
<footer class="footer">
    <div class="footer-container">
        <div class="footer-column">
            <h3>Навигация</h3>
            <ul>
                <li><a href="<?= Url::to(['/site']) ?>">Главная</a></li>
                <li><a href="<?= Url::to(['/site/categories']) ?>">Категории</a></li>
                <li><a href="<?= Url::to(['/site/catalog']) ?>">Каталог</a></li>
                <li><a href="<?= Url::to(['/site/about']) ?>">О нас</a></li>
                <li><a href="<?= Url::to(['/site/contact']) ?>">Контакты</a></li>
                <!-- Пункт Профиль в футере тоже можно сделать условным -->
                <?php if (Yii::$app->user->isGuest): ?>
                    <li><a href="<?= Url::to(['/site/login']) ?>">Вход / Регистрация</a></li>
                <?php else: ?>
                    <li><a href="<?= Url::to(['/users/index']) ?>">Личный кабинет</a></li>
                <?php endif; ?>
            </ul>
        </div>
        <div class="footer-column">
            <h3>Каталог</h3>
            <ul>
                <li><a href="<?= Url::to(['/site/catalog?category_id=1']) ?>">Газовые котлы</a></li>
                <li><a href="<?= Url::to(['/site/catalog?category_id=2']) ?>">Водонагреватели</a></li>
                <li><a href="<?= Url::to(['/site/catalog?category_id=3']) ?>">Радиаторы отопления</a></li>
                <li><a href="<?= Url::to(['/site/catalog?category_id=4']) ?>">Сигнализаторы газа</a></li>
            </ul>
        </div>
        <div class="footer-column">
    <h3>Контакты</h3>
    <div class="contact-info">
        <p class="contacts"  style="cursor: pointer; color: #91daff">г. Добрянка</p>
        <p class="contacts phone-number" data-phone="+380969906756" style="cursor: pointer; color: #91daff"> +38 (096) 990 67 56</p>
        <p class="contacts email-link" style="cursor: pointer; color: #91daff">logo@gmail.com</p>
        <span class="copy-tooltip" style="display: none; font-size: 12px; color: #91daff;">Скопировано!</span>
    </div>
</div>
    </div>
    <div class="footer-bottom">
        <p>&copy; 2026 Сивил-Маркет. Все права защищены.</p>
    </div>
</footer>

<?php
use yii\web\YiiAsset;
YiiAsset::register($this);
?>

<!-- jQuery (необходим для Bootstrap) -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>

<!-- Скрипты -->
<script src="<?= Url::to('@web/js/cart.js') ?>"></script>
<script src="<?= Url::to('@web/js/script.js') ?>"></script>

<!-- Скрипт для обновления уведомлений -->
<script>
// Функция для обновления количества непрочитанных уведомлений
function updateUnreadCount() {
    // Используем правильный URL через Yii
    var url = '<?= \yii\helpers\Url::to(['/notification/get-unread-count']) ?>';
    
    $.get(url, function(data) {
        var countElement = $('#notification-count');
        if (data.count > 0) {
            countElement.text(data.count).show();
        } else {
            countElement.hide();
        }
    }).fail(function() {
        console.log("Ошибка получения уведомлений");
    });
}

// Запуск при загрузке страницы
$(document).ready(function() {
    updateUnreadCount();
    // Обновляем каждые 30 секунд
    setInterval(updateUnreadCount, 30000); 
});

// Фоновая проверка просроченных заказов (каждые 30 секунд)
setInterval(function() {
    fetch('/order/check-all-status', {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.cancelled_count > 0) {
            console.log(`Отменено ${data.cancelled_count} просроченных заказов`);
            // Можно показать уведомление
            if (typeof showNotification === 'function') {
                showNotification(`Отменено ${data.cancelled_count} просроченных заказов`, 'warning');
            }
        }
    })
    .catch(error => console.error('Ошибка проверки заказов:', error));
}, 30000);
</script>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>