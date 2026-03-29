<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Category;
use app\models\ProductStatus;

/** @var yii\web\View $this */
/** @var app\models\Product $model */
/** @var yii\widgets\ActiveForm $form */
?>

<!-- Подключаем стили -->
<link rel="stylesheet" href="<?= Yii::getAlias('@web/css/style.css') ?>">
<!-- Подключаем скрипты -->
<script src="<?= Yii::getAlias('@web/js/script.js') ?>"></script>

<div class="product-form">

    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'category_id')->dropDownList(
                ArrayHelper::map(Category::find()->all(), 'id', 'name'),
                ['prompt' => '— Выберите категорию —']
            ) ?>
        </div>
        
        <div class="col-md-6">
            <?= $form->field($model, 'status_id')->dropDownList(
                ArrayHelper::map(ProductStatus::find()->all(), 'id', 'name'),
                ['prompt' => '— Выберите статус —']
            ) ?>
        </div>
    </div>

    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'description')->textarea(['rows' => 6]) ?>

    <div class="row">
        <div class="col-md-4">
            <?= $form->field($model, 'price')->textInput(['maxlength' => true]) ?>
        </div>
        
        <div class="col-md-4">
            <?= $form->field($model, 'old_price')->textInput(['maxlength' => true]) ?>
        </div>
        
        <div class="col-md-4">
            <?= $form->field($model, 'stock_quantity')->textInput() ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'article')->textInput(['maxlength' => true]) ?>
        </div>
        
        <div class="col-md-6">
            <?= $form->field($model, 'imageFile')->fileInput(['accept' => 'image/*']) ?>
        </div>
    </div>
    
    <?php if ($model->image_url): ?>
        <div style="margin-bottom: 20px;">
            <label>Текущее изображение</label>
            <div>
                <img src="<?= $model->image_url ?>" style="max-width: 200px; border-radius: 5px; border: 1px solid #36A8E3;">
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
    
    <?= $form->field($model, 'image_url')->hiddenInput()->label(false) ?>

 <div class="form-group">
    <?= Html::a('Назад', ['index'], ['class' => 'btn btn-default', 'style' => 'margin-left: 0']) ?>
    <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
</div>

    <?php ActiveForm::end(); ?>

</div>