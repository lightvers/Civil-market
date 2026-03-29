<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\models\ContactMessage;
use yii\helpers\ArrayHelper;
use app\models\Users;

/** @var yii\web\View $this */
/** @var app\models\ContactMessage $model */
/** @var yii\widgets\ActiveForm $form */

$users = ArrayHelper::map(Users::find()->all(), 'id', function($user) {
    return $user->id . ' - ' . $user->first_name . ' ' . $user->last_name . ' (' . $user->phone . ')';
});
?>

<!-- Подключаем стили -->
<link rel="stylesheet" href="<?= Yii::getAlias('@web/css/style.css') ?>">
<!-- Подключаем скрипты -->
<script src="<?= Yii::getAlias('@web/js/script.js') ?>"></script>

<div class="contact-message-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'user_id')->dropDownList($users, ['prompt' => 'Выберите пользователя']) ?>

    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'email')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'subject')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'body')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'status')->dropDownList([
        ContactMessage::STATUS_NEW => 'Новое',
        ContactMessage::STATUS_READ => 'Прочитано',
        ContactMessage::STATUS_ANSWERED => 'Отвечено',
    ]) ?>

    <div class="form-group">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>