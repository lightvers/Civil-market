<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Category $model */

$this->title = 'Обновление категории: ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Categories', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<!-- стили -->
<link rel="stylesheet" href="<?= Yii::getAlias('@web/css/style.css') ?>">
<!-- скрипты -->
<script src="<?= Yii::getAlias('@web/js/script.js') ?>"></script>
<div class="category-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= Html::a('← Назад к списку', ['index'], ['class' => 'btn btn-default']) ?>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>