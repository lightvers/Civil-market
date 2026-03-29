<?php

use app\models\ContactMessage;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\search\ContactMessageSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Сообщения обратной связи';
$this->params['breadcrumbs'][] = ['label' => $this->title, 'encode' => false];
?>
<!-- Подключаем стили -->
<link rel="stylesheet" href="<?= Yii::getAlias('@web/css/style.css') ?>">
<!-- Подключаем скрипты -->
<script src="<?= Yii::getAlias('@web/js/script.js') ?>"></script>

<div class="contact-message-index">

<h1 class="titles"><?= $this->title ?></h1>

    <p>
        <?= Html::a('← Назад', ['/admin/default/index'], ['class' => 'btn btn-success', 'style' => 'background: #6c757d;']) ?>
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
                'value' => function($model) {
                    return $model->getUserName();
                },
            ],
            [
                'attribute' => 'name',
                'header' => 'Имя',
            ],
            [
                'attribute' => 'email',
                'header' => 'Email',
            ],
            [
                'attribute' => 'subject',
                'header' => 'Тема',
            ],
            [
                'attribute' => 'body',
                'header' => 'Сообщение',
                'value' => function($model) {
                    return mb_substr($model->body, 0, 50) . '...';
                },
            ],
            [
                'attribute' => 'status',
                'header' => 'Статус',
                'value' => function($model) {
                    return $model->getStatusText();
                },
                'filter' => [
                    ContactMessage::STATUS_NEW => 'Новое',
                    ContactMessage::STATUS_READ => 'Прочитано',
                    ContactMessage::STATUS_ANSWERED => 'Отвечено',
                ],
            ],
            [
                'attribute' => 'created_at',
                'header' => 'Дата создания',
            ],
            [
                'class' => ActionColumn::className(),
                'header' => 'Действия',
                'headerOptions' => ['class' => 'action-header'],
                'contentOptions' => ['class' => 'action-column'],
                'urlCreator' => function ($action, ContactMessage $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                }
            ],
        ],
    ]); ?>

</div>