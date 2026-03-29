<?php

use app\models\Users;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\search\UsersSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Пользователи';
$this->params['breadcrumbs'][] = ['label' => $this->title, 'encode' => false];
?>
<!-- Подключаем стили -->
<link rel="stylesheet" href="<?= Yii::getAlias('@web/css/style.css') ?>">
<!-- Подключаем скрипты -->
<script src="<?= Yii::getAlias('@web/js/script.js') ?>"></script>
<div class="users-index">

<h1 class="titles"><?= $this->title ?></h1>

    <p>
        <?= Html::a('← Назад', ['/admin/default/index'], ['class' => 'btn btn-success', 'style' => 'background: #6c757d;']) ?>
        <?= Html::a('Добавить пользователя', ['create'], ['class' => 'btn btn-success']) ?>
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
                'attribute' => 'last_name',
                'header' => 'Фамилия',
            ],
            [
                'attribute' => 'first_name',
                'header' => 'Имя',
            ],
            [
                'attribute' => 'phone',
                'header' => 'Телефон',
            ],
            [
                'attribute' => 'email',
                'header' => 'Email',
            ],
            [
                'class' => ActionColumn::className(),
                'header' => 'Действия',
                'headerOptions' => ['class' => 'action-header'],
                'contentOptions' => ['class' => 'action-column'],
                'urlCreator' => function ($action, Users $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                }
            ],
        ],
    ]); ?>

</div>