<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Product $model */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Товары', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>

<!-- Подключаем стили -->
<link rel="stylesheet" href="<?= Yii::getAlias('@web/css/style.css') ?>">
<!-- Подключаем скрипты -->
<script src="<?= Yii::getAlias('@web/js/script.js') ?>"></script>

<div class="product-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Назад', ['index'], ['class' => 'btn btn-default']) ?>
        <?= Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Вы уверены, что хотите удалить этот товар?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            [
                'attribute' => 'category_id',
                'value' => $model->category ? $model->category->name : $model->category_id,
            ],
            'name',
            'description:ntext',
            'price',
            'old_price',
            'stock_quantity',
            'article',
            [
                'attribute' => 'image_url',
                'label' => 'Изображение',
                'format' => 'raw',
                'value' => function($model) {
                    if ($model->image_url) {
                        return Html::img($model->image_url, [
                            'style' => 'max-width: 200px; border-radius: 5px; border: 1px solid #36A8E3;'
                        ]);
                    }
                    return '—';
                },
            ],
            [
                'attribute' => 'status_id',
                'value' => $model->status ? $model->status->name : $model->status_id,
            ],
            'created_at',
            'updated_at',
        ],
    ]) ?>

</div>