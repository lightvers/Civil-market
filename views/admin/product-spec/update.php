<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\ProductSpec $model */

$this->title = 'Обновить характеристику: ' . $model->spec_name;
$this->params['breadcrumbs'][] = ['label' => 'Product Specs', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<!-- Подключаем стили -->
<link rel="stylesheet" href="<?= Yii::getAlias('@web/css/style.css') ?>">
<!-- Подключаем скрипты -->
<script src="<?= Yii::getAlias('@web/js/script.js') ?>"></script>
<div class="product-spec-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= Html::a('← Назад к списку', ['index'], ['class' => 'btn btn-default']) ?>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>