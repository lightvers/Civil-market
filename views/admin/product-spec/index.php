<?php

use app\models\ProductSpec;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\search\ProductSpecSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Характеристики товаров';
$this->params['breadcrumbs'][] = ['label' => $this->title, 'encode' => false];
?>
<!-- Подключаем стили -->
<link rel="stylesheet" href="<?= Yii::getAlias('@web/css/style.css') ?>">
<!-- Подключаем скрипты -->
<script src="<?= Yii::getAlias('@web/js/script.js') ?>"></script>

<div class="product-spec-index">

<h1 class="titles"><?= $this->title ?></h1>

    <p>
        <?= Html::a('← Назад', ['/admin/default/index'], ['class' => 'btn btn-success', 'style' => 'background: #6c757d;']) ?>
        <?= Html::a('Добавить характеристику', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            [
                'attribute' => 'id',
                'header' => 'ID',
            ],
            [
                'attribute' => 'product_id',
                'header' => 'Товар',
                'value' => function($model) {
                    return $model->product ? $model->product->name : $model->product_id;
                },
            ],
            [
                'attribute' => 'spec_name',
                'header' => 'Название характеристики',
            ],
            [
                'attribute' => 'spec_value',
                'header' => 'Значение характеристики',
            ],
            [
                'attribute' => 'sort_order',
                'header' => 'Порядок',
            ],
            [
                'class' => ActionColumn::className(),
                'header' => 'Действия',
                'headerOptions' => ['class' => 'action-header'],
                'contentOptions' => ['class' => 'action-column'],
                'urlCreator' => function ($action, ProductSpec $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                }
            ],
        ],
    ]); ?>

</div>