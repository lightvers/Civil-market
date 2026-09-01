<?php

use app\models\Order;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use app\models\Users;  // ← исправлено: User → Users

/** @var yii\web\View $this */
/** @var app\models\search\OrderSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Заказы';
$this->params['breadcrumbs'][] = ['label' => $this->title, 'encode' => false];
?>
<!-- Подключаем стили -->
<link rel="stylesheet" href="<?= Yii::getAlias('@web/css/style.css') ?>">
<!-- Подключаем скрипты -->
<script src="<?= Yii::getAlias('@web/js/script.js') ?>"></script>
<div class="order-index">

<h1 class="titles"><?= $this->title ?></h1>

    <p>
        <?= Html::a('← Назад', ['/admin/default/index'], ['class' => 'btn btn-success', 'style' => 'background: #6c757d;']) ?>
        <?= Html::a('Создать заказ', ['create'], ['class' => 'btn btn-success']) ?>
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
            'attribute' => 'user_id',
            'header' => 'Пользователь',
            'value' => function ($model) {
                return $model->user ? $model->user->getFullName() : 'Не указан';
            },
            'filter' => \yii\helpers\ArrayHelper::map(Users::find()->all(), 'id', function($user) {
                return $user->getFullName();
            }),
        ],
        [
            'attribute' => 'order_number',
            'header' => 'Номер заказа',
        ],
        [
            'attribute' => 'status_id',
            'header' => 'Статус',
            'value' => function ($model) {
                return $model->status ? $model->status->name : '—';
            },
            'filter' => \yii\helpers\ArrayHelper::map(\app\models\OrderStatus::find()->all(), 'id', 'name'),
        ],
        [
            'attribute' => 'total_amount',
            'header' => 'Сумма',
            'format' => 'html',
            'value' => function ($model) {
                return number_format($model->total_amount, 0, '.', ' ') . ' ₽';
            },
        ],
        [
            'attribute' => 'created_at',
            'header' => 'Дата',
            'format' => 'datetime',
            'value' => function ($model) {
                return $model->created_at;
            },
        ],
        [
            'class' => 'yii\grid\ActionColumn',
            'header' => 'Действия',
            'headerOptions' => ['class' => 'action-header'],
            'contentOptions' => ['class' => 'action-column'],
            'urlCreator' => function ($action, Order $model, $key, $index, $column) {
                return \yii\helpers\Url::toRoute([$action, 'id' => $model->id]);
            }
        ],
    ],
]); ?>

</div>