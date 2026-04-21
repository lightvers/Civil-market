<?php
use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\Order $model */
/** @var array $items */

$this->title = 'Заказ ' . $model->order_number;
$this->params['breadcrumbs'][] = ['label' => 'Заказы', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
$this->registerCssFile('@web/css/order.css');
?>
<!-- Подключаем стили -->
<link rel="stylesheet" href="<?= Yii::getAlias('@web/css/style.css') ?>">
<!-- Подключаем скрипты -->
<script src="<?= Yii::getAlias('@web/js/script.js') ?>"></script>

<div class="order-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Назад', ['index'], ['class' => 'btn btn-default', 'style' => 'margin-left: 0',]) ?>
        <?= Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Вы уверены, что хотите удалить этот заказ?',
                'method' => 'post',
            ],
        ]) ?>
                    <?php if ($model->status_id != 3 && $model->status_id != 4): ?>
                        <?= Html::a('Отменить заказ', ['cancel', 'id' => $model->id], [
                            'class' => 'btn btn-danger',
                            'data-method' => 'post',
                            'data-confirm' => 'Вы уверены? Товары вернутся на склад!'
                        ]) ?>
                    <?php endif; ?>
    </p>

        <div class="info-grid">
            <div class="info-section">
                <h3>Информация о заказе</h3>
                <p><strong>Номер заказа:</strong> <?= Html::encode($model->order_number) ?></p>
                <p><strong>Дата:</strong> <?= Yii::$app->formatter->asDatetime($model->created_at) ?></p>
                <p><strong>Статус:</strong> 
                    <span class="status-badge status-<?= $model->status_id ?>">
                        <?= Html::encode($model->status->name ?? '—') ?>
                    </span>
                </p>
                <p><strong>Пользователь:</strong> 
                    <?= $model->user ? Html::encode($model->user->first_name . ' ' . $model->user->last_name) : '—' ?>
                </p>
            </div>
            <div class="info-section">
                <h3>Комментарий</h3>
                <p><?= $model->comment ? Html::encode($model->comment) : '—' ?></p>
            </div>
        </div>
        
        <h3 class="items-title">Состав заказа</h3>
        
        <table class="items-table">
            <thead>
                <tr>
                    <th>Товар</th>
                    <th>Цена</th>
                    <th>Количество</th>
                    <th>Сумма</th>
                </tr>
            </thead>
            <tbody>
                <?php $total = 0; ?>
                <?php foreach ($items as $item): ?>
                    <?php 
                    $sum = $item['price'] * $item['quantity'];
                    $total += $sum;
                    ?>
                    <tr>
                        <td><?= Html::encode($item['product_name']) ?></td>
                        <td><?= number_format($item['price'], 0, '.', ' ') ?> ₽</td>
                        <td><?= $item['quantity'] ?></td>
                        <td><?= number_format($sum, 0, '.', ' ') ?> ₽</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" class="text-right">Итого:</td>
                    <td class="total-price" style="color: #C34339;"><?= number_format($total, 0, '.', ' ') ?> ₽</td>
                </tr>
            </tfoot>
        </table>
</div>