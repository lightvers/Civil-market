<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\ProductStatus $model */

$this->title = 'Create Product Status';
$this->params['breadcrumbs'][] = ['label' => 'Product Statuses', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<!-- Подключаем стили -->
<link rel="stylesheet" href="<?= Yii::getAlias('@web/css/style.css') ?>">
<!-- Подключаем скрипты -->
<script src="<?= Yii::getAlias('@web/js/script.js') ?>"></script>
<div class="product-status-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>