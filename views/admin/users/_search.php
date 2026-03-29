<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\search\UsersSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="users-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

   <?= $form->field($model, 'id', [
    'inputOptions' => [
        'placeholder' => 'ID',
        'class' => 'form-control',
    ],
])->textInput()->label(false) ?>

<?= $form->field($model, 'phone', [
    'inputOptions' => [
        'placeholder' => 'Телефон',
        'class' => 'form-control',
    ],
])->textInput()->label(false) ?>

<?= $form->field($model, 'email', [
    'inputOptions' => [
        'placeholder' => 'Email',
        'class' => 'form-control',
    ],
])->textInput()->label(false) ?>

<?= $form->field($model, 'first_name', [
    'inputOptions' => [
        'placeholder' => 'Имя',
        'class' => 'form-control',
    ],
])->textInput()->label(false) ?>

<?= $form->field($model, 'last_name', [
    'inputOptions' => [
        'placeholder' => 'Фамилия',
        'class' => 'form-control',
    ],
])->textInput()->label(false) ?>

<?= $form->field($model, 'role')->dropDownList([
    '' => 'Все',
    'admin' => 'Администратор',
    'user' => 'Пользователь',
])->label(false) ?>

<?= $form->field($model, 'created_at', [
    'inputOptions' => [
        'placeholder' => 'ГГГГ-ММ-ДД',
        'class' => 'form-control',
    ],
])->textInput()->label(false) ?>


    <div class="form-group">
        <?= Html::submitButton('Поиск', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Сброс', ['class' => 'btn btn-default']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>