<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\SignupForm $model */

$this->title = 'Регистрация';
$this->params['breadcrumbs'][] = $this->title;

// Подключаем Inputmask один раз
$this->registerJsFile('https://cdnjs.cloudflare.com/ajax/libs/jquery.inputmask/5.0.8/jquery.inputmask.min.js', ['depends' => [\yii\web\JqueryAsset::class]]);
?>

<link rel="stylesheet" href="<?= Yii::getAlias('@web/css/style.css') ?>">

<div class="titles">
    <h2><?= Html::encode($this->title) ?></h2>
</div>

<div class="site-signup">
    <div class="signup-form-container">
        <?php $form = ActiveForm::begin(['id' => 'form-signup']); ?>

        <div class="two-columns">
            <div class="column">
                <?= $form->field($model, 'first_name')->textInput(['placeholder' => 'Иван']) ?>
            </div>
            <div class="column">
                <?= $form->field($model, 'last_name')->textInput(['placeholder' => 'Петров']) ?>
            </div>
        </div>

        <?= $form->field($model, 'phone')->textInput(['placeholder' => '+7 (999) 123-45-67', 'id' => 'phone-input']) ?>

        <?php
        $this->registerJs(<<<JS
            $(document).ready(function() {
                $('#phone-input').inputmask({
                    mask: '+7 (999) 999-99-99',
                    placeholder: '_',
                    clearMaskOnLostFocus: false,
                    showMaskOnHover: false
                });
            });
        JS);
        ?>

        <?= $form->field($model, 'email')->textInput(['placeholder' => 'ivan@mail.ru']) ?>

        <div class="two-columns">
            <div class="column">
                <?= $form->field($model, 'password')->passwordInput(['placeholder' => '••••••••']) ?>
            </div>
            <div class="column">
                <?= $form->field($model, 'password_repeat')->passwordInput(['placeholder' => '••••••••']) ?>
            </div>
        </div>

        <div class="form-actions">
            <?= Html::submitButton('Зарегистрироваться', ['class' => 'btn-signup', 'name' => 'signup-button']) ?>
            <?= Html::a('Уже есть аккаунт? Войти', ['login'], ['class' => 'btn-login-link']) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>