<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\LoginForm $model */

$this->title = 'Вход';
$this->params['breadcrumbs'][] = $this->title;
?>

<!-- Подключаем стили -->
<link rel="stylesheet" href="<?= Yii::getAlias('@web/css/style.css') ?>">

<div class="titles">
    <h2><?= Html::encode($this->title) ?></h2>
</div>

<div class="site-login">
    <div class="login-form-container">
        <?php $form = ActiveForm::begin(['id' => 'login-form']); ?>

        <?= $form->field($model, 'login')->textInput([
            'autofocus' => true,
            'placeholder' => '+7 (999) 123-45-67 или email@mail.ru'
        ]) ?>

        <?= $form->field($model, 'password')->passwordInput(['placeholder' => '••••••••']) ?>

        <div class="remember-me-wrapper">
            <?= $form->field($model, 'rememberMe')->checkbox([
                'template' => '<div class="checkbox-custom">{input} {label}</div>',
                'labelOptions' => ['class' => 'checkbox-label']
            ]) ?>
        </div>

        <div class="form-actions">
            <?= Html::submitButton('Войти', ['class' => 'btn-login', 'name' => 'login-button']) ?>
            <?= Html::a('Регистрация', ['signup'], ['class' => 'btn-register']) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>