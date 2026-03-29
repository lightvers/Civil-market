<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = $name;
?>

<div class="site-error">
    <!-- Заголовок страницы -->
    <div class="page-title">
        <div class="container">
            <h2>Ошибка 404</h2>
        </div>
    </div>

    <div class="container" style="text-align: center; padding: 50px 0;">
        <div style="max-width: 600px; margin: 0 auto;">
            <!-- Иллюстрация -->
            <div style="font-size: 150px; line-height: 1; color: #36A8E3; margin-bottom: 30px;">
                404
            </div>
            
            <h3 style="color: white; font-size: 32px; margin-bottom: 20px;">
                Страница не найдена
            </h3>
            
            <p style="color: #91daff; font-size: 18px; margin-bottom: 30px;">
                Извините, запрошенная страница не существует или была перемещена.
            </p>
            
            <!-- Кнопки -->
            <div style="display: flex; gap: 20px; justify-content: center; margin-bottom: 40px;">
                <?= Html::a('На главную', ['/'], [
                    'class' => 'view-all',
                    'style' => 'width: auto; padding: 15px 30px; margin: 0; text-decoration: none;'
                ]) ?>

            </div>
        </div>
    </div>
</div>