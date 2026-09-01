<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\web\JsExpression;

/** @var yii\web\View $this */
/** @var app\models\Order $order */
/** @var app\models\OrderItem[] $items */

$this->title = 'Заказ №' . $order->order_number;

// Регистрируем CSRF метатег для AJAX
$this->registerCsrfMetaTags();
?>

<div class="titles">
    <h2>Заказ №<?= Html::encode($order->order_number) ?></h2>
</div>

<div class="container">
    <div class="order-container">
        <!-- Информация о заказе -->
        <div class="info-grid" id="order-info">
            <div class="info-section">
                <h3>Информация о заказе</h3>
                <p><strong>Номер заказа:</strong> <?= Html::encode($order->order_number) ?></p>
                <p><strong>Статус:</strong> 
                    <span class="status-badge status-<?= $order->status_id ?>" id="order-status">
                        <?= Html::encode($order->status->name) ?>
                    </span>
                </p>
                <p><strong>Дата создания:</strong> 
                    <?= Yii::$app->formatter->asDate($order->created_at) ?>
                </p>
                
                <?php if ($order->expires_at && $order->status_id == 1): ?>
                <p><strong>Истечет через:</strong> 
                    <span id="expiry-timer" data-expires="<?= strtotime($order->expires_at) * 1000 ?>">
                        <?= $order->getRemainingTimeFormatted() ?>
                    </span>
                </p>
                <?php endif; ?>
                
                <?php if ($order->status_id == 4): ?>
                    <p><strong>⚠️ Заказ отменен</strong></p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Товары в заказе -->
        <h3 class="items-title">Товары в заказе</h3>
        <table class="items-table">
            <thead>
                <tr>
                    <th>Товар</th>
                    <th>Цена</th>
                    <th>Количество</th>
                    <th class="text-right">Сумма</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= Html::encode($item->product->name ?? 'Товар удален') ?></td>
                    <td><?= number_format($item->price, 0, '.', ' ') ?> ₽</td>
                    <td><?= $item->quantity ?> шт.</td>
                    <td class="text-right"><?= number_format($item->price * $item->quantity, 0, '.', ' ') ?> ₽</td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" class="text-right"><strong>Итого:</strong></td>
                    <td class="text-right total-price"><?= number_format($order->total_amount, 0, '.', ' ') ?> ₽</td>
                </tr>
            </tfoot>
        </table>
        
        <div class="back-link">
            <?= Html::a('← Вернуться в профиль', ['/profile'], ['class' => 'btn-default']) ?>
        </div>
    </div>
</div>

<script>
// Функция обновления таймера
function updateTimer() {
    const timerElement = document.getElementById('expiry-timer');
    if (!timerElement) return;
    
    const expiresTime = parseInt(timerElement.dataset.expires);
    const now = new Date().getTime();
    
    const distance = expiresTime - now;
    
    if (distance < 0) {
        timerElement.innerHTML = 'Истек';
        checkOrderStatus();
        return;
    }
    
    const hours = Math.floor(distance / (1000 * 60 * 60));
    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
    const seconds = Math.floor((distance % (1000 * 60)) / 1000);
    
    if (hours > 0) {
        timerElement.innerHTML = `${hours} ч ${minutes} мин ${seconds} с`;
    } else if (minutes > 0) {
        timerElement.innerHTML = `${minutes} мин ${seconds} с`;
    } else {
        timerElement.innerHTML = `${seconds} с`;
    }
}

// Функция проверки статуса заказа
let isChecking = false;
function checkOrderStatus() {
    if (isChecking) return;
    isChecking = true;
    
    fetch('<?= Url::to(['/order/check-status', 'id' => $order->id]) ?>', {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.status_changed) {
            // Обновляем статус на странице
            const statusSpan = document.getElementById('order-status');
            if (statusSpan) {
                statusSpan.innerHTML = data.new_status_name;
                statusSpan.className = 'status-badge status-' + data.new_status_id;
            }
            
            // Показываем уведомление
            showNotification('Заказ автоматически отменен по истечении срока ожидания', 'warning');
            
            // Скрываем таймер
            const timerSpan = document.getElementById('expiry-timer');
            if (timerSpan) {
                timerSpan.innerHTML = 'Истек';
            }
            
            // Добавляем сообщение об отмене
            const infoSection = document.querySelector('.info-section');
            if (infoSection && !document.querySelector('.expiry-message')) {
                const message = document.createElement('div');
                message.className = 'expiry-message';
                message.style.cssText = 'background: #fff3cd; border: 1px solid #ffecb5; border-radius: 8px; padding: 15px; margin-top: 15px;';
                message.innerHTML = '<strong>⚠️ Внимание!</strong> Заказ автоматически отменен по истечении срока ожидания.';
                infoSection.appendChild(message);
            }
        }
        isChecking = false;
    })
    .catch(error => {
        console.error('Ошибка проверки статуса:', error);
        isChecking = false;
    });
}

// Функция показа уведомления
function showNotification(message, type) {
    let notificationContainer = document.getElementById('notification-container');
    if (!notificationContainer) {
        notificationContainer = document.createElement('div');
        notificationContainer.id = 'notification-container';
        notificationContainer.style.cssText = 'position: fixed; top: 20px; right: 20px; z-index: 9999;';
        document.body.appendChild(notificationContainer);
    }
    
    const notification = document.createElement('div');
    const bgColor = type === 'warning' ? '#ffc107' : (type === 'error' ? '#dc3545' : '#28a745');
    notification.style.cssText = `
        background: ${bgColor};
        color: ${type === 'warning' ? '#000' : '#fff'};
        padding: 12px 20px;
        border-radius: 8px;
        margin-bottom: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        animation: slideIn 0.3s ease;
        font-size: 14px;
    `;
    notification.innerHTML = message;
    
    notificationContainer.appendChild(notification);
    
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => notification.remove(), 300);
    }, 5000);
}

// Добавляем стили для анимации
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    @keyframes slideOut {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(100%); opacity: 0; }
    }
`;
document.head.appendChild(style);

// Запускаем таймер
updateTimer();
// Обновляем каждую секунду
setInterval(updateTimer, 1000);
</script>