<?php

use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var array $items */
/** @var app\models\Cart $cart */

$this->title = 'Корзина';

// CSRF токен для AJAX
$csrfParam = Yii::$app->request->csrfParam;
$csrfToken = Yii::$app->request->csrfToken;
?>

<div class="titles">
    <h2><?= Html::encode($this->title) ?></h2>
</div>

<div class="container">
    <?php if (Yii::$app->user->isGuest): ?>
        <div class="cart-guest">
            <p>Для просмотра корзины необходимо авторизоваться</p>
            <?= Html::a('Войти', ['/site/login'], ['class' => 'admin-btn']) ?>
            <?= Html::a('Регистрация', ['/site/signup'], ['class' => 'admin-btn delete']) ?>
        </div>
    <?php else: ?>
        <div id="cart-container" style="display: <?= empty($items) ? 'none' : 'block' ?>;">
            <div class="cart-container">
                <table class="cart-table" id="cart-table">
                    <thead>
                        <tr>
                            <th>Товар</th>
                            <th>Цена</th>
                            <th>Количество</th>
                            <th>Сумма</th>
                            <th class="text-center">Действия</th>
                        </tr>
                    </thead>
                    <tbody id="cart-items">
                        <?php foreach ($items as $item): ?>
                            <?= $this->render('_cart-item', ['item' => $item]) ?>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-right">Итого:</td>
                            <td class="total-price" id="cart-total">
                                <?= number_format(array_sum(array_map(function($item) {
                                    return $item->price * $item->quantity;
                                }, $items)), 0, '.', ' ') ?> ₽
                            </td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
                <div class="cart-actions">
                    <?= Html::a('Продолжить покупки', ['/site/catalog'], ['class' => 'admin-btn']) ?>
                    <button class="admin-btn delete" id="clear-cart-btn">Очистить корзину</button>
                    <?= Html::beginForm(['/order/create'], 'post') ?>
                        <?= Html::submitButton('Оформить заказ', [
                            'class' => 'admin-btn',
                            'style' => 'background: #36A8E3;'
                        ]) ?>
                    <?= Html::endForm() ?>
                </div>
            </div>
        </div>
        
        <div id="cart-empty" style="display: <?= empty($items) ? 'block' : 'none' ?>;">
            <div class="cart-empty">
                <p>Ваша корзина пуста</p>
                <?= Html::a('Перейти в каталог', ['/site/catalog'], ['class' => 'admin-btn']) ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Модальное окно для подтверждения удаления -->
<div id="confirmModal" class="auth-modal" style="display: none;">
    <div class="auth-modal-content">
        <div class="auth-modal-header">
            <h3>Подтверждение удаления</h3>
            <button class="auth-modal-exit" id="confirm-modal-exit">×</button>
        </div>
        <div class="auth-modal-body">
            <p id="confirm-message">Вы уверены, что хотите удалить этот товар из корзины?</p>
        </div>
        <div class="auth-modal-footer">
            <button class="auth-modal-cancel" id="confirm-modal-cancel">Отмена</button>
            <button class="auth-modal-confirm" id="confirm-modal-confirm">Удалить</button>
        </div>
    </div>
</div>

<!-- Модальное окно для очистки корзины -->
<div id="clearCartModal" class="auth-modal" style="display: none;">
    <div class="auth-modal-content">
        <div class="auth-modal-header">
            <h3>Подтверждение очистки</h3>
            <button class="auth-modal-exit" id="clear-cart-modal-exit">×</button>
        </div>
        <div class="auth-modal-body">
            <p>Вы уверены, что хотите очистить всю корзину?</p>
        </div>
        <div class="auth-modal-footer">
            <button class="auth-modal-cancel" id="clear-cart-modal-cancel">Отмена</button>
            <button class="auth-modal-confirm" id="clear-cart-modal-confirm">Очистить</button>
        </div>
    </div>
</div>
<style>
   /* ========== АДАПТИВ ТОЛЬКО ДЛЯ ТЕЛЕФОНОВ (до 768px) ========== */

@media (max-width: 768px) {
    
    /* Скрываем заголовки таблицы */
    .cart-table thead tr {
        position: absolute;
        top: -9999px;
        left: -9999px;
    }
    
    /* Оформляем каждую строку как карточку */
    .cart-table tbody tr {
        border: 1px solid #36a8e3;
        margin-bottom: 20px;
        background: #001530;
    }
    
    /* Ячейки в столбик */
    .cart-table tbody td {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 15px;
        border-bottom: 1px solid #295d7c;
        text-align: right;
    }
    
    .cart-table tbody td:last-child {
        border-bottom: none;
    }
    
    /* Добавляем подписи к ячейкам */
    .cart-table tbody td:first-child:before { content: "Товар: "; font-weight: bold; color: #36A8E3; }
    .cart-table tbody td:nth-child(2):before { content: "Цена: "; font-weight: bold; color: #36A8E3; }
    .cart-table tbody td:nth-child(3):before { content: "Количество: "; font-weight: bold; color: #36A8E3; }
    .cart-table tbody td:nth-child(4):before { content: "Итого: "; font-weight: bold; color: #36A8E3; }
    .cart-table tbody td:nth-child(5):before { content: "Действия: "; font-weight: bold; color: #36A8E3; }
    
    /* Стиль для псевдо-заголовков */
    .cart-table tbody td:before {
        flex: 1;
        text-align: left;
    }
    
    /* Стиль для итоговой строки */
    .cart-table tfoot tr {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #001530;
        border: 1px solid #36a8e3;
        padding: 15px;
        margin-top: 10px;
    }
    
    .cart-table tfoot td {
        padding: 0;
        border-bottom: none;
        background: transparent;
    }
    
    /* Кнопки действий */
    .cart-actions {
        flex-direction: column;
    }
    
    .cart-actions .admin-btn {
        width: 100%;
        text-align: center;
        margin: 5px 0;
    }
    
    /* Поле количества */
    .cart-quantity-input {
        width: 60px;
    }
    
    /* Отступы для пустой корзины */
    .cart-empty,
    .cart-guest {
        padding: 30px 20px;
    }
    
    /* Контейнер корзины */
    .cart-container {
        padding: 15px;
    }
}
</style>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const csrfParam = '<?= $csrfParam ?>';
    const csrfToken = '<?= $csrfToken ?>';
    
    // Переменные для хранения callback-функций модальных окон
    let currentConfirmCallback = null;
    let currentItemId = null;
    let currentRowToDelete = null;
    
    // Модальное окно для подтверждения удаления товара
    const confirmModal = document.getElementById('confirmModal');
    const confirmMessage = document.getElementById('confirm-message');
    const confirmExit = document.getElementById('confirm-modal-exit');
    const confirmCancel = document.getElementById('confirm-modal-cancel');
    const confirmConfirmBtn = document.getElementById('confirm-modal-confirm');
    
    // Модальное окно для очистки корзины
    const clearCartModal = document.getElementById('clearCartModal');
    const clearCartExit = document.getElementById('clear-cart-modal-exit');
    const clearCartCancel = document.getElementById('clear-cart-modal-cancel');
    const clearCartConfirm = document.getElementById('clear-cart-modal-confirm');
    
    // Функция закрытия модального окна подтверждения
    function closeConfirmModal() {
        if (confirmModal) confirmModal.style.display = 'none';
        currentConfirmCallback = null;
        currentItemId = null;
        currentRowToDelete = null;
    }
    
    // Функция открытия модального окна подтверждения
    function showConfirmModal(message, itemId, row, callback) {
        if (!confirmModal) return;
        confirmMessage.textContent = message;
        currentItemId = itemId;
        currentRowToDelete = row;
        currentConfirmCallback = callback;
        confirmModal.style.display = 'flex';
    }
    
    // Функция закрытия модального окна очистки корзины
    function closeClearCartModal() {
        if (clearCartModal) clearCartModal.style.display = 'none';
    }
    
    // Функция открытия модального окна очистки корзины
    function showClearCartModal() {
        if (!clearCartModal) return;
        clearCartModal.style.display = 'flex';
    }
    
    // Функция обновления счетчика в шапке
    function updateHeaderCounter(count) {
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
    
    // Обновление общей суммы корзины
    function updateCartTotal() {
        let total = 0;
        document.querySelectorAll('#cart-items tr').forEach(row => {
            const totalCell = row.querySelector('.item-total');
            if (totalCell) {
                // Извлекаем число из строки (убираем пробелы и ₽)
                const totalText = totalCell.textContent.replace(/[^\d]/g, '');
                const totalValue = parseInt(totalText);
                if (!isNaN(totalValue)) total += totalValue;
            }
        });
        const cartTotal = document.getElementById('cart-total');
        if (cartTotal) {
            cartTotal.textContent = total.toLocaleString() + ' ₽';
        }
        
        // Проверяем, пуста ли корзина
        const cartItems = document.getElementById('cart-items');
        if (cartItems && cartItems.children.length === 0) {
            document.getElementById('cart-container').style.display = 'none';
            document.getElementById('cart-empty').style.display = 'block';
        }
    }
    
    // Функция удаления товара
    function removeCartItem(itemId, row) {
        fetch('<?= Url::to(['/cart/ajax-remove']) ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: csrfParam + '=' + csrfToken + '&item_id=' + itemId
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Удаляем строку из таблицы
                if (row) {
                    row.remove();
                }
                updateHeaderCounter(data.count);
                updateCartTotal();
            } else {
                console.error('Ошибка при удалении товара');
            }
        })
        .catch(error => console.error('Ошибка:', error));
    }
    
    // Обработчики для модального окна подтверждения удаления
    if (confirmExit) confirmExit.onclick = closeConfirmModal;
    if (confirmCancel) confirmCancel.onclick = closeConfirmModal;
    if (confirmConfirmBtn) {
        confirmConfirmBtn.onclick = function() {
            if (currentItemId && currentRowToDelete) {
                removeCartItem(currentItemId, currentRowToDelete);
            }
            closeConfirmModal();
        };
    }
    
    // Обработчики для модального окна очистки корзины
    if (clearCartExit) clearCartExit.onclick = closeClearCartModal;
    if (clearCartCancel) clearCartCancel.onclick = closeClearCartModal;
    if (clearCartConfirm) {
        clearCartConfirm.onclick = function() {
            clearCart();
            closeClearCartModal();
        };
    }
    
    // Функция для очистки всей корзины
    function clearCart() {
        const items = document.querySelectorAll('#cart-items tr');
        
        if (items.length === 0) {
            return;
        }
        
        let promises = [];
        
        items.forEach(row => {
            const itemId = row.dataset.itemId;
            if (itemId) {
                promises.push(
                    fetch('<?= Url::to(['/cart/ajax-remove']) ?>', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: csrfParam + '=' + csrfToken + '&item_id=' + itemId
                    }).then(response => response.json())
                );
            }
        });
        
        Promise.all(promises).then(results => {
            const allSuccess = results.every(data => data.success);
            
            if (allSuccess) {
                // Очищаем таблицу
                const cartItemsBody = document.getElementById('cart-items');
                if (cartItemsBody) {
                    cartItemsBody.innerHTML = '';
                }
                updateHeaderCounter(0);
                updateCartTotal();
            }
        }).catch(error => {
            console.error('Ошибка при очистке корзины:', error);
        });
    }
    
    // Закрытие модальных окон при клике на фон
    window.onclick = function(event) {
        if (event.target === confirmModal) closeConfirmModal();
        if (event.target === clearCartModal) closeClearCartModal();
    };
    
    // Обработчик изменения количества через кнопки
    document.addEventListener('click', function(e) {
        const target = e.target;
        
        // Увеличение количества
        if (target.classList.contains('increase')) {
            e.preventDefault();
            const itemId = target.dataset.itemId;
            const quantitySpan = document.querySelector('.quantity-value[data-item-id="' + itemId + '"]');
            const currentQuantity = parseInt(quantitySpan.textContent);
            const newQuantity = currentQuantity + 1;
            
            fetch('<?= Url::to(['/cart/ajax-update']) ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: csrfParam + '=' + csrfToken + '&item_id=' + itemId + '&quantity=' + newQuantity
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    updateHeaderCounter(data.count);
                    quantitySpan.textContent = newQuantity;
                    
                    // Обновляем сумму строки
                    const row = target.closest('tr');
                    const itemTotal = row.querySelector('.item-total');
                    if (itemTotal && data.itemTotal) {
                        itemTotal.textContent = data.itemTotal.toLocaleString() + ' ₽';
                    }
                    
                    // Обновляем общую сумму
                    updateCartTotal();
                }
            })
            .catch(error => console.error('Ошибка:', error));
        }
        
        // Уменьшение количества
        if (target.classList.contains('decrease')) {
            e.preventDefault();
            const itemId = target.dataset.itemId;
            const quantitySpan = document.querySelector('.quantity-value[data-item-id="' + itemId + '"]');
            const currentQuantity = parseInt(quantitySpan.textContent);
            const newQuantity = currentQuantity - 1;
            const row = target.closest('tr');
            
            if (newQuantity === 0) {
                // Показываем модальное окно для подтверждения удаления
                showConfirmModal('Вы уверены, что хотите удалить этот товар из корзины?', itemId, row, function() {
                    removeCartItem(itemId, row);
                });
            } else {
                fetch('<?= Url::to(['/cart/ajax-update']) ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: csrfParam + '=' + csrfToken + '&item_id=' + itemId + '&quantity=' + newQuantity
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        updateHeaderCounter(data.count);
                        quantitySpan.textContent = newQuantity;
                        
                        // Обновляем сумму строки
                        const itemTotal = row.querySelector('.item-total');
                        if (itemTotal && data.itemTotal) {
                            itemTotal.textContent = data.itemTotal.toLocaleString() + ' ₽';
                        }
                        
                        // Обновляем общую сумму
                        updateCartTotal();
                    }
                })
                .catch(error => console.error('Ошибка:', error));
            }
        }
        
        // Удаление товара через кнопку "Удалить"
        if (target.classList.contains('remove-item')) {
            e.preventDefault();
            const itemId = target.dataset.itemId;
            const row = target.closest('tr');
            
            // Показываем модальное окно для подтверждения удаления
            showConfirmModal('Вы уверены, что хотите удалить этот товар из корзины?', itemId, row, function() {
                removeCartItem(itemId, row);
            });
        }
    });
    
    // Очистка корзины с модальным окном
    const clearCartBtn = document.getElementById('clear-cart-btn');
    if (clearCartBtn) {
        clearCartBtn.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Проверяем, есть ли товары в корзине
            const items = document.querySelectorAll('#cart-items tr');
            if (items.length === 0) {
                return;
            }
            
            // Показываем модальное окно для подтверждения очистки корзины
            showClearCartModal();
        });
    }
    // Обновленный обработчик увеличения количества
document.addEventListener('click', function(e) {
    const target = e.target;
    
    // Увеличение количества
    if (target.classList.contains('increase')) {
        e.preventDefault();
        const itemId = target.dataset.itemId;
        const quantitySpan = document.querySelector('.quantity-value[data-item-id="' + itemId + '"]');
        const currentQuantity = parseInt(quantitySpan.textContent);
        const newQuantity = currentQuantity + 1;
        
        fetch('<?= Url::to(['/cart/ajax-update']) ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: csrfParam + '=' + csrfToken + '&item_id=' + itemId + '&quantity=' + newQuantity
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateHeaderCounter(data.count);
                quantitySpan.textContent = newQuantity;
                
                // Обновляем сумму строки
                const row = target.closest('tr');
                const itemTotal = row.querySelector('.item-total');
                if (itemTotal && data.itemTotal) {
                    itemTotal.textContent = data.itemTotal.toLocaleString() + ' ₽';
                }
                
                // Обновляем общую сумму
                updateCartTotal();
            } else if (data.error) {
                // Показываем ошибку
                showErrorModal(data.error);
            }
        })
        .catch(error => console.error('Ошибка:', error));
    }
    
    // Уменьшение количества
    if (target.classList.contains('decrease')) {
        e.preventDefault();
        const itemId = target.dataset.itemId;
        const quantitySpan = document.querySelector('.quantity-value[data-item-id="' + itemId + '"]');
        const currentQuantity = parseInt(quantitySpan.textContent);
        const newQuantity = currentQuantity - 1;
        const row = target.closest('tr');
        
        if (newQuantity === 0) {
            showConfirmModal('Вы уверены, что хотите удалить этот товар из корзины?', itemId, row, function() {
                removeCartItem(itemId, row);
            });
        } else {
            fetch('<?= Url::to(['/cart/ajax-update']) ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: csrfParam + '=' + csrfToken + '&item_id=' + itemId + '&quantity=' + newQuantity
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    updateHeaderCounter(data.count);
                    quantitySpan.textContent = newQuantity;
                    
                    // Обновляем сумму строки
                    const itemTotal = row.querySelector('.item-total');
                    if (itemTotal && data.itemTotal) {
                        itemTotal.textContent = data.itemTotal.toLocaleString() + ' ₽';
                    }
                    
                    // Обновляем общую сумму
                    updateCartTotal();
                } else if (data.error) {
                    showErrorModal(data.error);
                }
            })
            .catch(error => console.error('Ошибка:', error));
        }
    }
});

// Функция для отображения ошибок
function showErrorModal(message) {
    let errorModal = document.getElementById('errorModal');
    if (!errorModal) {
        errorModal = document.createElement('div');
        errorModal.id = 'errorModal';
        errorModal.className = 'auth-modal';
        errorModal.innerHTML = `
            <div class="auth-modal-content">
                <div class="auth-modal-header">
                    <h3>Ошибка</h3>
                    <button class="auth-modal-exit" id="error-modal-exit">×</button>
                </div>
                <div class="auth-modal-body">
                    <p id="error-message"></p>
                </div>
                <div class="auth-modal-footer">
                    <button class="auth-modal-confirm" id="error-modal-ok">OK</button>
                </div>
            </div>
        `;
        document.body.appendChild(errorModal);
        
        const exitBtn = document.getElementById('error-modal-exit');
        const okBtn = document.getElementById('error-modal-ok');
        
        if (exitBtn) exitBtn.onclick = () => errorModal.style.display = 'none';
        if (okBtn) okBtn.onclick = () => errorModal.style.display = 'none';
        
        window.onclick = function(event) {
            if (event.target === errorModal) errorModal.style.display = 'none';
        };
    }
    
    const messageEl = document.getElementById('error-message');
    if (messageEl) messageEl.textContent = message;
    errorModal.style.display = 'flex';
}
});
</script>