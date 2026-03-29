<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Category $model */
/** @var yii\widgets\ActiveForm $form */
?>

<!-- Подключаем стили -->
<link rel="stylesheet" href="<?= Yii::getAlias('@web/css/style.css') ?>">
<!-- Подключаем скрипты -->
<script src="<?= Yii::getAlias('@web/js/script.js') ?>"></script>

<div class="category-form">

    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'description')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'imageFile')->fileInput(['accept' => 'image/*']) ?>
    
    <?php if ($model->img && $model->img != ''): ?>
        <div style="margin-bottom: 20px;">
            <label>Текущее изображение</label>
            <div>
                <img src="<?= $model->img ?>" style="max-width: 200px; border-radius: 5px; border: 1px solid #36A8E3;">
            </div>
            <div style="margin-top: 10px;">
                <?= Html::a('Удалить изображение', ['delete-image', 'id' => $model->id], [
                    'class' => 'btn btn-danger btn-sm',
                    'data' => [
                        'confirm' => 'Вы уверены, что хотите удалить изображение?',
                        'method' => 'post',
                    ],
                ]) ?>
            </div>
        </div>
    <?php endif; ?>
    
    <?= $form->field($model, 'img')->hiddenInput()->label(false) ?>

    <?= $form->field($model, 'sort_order')->textInput() ?>

    <div class="form-group">
        <?= Html::a('Назад', ['index'], ['class' => 'btn btn-default', 'style' => 'margin-left: 0']) ?>
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>