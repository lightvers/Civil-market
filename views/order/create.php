<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use app\models\OrderStatus;

/** @var yii\web\View $this */
/** @var app\models\OrderForm $model */
/** @var app\models\Cart $cart */

$this->title = 'Оформление заказа';
?>

<div class="titles">
    <h2><?= Html::encode($this->title) ?></h2>
</div>

<div class="container">
    <div class="order-create-layout">
        <!-- Форма оформления -->
        <div class="order-form-section">
            <h3 class="order-section-title">Контактные данные</h3>
            
            <?php $form = ActiveForm::begin(['action' => ['/order/confirm'], 'method' => 'post']); ?>
            
            <?= $form->field($model, 'user_id')->hiddenInput()->label(false) ?>
            <?= $form->field($model, 'order_number')->hiddenInput()->label(false) ?>
            <?= $form->field($model, 'status_id')->hiddenInput()->label(false) ?>
            <?= $form->field($model, 'total_amount')->hiddenInput()->label(false) ?>
            
            <?php foreach ($model->items as $index => $item): ?>
                <input type="hidden" name="OrderForm[items][<?= $index ?>][product_id]" value="<?= $item['product_id'] ?>">
                <input type="hidden" name="OrderForm[items][<?= $index ?>][price]" value="<?= $item['price'] ?>">
                <input type="hidden" name="OrderForm[items][<?= $index ?>][quantity]" value="<?= $item['quantity'] ?>">
            <?php endforeach; ?>
            
            <div class="order-form-content">
                <div class="order-comment-field">
                    <?= $form->field($model, 'comment')->textarea([
                        'rows' => 4,
                        'placeholder' => 'Комментарий к заказу (необязательно)',
                        'class' => 'order-comment-input'
                    ])->label('Комментарий') ?>
                </div>
            </div>
            
            <div class="order-submit-wrapper">
                <?= Html::submitButton('Подтвердить заказ', [
                    'class' => 'admin-btn order-submit-btn'
                ]) ?>
            </div>
            
            <?php ActiveForm::end(); ?>
        </div>
        
        <!-- Состав заказа -->
        <div class="order-summary-section">
            <h3 class="order-section-title">Ваш заказ</h3>
            
            <div class="order-summary-content">
                <div class="order-info-block">
                    <p class="order-info-text">Номер заказа: <strong><?= $model->order_number ?></strong></p>
                    <p class="order-info-text">Статус: <span class="order-status-new">Новый</span></p>
                </div>
                
                <div class="order-items-wrapper">
                    <table class="order-items-table">
                        <thead>
                            <tr>
                                <th>Товар</th>
                                <th>Кол-во</th>
                                <th>Цена</th>
                                <th>Сумма</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $total = 0; ?>
                            <?php foreach ($cart->cartItems as $item): ?>
                                <?php $sum = $item->price * $item->quantity; ?>
                                <?php $total += $sum; ?>
                                <tr>
                                    <td class="product-name"><?= Html::encode($item->product->name) ?></td>
                                    <td class="product-quantity"><?= $item->quantity ?></td>
                                    <td class="product-price"><?= number_format($item->price, 0, '.', ' ') ?> ₽</td>
                                    <td class="product-sum"><?= number_format($sum, 0, '.', ' ') ?> ₽</td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr class="order-total-row">
                                <td colspan="3" class="total-label">Итого:</td>
                                <td class="total-price"><?= number_format($total, 0, '.', ' ') ?> ₽</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            
            <div class="order-back-wrapper">
                <?= Html::a('← Вернуться в корзину', ['/cart/index'], ['class' => 'order-back-btn']) ?>
            </div>
        </div>
    </div>
</div>