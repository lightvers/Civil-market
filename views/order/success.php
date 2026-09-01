<?php

use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\Order|null $order */

$this->title = 'Заказ оформлен';

// Получаем последний заказ пользователя, если не передан
if (!isset($order) && !Yii::$app->user->isGuest) {
    $order = \app\models\Order::find()
        ->where(['user_id' => Yii::$app->user->id])
        ->orderBy(['id' => SORT_DESC])
        ->one();
}
?>

<div class="container">
    <div class="titles" style="margin-top: 50px;">
        <h2 style="color: var(--primary-blue);"><?= Html::encode($this->title) ?></h2>
    </div>

    <div class="order-success-section">
        
        <div style="background: rgba(54, 168, 227, 0.15); width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
            <i class="fa-solid fa-check" style="color: var(--primary-blue); font-size: 40px;"></i>
        </div>
        
        <h3 class="order-success-title" style="color: var(--primary-blue);">Спасибо за ваш заказ!</h3>
        
        <div class="order-success-info" style="background: rgba(9, 21, 48, 0.8); border: 1px solid var(--border-color); border-radius: 12px; padding: 20px; margin: 20px 0; text-align: left; max-width: 500px; margin-left: auto; margin-right: auto;">
            <?php if ($order): ?>
                <p style="margin: 8px 0; color: var(--text-light);"><strong style="color: var(--primary-blue);">Номер заказа:</strong> <?= Html::encode($order->order_number) ?></p>
                <p style="margin: 8px 0; color: var(--text-light);"><strong style="color: var(--primary-blue);">Сумма заказа:</strong> <?= number_format($order->total_amount, 0, '.', ' ') ?> ₽</p>
                <p style="margin: 8px 0; color: var(--text-light);"><strong style="color: var(--primary-blue);">Дата оформления:</strong> <?= Yii::$app->formatter->asDate($order->created_at) ?></p>
            <?php endif; ?>
        </div>
        
        <p class="order-success-text" style="font-size: 16px; line-height: 1.5; color: var(--text-light);">
            Ваш заказ успешно оформлен.
        </p>
        
        <!-- Блок с информацией об истечении срока -->
        <div style="background: rgba(255, 102, 55, 0.1); border: 1px solid var(--primary-orange); border-radius: 12px; padding: 20px; margin: 20px auto; max-width: 500px; text-align: left;">
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
                <span style="font-size: 24px;">⏰</span>
                <strong style="font-size: 18px; color: var(--primary-orange);">Важно! У заказа есть срок действия</strong>
            </div>
            <p style="margin: 0 0 10px 0; color: var(--text-light);">
                Заказ будет автоматически <strong style="color: var(--primary-orange);">отменен через 24 часа</strong>, если менеджер не подтвердит его.
            </p>
            <ul style="margin: 10px 0 0 20px; padding: 0; color: var(--text-light);">
                <li>Вы можете отслеживать статус заказа в <a href="<?= Url::to(['/profile']) ?>" style="color: var(--primary-blue);">личном кабинете</a></li>
                <li>После подтверждения менеджером, срок действия заказа снимается</li>
                <li>При отмене заказа товары возвращаются на склад</li>
            </ul>
        </div>
        
        <p class="order-success-text" style="font-size: 16px; line-height: 1.5; margin-top: 15px; color: var(--text-light);">
            В ближайшее время с вами свяжется менеджер для подтверждения.
        </p>
        
        <div class="order-success-buttons" style="margin-top: 30px; display: flex; gap: 15px; justify-content: center; flex-wrap: wrap;">
            <?= Html::a('Продолжить покупки', ['/site/catalog'], [
                'class' => 'admin-btn',
                'style' => 'background: var(--primary-blue); border: none; padding: 12px 24px; border-radius: 8px; color: #fff; text-decoration: none;'
            ]) ?>
            <?= Html::a('История заказов', ['/profile'], [
                'class' => 'admin-btn order-history-btn',
                'style' => 'background: transparent; border: 1px solid var(--primary-blue); padding: 12px 24px; border-radius: 8px; color: var(--primary-blue); text-decoration: none;'
            ]) ?>
        </div>
    </div>
</div>

<style>
.order-success-section {
    text-align: center;
    padding: 20px;
}

.order-success-info {
    background: rgba(9, 21, 48, 0.8);
    border-radius: 12px;
}

.admin-btn:hover {
    opacity: 0.9;
    transition: opacity 0.3s ease;
}

@media (max-width: 768px) {
    .order-success-info,
    div[style*="max-width: 500px"] {
        margin-left: 15px;
        margin-right: 15px;
    }
    
    .order-success-buttons {
        flex-direction: column;
        align-items: center;
    }
    
    .order-success-buttons a {
        width: 80%;
        margin: 5px 0;
        text-align: center;
    }
}
</style>