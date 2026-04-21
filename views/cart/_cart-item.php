<?php

use yii\helpers\Html;
use yii\helpers\Url;

/** @var app\models\CartItem $item */

$sum = $item->price * $item->quantity;
$availableStock = $item->product->getAvailableQuantity();
?>
<tr data-item-id="<?= $item->id ?>" data-product-id="<?= $item->product_id ?>" data-price="<?= $item->price ?>">
    <td><?= Html::encode($item->product->name) ?> 
        <?php if ($availableStock < 5): ?>
            <span style="color: #ff6b6b; font-size: 12px; display: block;">Осталось: <?= $availableStock ?> шт.</span>
        <?php endif; ?>
    </td>
    <td><?= number_format($item->price, 0, '.', ' ') ?> ₽</td>
    <td>
        <div class="cart-quantity-control" style="display: flex; align-items: center; gap: 5px;">
            <button class="quantity-btn decrease" data-item-id="<?= $item->id ?>">-</button>
            <span class="quantity-value" data-item-id="<?= $item->id ?>"><?= $item->quantity ?></span>
            <button class="quantity-btn increase" data-item-id="<?= $item->id ?>">+</button>
        </div>
        <?php if ($availableStock <= $item->quantity): ?>
            <div style="color: #ff6b6b; font-size: 12px; margin-top: 5px;">
                Доступно только <?= $availableStock ?> шт.
            </div>
        <?php endif; ?>
    </td>
    <td class="item-total"><?= number_format($sum, 0, '.', ' ') ?> ₽</td>
    <td class="text-center">
        <button class="admin-btn-small delete remove-item" data-item-id="<?= $item->id ?>">Удалить</button>
    </td>
</tr>