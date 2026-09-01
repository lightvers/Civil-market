<?php

use yii\bootstrap5\Html;
use yii\bootstrap5\ActiveForm;

$this->title = 'Контакты | Сивил-Маркет';
$this->registerMetaTag(['name' => 'description', 'content' => 'Компания Сивил-Маркет с 2010 года продает газовое оборудование. 5000+ клиентов, сертифицированные товары, профессиональный монтаж, гарантия на всё.']);
?>

<div class="contact-page">
    <div class="titles">
        <h1>Контакты</h1>
    </div>

    <div class="container">
        <section class="features-section" style="padding: 30px 0;">
            <div class="features-grid">
                <div class="feature-item">
                    <strong>Опыт</strong><br>
                    <span style="font-size: 14px;">Более 10 лет на рынке</span>
                </div>
                <div class="feature-item">
                    <strong>Гарантия</strong><br>
                    <span style="font-size: 14px;">До 3 лет на услуги</span>
                </div>
                <div class="feature-item">
                    <strong>Лицензии</strong><br>
                    <span style="font-size: 14px;">Официально, все сертификаты</span>
                </div>
                <div class="feature-item">
                    <strong>Отклик</strong><br>
                    <span style="font-size: 14px;">Быстрый отклик</span>
                </div>
            </div>
        </section>

        <?php if (!Yii::$app->user->isGuest): ?>
            <div class="user-info-alert">
                <i class="fas fa-user-check"></i>
                <div>
                    <strong>Вы авторизованы как:</strong> <?= Html::encode(Yii::$app->user->identity->first_name . ' ' . Yii::$app->user->identity->last_name) ?>
                    <br>Поля "Имя" и "Email" заполнены автоматически и недоступны для редактирования.
                </div>
            </div>
        <?php else: ?>
            <div class="user-info-alert warning">
                <i class="fas fa-exclamation-triangle"></i>
                <div>
                    Чтобы отправить сообщение обратной связи, необходимо 
                    <?= Html::a('авторизоваться', ['/site/login']) ?>.
                </div>
            </div>
        <?php endif; ?>

        <div class="catalog-container" style="flex-direction: column; max-width: 1000px; margin: 0 auto;">
            <div class="contact-layout">
                <div class="contact-info-block">
                    <div class="contact-info-content">
                        <h2>Наши контакты</h2>
                        
                        <div class="contact-info-item">
                            <h3><i class="fas fa-phone"></i> Телефон</h3>
                            <p><?= Html::a('8 (800) 123-45-67', 'tel:+78001234567') ?></p>
                            <p style="font-size: 13px; color: #91daff;">Круглосуточно, без выходных</p>
                        </div>
                        
                        <div class="contact-info-item">
                            <h3><i class="fas fa-envelope"></i> Email</h3>
                            <p><?= Html::mailto('info@company.ru', 'info@company.ru') ?></p>
                            <p style="font-size: 13px; color: #91daff;">Ответ в течение 2 часов</p>
                        </div>
                        
                        <div class="contact-info-item">
                            <h3><i class="fas fa-share-alt"></i> Мы в соцсетях</h3>
                            <div class="social-links">
                                <?= Html::a('Telegram', 'https://t.me/glass_delion', ['class' => 'social-link telegram']) ?>
                                <?= Html::a('VK', 'https://vk.com/nica_bel', ['class' => 'social-link vk']) ?>
                                <?= Html::a('Pinterest', 'https://ru.pinterest.com/glass_delion/', ['class' => 'social-link whatsapp']) ?>
                            </div>
                        </div>
                        
                        <div class="contact-info-item">
                            <h4><i class="fas fa-map-marker-alt"></i> Адрес</h4>
                            <p>г. Добрянка, ул. Примерная, д. 12</p>
                            <div class="work-hours">
                                <i class="far fa-clock"></i>
                                <span>пн-пт: 9:00 - 20:00, сб-вс: 10:00 - 18:00</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="filters-sidebar contact-form-sidebar">
                    <h2>Оставьте отзыв</h2>
                    
                    <?php if (Yii::$app->session->hasFlash('contactFormSubmitted')): ?>
                        <div class="success-message">
                            <p>Спасибо! Мы ответим вам в ближайшее время.</p>
                        </div>
                    <?php else: ?>
                        
                        <?php if (Yii::$app->user->isGuest): ?>
                            <!-- НЕАВТОРИЗОВАННЫЙ - ВСЯ ФОРМА ЗАБЛОКИРОВАНА -->
                            <div class="guest-blocked-form">
                                <div class="blocked-icon">
                                    <i class="fas fa-lock fa-3x"></i>
                                </div>
                                <div class="blocked-message">
                                    <p>Форма отправки сообщений доступна только авторизованным пользователям.</p>
                                    <?= Html::a('Войти в аккаунт', ['/site/login'], ['class' => 'admin-btn']) ?>
                                    <?= Html::a('Зарегистрироваться', ['/site/signup'], ['class' => 'admin-btn delete']) ?>
                                </div>
                            </div>
                        <?php else: ?>
                            <!-- АВТОРИЗОВАННЫЙ - ФОРМА ДОСТУПНА, но имя и email заблокированы -->
                            <?php $form = ActiveForm::begin(['id' => 'contact-form']); ?>
                                
                                <!-- Скрытое поле honeypot (для ботов) -->
                                <div style="display: none;">
                                    <?= $form->field($model, 'honeypot')->textInput()->label(false) ?>
                                </div>
                                
                                <!-- Поле Имя - ЗАБЛОКИРОВАНО для авторизованных -->
                                <div style="margin-bottom: 20px;">
                                    <?= $form->field($model, 'name')->textInput([
                                        'placeholder' => 'Иван Петров',
                                        'class' => 'form-input',
                                        'readonly' => true,
                                        'style' => 'background-color: #08101a; cursor: not-allowed;'
                                    ])->label(false) ?>
                                </div>
                                
                                <!-- Поле Email - ЗАБЛОКИРОВАНО для авторизованных -->
                                <div style="margin-bottom: 20px;">
                                    <?= $form->field($model, 'email')->textInput([
                                        'placeholder' => 'email@example.com',
                                        'class' => 'form-input',
                                        'readonly' => true,
                                        'style' => 'background-color: #08101a; cursor: not-allowed;'
                                    ])->label(false) ?>
                                </div>
                                
                                <!-- Поле Тема - ДОСТУПНО -->
                                <div style="margin-bottom: 20px;">
                                    <?= $form->field($model, 'subject')->textInput([
                                        'placeholder' => 'Тема сообщения',
                                        'class' => 'form-input'
                                    ])->label(false) ?>
                                </div>
                                
                                <!-- Поле Сообщение - ДОСТУПНО -->
                                <div style="margin-bottom: 20px;">
                                    <?= $form->field($model, 'body')->textarea([
                                        'rows' => 5,
                                        'placeholder' => 'Ваше сообщение...',
                                        'class' => 'form-input',
                                        'wrap' => 'hard'
                                    ])->label(false) ?>
                                </div>
                                
                                <div style="text-align: center;">
                                    <?= Html::submitButton('Отправить сообщение', [
                                        'class' => 'admin-btn order-submit-btn',
                                        'style' => 'margin: 0; padding: 15px; font-size: 16px; border: none; cursor: pointer;'
                                    ]) ?>
                                </div>
                                
                            <?php ActiveForm::end(); ?>
                        <?php endif; ?>
                        
                    <?php endif; ?>
                </div>
            </div>            
        </div>
    </div>
</div>

<!-- Подключаем Font Awesome для иконок -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

<style>
.guest-blocked-form {
    text-align: center;
}

.blocked-icon {
    color: #ff6b6b;
    margin-bottom: 20px;
}

.blocked-message p {
    margin-bottom: 20px;
    color: #d4d4d4;
}

.blocked-message .admin-btn {
    margin: 5px;
}

.user-info-alert.warning a {
    color: #36A8E3;
    text-decoration: underline;
}

.user-info-alert.warning a:hover {
    color: #6bc4ff;
}
.whatsapp {
    background-color: #dc3545 !important;
}
</style>