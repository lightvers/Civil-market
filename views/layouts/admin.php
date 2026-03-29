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
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?= Html::csrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?> | Админка</title>
    
    <!-- Подключаем твой главный CSS -->
    <link rel="stylesheet" href="<?= Url::to('@web/css/style.css') ?>">
    
    <?php $this->head() ?>
</head>
<body>
<?php $this->beginBody() ?>

<!-- Шапка админки -->
<header class="header">
    <div class="logo"><a href="<?= Url::to(['/site/index']) ?>">Сивил-Маркет</a></div>
    
    <div class="burger-menu">
        <span class="burger-line"></span>
        <span class="burger-line"></span>
        <span class="burger-line"></span>
    </div>
    
    <nav class="nav">
        <a href="<?= Url::to(['/admin/category']) ?>">Категории</a>
        <a href="<?= Url::to(['/admin/product']) ?>">Товары</a>
        <a href="<?= Url::to(['/admin/order']) ?>">Заказы</a>
        <a href="<?= Url::to(['/admin/users']) ?>">Пользователи</a>
        <a href="<?= Url::to(['/admin/contact-message']) ?>">Сообщения</a>
        <a href="<?= Url::to(['/site/index']) ?>">На сайт</a>
    </nav>
    
    <div class="icons">
        <span style="color: white; margin-right: 15px;">
            <?= Yii::$app->user->identity->first_name ?? '' ?>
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

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>