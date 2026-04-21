<?php

use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\Product $product */
/** @var array $specs */

$this->title = Html::encode($product->name) . ' | Сивил-Маркет';
$this->registerMetaTag(['name' => 'description', 'content' => Html::encode($product->description ?: 'Купить ' . $product->name . ' в интернет-магазине Сивил-Маркет. Характеристики, цена, наличие. Доставка по России.')]);

// Проверяем, есть ли товар в корзине
$cartItem = null;
$cartQuantity = 0;
if (!Yii::$app->user->isGuest) {
    $cart = \app\models\Cart::find()->where(['user_id' => Yii::$app->user->id])->one();
    if ($cart) {
        $cartItem = \app\models\CartItem::find()
            ->where(['cart_id' => $cart->id, 'product_id' => $product->id])
            ->one();
        if ($cartItem) {
            $cartQuantity = $cartItem->quantity;
        }
    }
}

// CSRF токен для AJAX
$csrfParam = Yii::$app->request->csrfParam;
$csrfToken = Yii::$app->request->csrfToken;
?>

<div class="titles">
    <h2><?= Html::encode($product->name) ?></h2>
</div>
  
<div class="container product-page">
  
<div class="back-link">
        <?= Html::a('← Назад в каталог', ['/site/catalog', 'category_id' => $product->category_id], ['class' => 'btn btn-default']) ?>
    </div>
    <div class="product-container">
        
        <!-- Изображение товара -->
        <div class="product-image1">
            <?php if ($product->image_url): ?>
                <img src="<?= $product->image_url ?>" alt="<?= Html::encode($product->name) ?>">
            <?php else: ?>
                <img src="<?= Yii::getAlias('@web/img/item.png') ?>" alt="<?= Html::encode($product->name) ?>">
            <?php endif; ?>
        </div>

        <!-- Информация о товаре -->
        <div class="product-info">
            <h3>Описание</h3>
            <p><?= nl2br(Html::encode($product->description ?: 'Нет описания')) ?></p>

            <h3>Характеристики</h3>
            <?php if (!empty($specs)): ?>
                <table class="specs-table">
                    <?php foreach ($specs as $spec): ?>
                    <tr>
                        <td><?= Html::encode($spec->spec_name) ?>:</td>
                        <td><?= Html::encode($spec->spec_value) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            <?php else: ?>
                <p>Нет характеристик</p>
            <?php endif; ?>

            <div class="price-block">
                <div class="price">
                    <?= number_format($product->price, 0, '.', ' ') ?> ₽
                </div>
                
                <!-- Контейнер для управления корзиной -->
                <div class="cart-controls" data-product-id="<?= $product->id ?>" data-price="<?= $product->price ?>">
                    <?php if ($cartQuantity > 0): ?>
                        <!-- Если товар уже в корзине - показываем контролы и кнопку "В корзину" -->
                        <div class="cart-buttons-wrapper" style="display: flex; gap: 10px; align-items: center;">
                            <div class="quantity-controls" style="display: flex; gap: 5px; align-items: center;">
                                <button class="quantity-btn decrease" data-item-id="<?= $cartItem->id ?>">-</button>
                                <span class="quantity-value" data-item-id="<?= $cartItem->id ?>"><?= $cartQuantity ?></span>
                                <button class="quantity-btn increase" data-item-id="<?= $cartItem->id ?>">+</button>
                            </div>
                            <a href="<?= Url::to(['/cart/index']) ?>" class="cart-link-btn" style="background: #36A8E3; color: white; padding: 8px 15px; border-radius: 8px; text-decoration: none;">Перейти в корзину</a>
                        </div>
                    <?php else: ?>
                        <!-- Кнопка "В корзину" -->
                        <button class="add-to-cart" data-product-id="<?= $product->id ?>">В корзину</button>
                    <?php endif; ?>
                </div>
            </div>
            <div class="stock-info" style="margin-top: 10px;">
                                    <?php if ($product->stock_quantity <= 0): ?>
                                        <i class="fa-solid fa-xmark" style="color: #ff6b6b; font-size: 14px;"></i>
                                        <span style="color: #ff6b6b; font-size: 14px;"> Нет в наличии</span>
                                    <?php elseif ($product->stock_quantity < 5): ?>
                                        <i class="fa-solid fa-triangle-exclamation" style="color: #ffa500; font-size: 14px;"></i>
                                        <span style="color: #ffa500; font-size: 14px;">Осталось: <?= $product->stock_quantity ?> шт.</span>
                                    <?php else: ?>
                                        <i class="fa-solid fa-check" style="color: #4caf50; font-size: 14px;"></i>
                                        <span style="color: #4caf50; font-size: 14px;">В наличии</span>
                                    <?php endif; ?>
                                </div>
        </div>
    </div>
</div>

<!-- Модальное окно для авторизации -->
<div id="authModal" class="auth-modal" style="display: none;">
    <div class="auth-modal-content">
        <div class="auth-modal-header">
            <h3>Требуется авторизация</h3>
            <button class="auth-modal-exit">x</button>
        </div>
        <div class="auth-modal-body">
            <p>Для добавления товаров в корзину необходимо авторизоваться.</p>
            <p>Перейти на страницу входа?</p>
        </div>
        <div class="auth-modal-footer">
            <button class="auth-modal-cancel">Отмена</button>
            <button class="auth-modal-confirm">Войти</button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const csrfParam = '<?= $csrfParam ?>';
    const csrfToken = '<?= $csrfToken ?>';
    const isGuest = <?= Yii::$app->user->isGuest ? 'true' : 'false' ?>;
    
    let pendingCallback = null;
    const modal = document.getElementById('authModal');
    const cancelBtn = document.querySelector('.auth-modal-cancel');
    const confirmBtn = document.querySelector('.auth-modal-confirm');
    const exitBtn = document.querySelector('.auth-modal-exit');
    
    function closeModal() {
        if (modal) modal.style.display = 'none';
        pendingCallback = null;
    }
    
    function showModal(callback) {
        if (!modal) return;
        pendingCallback = callback;
        modal.style.display = 'flex';
    }
    
    if (cancelBtn) cancelBtn.onclick = closeModal;
    if (exitBtn) exitBtn.onclick = closeModal;
    if (confirmBtn) {
        confirmBtn.onclick = function() {
            closeModal();
            if (pendingCallback) {
                pendingCallback();
            } else {
                window.location.href = '<?= Url::to(['/site/login']) ?>';
            }
        };
    }
    
    window.onclick = function(event) {
        if (event.target === modal) closeModal();
    };
    
    function checkAuth(callback) {
        if (isGuest) {
            showModal(callback);
            return false;
        }
        if (callback) callback();
        return true;
    }
    
    function updateCartCounter(count) {
        const cartIcon = document.querySelector('.cart-icon-container');
        if (cartIcon) {
            let badge = cartIcon.querySelector('.cart-badge');
            if (count > 0) {
                if (!badge) {
                    badge = document.createElement('span');
                    badge.className = 'cart-badge';
                    cartIcon.appendChild(badge);
                }
                badge.textContent = count;
            } else if (badge) {
                badge.remove();
            }
        }
    }
    
    function handleResponse(data) {
        if (data.redirect) {
            window.location.href = data.redirect;
            return false;
        }
        return true;
    }
    
    document.addEventListener('click', function(e) {
        const target = e.target;
        
   // Добавление в корзину
        if (target.classList.contains('add-to-cart')) {
            e.preventDefault();
            const productId = target.dataset.productId;
            const controls = target.closest('.cart-controls');

            checkAuth(function() {
                fetch('<?= Url::to(['/cart/ajax-add']) ?>', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                    body: csrfParam + '=' + csrfToken + '&product_id=' + productId + '&quantity=1'
                })
                .then(response => response.json())
                .then(data => {
                    if (!handleResponse(data)) return;
                    if (data.success) {
                        updateCartCounter(data.count);
                        // Добавляем контролы количества и кнопку "Перейти в корзину"
                        controls.innerHTML = `
                            <div class="cart-buttons-wrapper" style="display: flex; gap: 10px; align-items: center;">
                                <div class="quantity-controls" style="display: flex; gap: 5px; align-items: center;">
                                    <button class="quantity-btn decrease" data-item-id="${data.itemId}">-</button>
                                    <span class="quantity-value" data-item-id="${data.itemId}">1</span>
                                    <button class="quantity-btn increase" data-item-id="${data.itemId}">+</button>
                                </div>
                                <a href="<?= Url::to(['/cart/index']) ?>" class="cart-link-btn" style="background: #36A8E3; color: white; padding: 8px 15px; border-radius: 5px; text-decoration: none;">Перейти в корзину</a>
                            </div>
                        `;
                    }
                })
                .catch(error => console.error('Ошибка:', error));
            });
        }
        
        // Увеличение количества
        if (target.classList.contains('increase')) {
            e.preventDefault();
            const itemId = target.dataset.itemId;
            const quantitySpan = document.querySelector('.quantity-value[data-item-id="' + itemId + '"]');
            const newQuantity = parseInt(quantitySpan.textContent) + 1;
            
            checkAuth(function() {
                fetch('<?= Url::to(['/cart/ajax-update']) ?>', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                    body: csrfParam + '=' + csrfToken + '&item_id=' + itemId + '&quantity=' + newQuantity
                })
                .then(response => response.json())
                .then(data => {
                    if (!handleResponse(data)) return;
                    if (data.success) {
                        quantitySpan.textContent = newQuantity;
                        updateCartCounter(data.count);
                    }
                })
                .catch(error => console.error('Ошибка:', error));
            });
        }
        
        // Уменьшение количества
        if (target.classList.contains('decrease')) {
            e.preventDefault();
            const itemId = target.dataset.itemId;
            const quantitySpan = document.querySelector('.quantity-value[data-item-id="' + itemId + '"]');
            const currentQuantity = parseInt(quantitySpan.textContent);
            const newQuantity = currentQuantity - 1;

            checkAuth(function() {
                if (newQuantity === 0) {
                    // Удаляем товар
                    fetch('<?= Url::to(['/cart/ajax-remove']) ?>', {
                        method: 'POST',
                        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                        body: csrfParam + '=' + csrfToken + '&item_id=' + itemId
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (!handleResponse(data)) return;
                        if (data.success) {
                            updateCartCounter(data.count);
                            const controls = target.closest('.cart-controls');
                            const productId = controls.dataset.productId;
                            // Возвращаем только кнопку "В корзину"
                            controls.innerHTML = `<button class="add-to-cart" data-product-id="${productId}">В корзину</button>`;
                        }
                    })
                    .catch(error => console.error('Ошибка:', error));
                } else {
                    // Обновляем количество
                    fetch('<?= Url::to(['/cart/ajax-update']) ?>', {
                        method: 'POST',
                        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                        body: csrfParam + '=' + csrfToken + '&item_id=' + itemId + '&quantity=' + newQuantity
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (!handleResponse(data)) return;
                        if (data.success) {
                            quantitySpan.textContent = newQuantity;
                            updateCartCounter(data.count);
                        }
                    })
                    .catch(error => console.error('Ошибка:', error));
                }
            });
        }
    });
});
</script>