<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\ProductStatus $model */
/** @var yii\widgets\ActiveForm $form */
?>

<!-- Подключаем стили -->
<link rel="stylesheet" href="<?= Yii::getAlias('@web/css/style.css') ?>">
<!-- Подключаем скрипты -->
<script src="<?= Yii::getAlias('@web/js/script.js') ?>"></script>
<div class="product-status-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'code')->textInput(['maxlength' => true, 'placeholder' => Yii::t('app', 'Enter code')])->label(Yii::t('app', 'Code')) ?>

    <?= $form->field($model, 'description')->textInput(['maxlength' => true, 'placeholder' => Yii::t('app', 'Enter description')])->label(Yii::t('app', 'Description')) ?>

    <?= $form->field($model, 'sort_order')->textInput(['placeholder' => Yii::t('app', 'Enter sort order')])->label(Yii::t('app', 'Sort Order')) ?>

    <div class="form-group">
        <?= Html::a(Yii::t('app', 'Back'), ['index'], ['class' => 'btn btn-default', 'style' => 'margin-left: 0']) ?>
        <?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>