<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Product;

/** @var yii\web\View $this */
/** @var app\models\ProductSpec $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="product-spec-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'product_id')->dropDownList(
        ArrayHelper::map(Product::find()->orderBy(['name' => SORT_ASC])->all(), 'id', 'name'),
        ['prompt' => '— ' . Yii::t('app', 'Выберите товар') . ' —']
    )->label(Yii::t('app', 'Product')) ?>

    <?= $form->field($model, 'spec_name')->textInput(['maxlength' => true])->label(Yii::t('app', 'Specification Name')) ?>

    <?= $form->field($model, 'spec_value')->textInput(['maxlength' => true])->label(Yii::t('app', 'Specification Value')) ?>

    <?= $form->field($model, 'sort_order')->textInput()->label(Yii::t('app', 'Sort Order')) ?>

    <div class="form-group">
        <?= Html::a(Yii::t('app', 'Back'), ['index'], ['class' => 'btn btn-default']) ?>
        <?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>