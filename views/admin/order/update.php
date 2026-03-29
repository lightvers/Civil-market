<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Order $model */

$this->title = 'Обновить Заказ: ' . $model->order_number;
$this->params['breadcrumbs'][] = ['label' => 'Orders', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<!-- Подключаем стили -->
<link rel="stylesheet" href="<?= Yii::getAlias('@web/css/style.css') ?>">
<!-- Подключаем скрипты -->
<script src="<?= Yii::getAlias('@web/js/script.js') ?>"></script>
<div class="order-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= Html::a('← Назад к списку', ['index'], ['class' => 'btn btn-default', 'style' => 'margin-left: 0']) ?>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>