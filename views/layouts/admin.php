<?php
use yii\web\YiiAsset;
YiiAsset::register($this);
/** @var yii\web\View $this */
/** @var string $content */

use yii\helpers\Html;
use yii\helpers\Url;
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <?= Html::csrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?> | Админка</title>
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <!-- Подключаем твой главный CSS -->
    <link rel="stylesheet" href="<?= Url::to('@web/css/style.css') ?>">
    
    <style>
        /* Адаптивные стили для админки - основные цвета */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: #08101a;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        .header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 60px;
            background: #02234d;
            border-bottom: 1px solid #36a8e3;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            z-index: 1000;
        }
        
        .logo a {
            color: #36a8e3;
            font-size: 18px;
            font-weight: bold;
            text-decoration: none;
        }
        
        /* Навигация для десктопа */
        .nav-admin {
            display: flex;
            gap: 40px;
        }
        
        .nav-admin a {
            color: white;
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .nav-admin a:hover {
            color: #36a8e3;
        }
        
        /* Бургер меню */
        .burger-menu {
            display: none;
            flex-direction: column;
            cursor: pointer;
            gap: 5px;
            z-index: 1001;
        }
        
        .burger-line {
            width: 25px;
            height: 3px;
            background: white;
            transition: 0.3s;
        }
        
        .burger-menu.active .burger-line:nth-child(1) {
            transform: rotate(45deg) translate(5px, 6px);
        }
        
        .burger-menu.active .burger-line:nth-child(2) {
            opacity: 0;
        }
        
        .burger-menu.active .burger-line:nth-child(3) {
            transform: rotate(-45deg) translate(5px, -6px);
        }
        
        /* Бургер выпадающее меню */
        .burger-dropdown {
            display: none;
            position: fixed;
            top: 60px;
            left: 0;
            width: 100%;
            background: #001530;
            border-bottom: 1px solid #36a8e3;
            z-index: 999;
            flex-direction: column;
        }
        
        .burger-dropdown a {
            padding: 15px 20px;
            color: white;
            text-decoration: none;
            border-bottom: 1px solid #36a8e3;
            text-align: center;
        }
        
        .burger-dropdown a:hover {
            background: rgba(54, 168, 227, 0.2);
            color: #36a8e3;
        }
        
        .burger-dropdown a:last-child {
            border-bottom: none;
        }
        
        .burger-menu.active + .burger-dropdown,
        .burger-dropdown.active {
            display: flex;
        }
        
        /* Иконки справа */
        .icons {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .cabinet {
            color: white;
            text-decoration: none;
            padding: 5px 10px;
            border-radius: 6px;
            transition: 0.3s;
        }
        
        .cabinet:hover {
            background: #36a8e3;
            color: white;
        }
        
        /* Контент */
        .container {
            margin-top: 50px;
            flex: 1;
        }
        
        /* Футер */
        .footer {
            background: #001530;
            border-top: 1px solid #36a8e3;
            padding: 30px 20px 15px;
            margin-top: 40px;
        }
        
        .footer-container {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .footer-column h3 {
            color: #36a8e3;
            margin-bottom: 15px;
            font-size: 16px;
        }
        
        .footer-column ul {
            list-style: none;
        }
        
        .footer-column ul li {
            margin-bottom: 8px;
        }
        
        .footer-column ul li a {
            color: #fff;
            text-decoration: none;
            font-size: 14px;
        }
        
        .footer-column ul li a:hover {
            color: #36a8e3;
        }
        
        .contact-info p {
            color: #fff;
            font-size: 14px;
            margin-bottom: 5px;
        }
        
        /* ===== АДАПТИВ ===== */
        @media (max-width: 768px) {
            .nav-admin {
                display: none;
            }
            
            .burger-menu {
                display: flex;
            }
            
            .icons span {
                display: none;
            }
            
            .footer-container {
                flex-direction: column;
                text-align: center;
                gap: 20px;
            }
            
            .container {
                padding: 15px;
                margin-top: 60px;
            }
        }
        
        @media (max-width: 480px) {
            .header {
                padding: 0 15px;
            }
            
            .logo a {
                font-size: 14px;
            }
            
            .cabinet {
                font-size: 12px;
            }
            
            .container {
                padding: 10px;
                margin-top: 60px;
            }
            
            .burger-dropdown a {
                padding: 12px 15px;
                font-size: 14px;
            }
        }
        
    </style>
    
    <?php $this->head() ?>
</head>
<body>
<?php $this->beginBody() ?>

<!-- Шапка админки -->
<header class="header">
    <div class="logo"><a href="<?= Url::to(['/site/index']) ?>">Сивил-Маркет</a></div>
    
    <div class="burger-menu" id="burgerMenu">
        <span class="burger-line"></span>
        <span class="burger-line"></span>
        <span class="burger-line"></span>
    </div>
    
    <!-- Бургер выпадающее меню -->
    <div class="burger-dropdown" id="burgerDropdown">
        <a href="<?= Url::to(['/admin/category']) ?>">Категории</a>
        <a href="<?= Url::to(['/admin/product']) ?>">Товары</a>
        <a href="<?= Url::to(['/admin/order']) ?>">Заказы</a>
        <a href="<?= Url::to(['/admin/users']) ?>">Пользователи</a>
        <a href="<?= Url::to(['/admin/contact-message']) ?>">Сообщения</a>
        <a href="<?= Url::to(['/admin/product-spec']) ?>">Хар-ки товаров</a>
        <a href="<?= Url::to(['/site/index']) ?>">На сайт</a>
        <a href="<?= Url::to(['/site/logout']) ?>" data-method="post">Выйти</a>
    </div>
    
    <nav class="nav-admin">
        <a href="<?= Url::to(['/admin/category']) ?>">Категории</a>
        <a href="<?= Url::to(['/admin/product']) ?>">Товары</a>
        <a href="<?= Url::to(['/admin/order']) ?>">Заказы</a>
        <a href="<?= Url::to(['/admin/users']) ?>">Пользователи</a>
        <a href="<?= Url::to(['/admin/contact-message']) ?>">Сообщения</a>
        <a href="<?= Url::to(['/site/index']) ?>">На сайт</a>
    </nav>
    
    <div class="icons">
        <span style="color: white;">
            <?= Yii::$app->user->identity->first_name ?? 'Админ' ?>
        </span>
        <?= Html::a('Выйти', ['/site/logout'], [
            'class' => 'cabinet',
            'data' => ['method' => 'post']
        ]) ?>
    </div>
</header>

<!-- Контент -->
<main class="container">
    <?= $content ?>
</main>

<!-- Подвал -->
<footer class="footer">
    <div class="footer-container">
        <div class="footer-column">
            <h3>Навигация</h3>
            <ul>
                <li><a href="<?= Url::to(['/admin/category']) ?>">Категории</a></li>
                <li><a href="<?= Url::to(['/admin/product']) ?>">Товары</a></li>
                <li><a href="<?= Url::to(['/admin/order']) ?>">Заказы</a></li>
            </ul>
        </div>
        <div class="footer-column">
            <h3>Управление</h3>
            <ul>
                <li><a href="<?= Url::to(['/admin/users']) ?>">Пользователи</a></li>
                <li><a href="<?= Url::to(['/admin/product-spec']) ?>">Хар-ки товаров</a></li>
            </ul>
        </div>
        <div class="footer-column">
            <h3>Контакты</h3>
            <div class="contact-info">
                <p>Админ-панель</p>
                <p><?= date('Y') ?></p>
            </div>
        </div>
    </div>
</footer>

<script src="<?= Url::to('@web/js/script.js') ?>"></script>

<script>
// Бургер меню
document.addEventListener('DOMContentLoaded', function() {
    var burgerMenu = document.getElementById('burgerMenu');
    var burgerDropdown = document.getElementById('burgerDropdown');
    
    if (burgerMenu && burgerDropdown) {
        burgerMenu.addEventListener('click', function(e) {
            e.stopPropagation();
            burgerMenu.classList.toggle('active');
            burgerDropdown.classList.toggle('active');
        });
        
        // Закрытие при клике вне меню
        document.addEventListener('click', function(e) {
            if (!burgerMenu.contains(e.target) && !burgerDropdown.contains(e.target)) {
                burgerMenu.classList.remove('active');
                burgerDropdown.classList.remove('active');
            }
        });
    }
});
</script>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>