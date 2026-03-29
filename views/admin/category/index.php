<?php

use app\models\Category;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\search\CategorySearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Категории';
$this->params['breadcrumbs'][] = ['label' => $this->title, 'encode' => false];
?>
<!-- стили -->
<link rel="stylesheet" href="<?= Yii::getAlias('@web/css/style.css') ?>">
<!-- скрипты -->
<script src="<?= Yii::getAlias('@web/js/script.js') ?>"></script>
<div class="category-index">

<h1 class="titles"><?= $this->title ?></h1>

    <p>
        <?= Html::a('← Назад', ['/admin/default/index'], ['class' => 'btn btn-success', 'style' => 'background: #6c757d;']) ?>
        <?= Html::a('Добавить категорию', ['create'], ['class' => 'btn btn-success']) ?>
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
                'attribute' => 'name',
                'header' => 'Название',
            ],
            [
                'attribute' => 'description',
                'header' => 'Описание',
            ],
            [
                'attribute' => 'img',
                'header' => 'Изображение',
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
                'urlCreator' => function ($action, Category $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                }
            ],
        ],
    ]); ?>

</div>