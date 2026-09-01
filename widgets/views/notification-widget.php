<?php
use yii\helpers\Url;
use yii\helpers\Html;

// Функция для форматирования даты на русском
if (!function_exists('ruDate')) {
    function ruDate($timestamp) {
        if (!$timestamp) return '';
        
        if (!is_numeric($timestamp)) {
            $timestamp = strtotime($timestamp);
        }
        
        $months = [
            1 => 'янв', 'фев', 'мар', 'апр', 'мая', 'июн',
            'июл', 'авг', 'сен', 'окт', 'ноя', 'дек'
        ];
        
        $today = strtotime('today');
        $yesterday = strtotime('yesterday');
        
        if ($timestamp >= $today) {
            return 'сегодня в ' . date('H:i', $timestamp);
        } elseif ($timestamp >= $yesterday) {
            return 'вчера в ' . date('H:i', $timestamp);
        } else {
            $month = $months[(int)date('n', $timestamp)];
            return date('j', $timestamp) . ' ' . $month . ' ' . date('H:i', $timestamp);
        }
    }
}

// Функция для склонения числительных
if (!function_exists('getNumEnding')) {
    function getNumEnding($number, $endingArr) {
        $number = $number % 100;
        if ($number >= 11 && $number <= 19) {
            return $endingArr[2];
        }
        $i = $number % 10;
        if ($i == 1) {
            return $endingArr[0];
        }
        if ($i >= 2 && $i <= 4) {
            return $endingArr[1];
        }
        return $endingArr[2];
    }
}
?>

<!-- HTML виджета уведомлений -->
<div class="notification-widget-container">
    <div class="notification-icon-wrapper" id="notification-toggle">
        <i class="fa-regular fa-bell" style="font-size: 24px; color: white; cursor: pointer;"></i>
        <?php if ($unreadCount > 0): ?>
            <span class="notification-badge" id="notification-count"><?= $unreadCount ?></span>
        <?php else: ?>
            <span class="notification-badge" id="notification-count" style="display: none;">0</span>
        <?php endif; ?>
    </div>
    
    <!-- Выпадающее меню уведомлений -->
    <div class="notification-dropdown" id="notification-dropdown" style="display: none;">
        <div class="notification-dropdown-header">
            <span>Уведомления</span>
            <?php if ($unreadCount > 0): ?>
                <a href="<?= Url::to(['/notification/mark-all-as-read']) ?>" class="mark-all-read">Прочитать все</a>
            <?php endif; ?>
        </div>
        <div class="notification-dropdown-body">
            <?php if (empty($recentNotifications)): ?>
                <div class="no-notifications">
                    <i class="fa-regular fa-bell-slash"></i>
                    <p>Нет новых уведомлений</p>
                </div>
            <?php else: ?>
                <?php foreach ($recentNotifications as $notification): ?>
                    <a href="<?= Url::to(['/notification/view', 'id' => $notification->id]) ?>" class="notification-dropdown-item">
                        <div class="notification-item <?= !$notification->is_read ? 'notification-unread' : '' ?>">
                            <div class="notification-title"><?= Html::encode($notification->title) ?></div>
                            <div class="notification-message"><?= Html::encode($notification->message) ?></div>
                            <div class="notification-date"><?= ruDate($notification->created_at) ?></div>
                        </div>
                    </a>
                <?php endforeach; ?>
                <div class="notification-dropdown-footer">
                    <a href="<?= Url::to(['/notification/index']) ?>">Все уведомления</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
.notification-widget-container {
    position: relative;
    display: inline-block;
}

.notification-icon-wrapper {
    position: relative;
    cursor: pointer;
    display: inline-block;
}

.notification-badge {
    position: absolute;
    top: -8px;
    right: -12px;
    background-color: #dc3545;
    color: white;
    border-radius: 50%;
    padding: 2px 6px;
    font-size: 10px;
    font-weight: bold;
    min-width: 16px;
    text-align: center;
}

/* Стили выпадающего меню - использованы ваши стили */
.notification-dropdown {
    background: #001530;
    border-radius: 12px;
    overflow: hidden;
    transition: 0.3s;
    border: 1px solid #36a8e3;
    display: flex;
    flex-direction: column;
    position: absolute;
    top: 35px;
    right: 0;
    width: 380px;
    box-sizing: border-box;
    z-index: 1000;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
}

.notification-dropdown-header {
    padding: 15px 18px;
    border-bottom: 1px solid #36a8e3;
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-weight: bold;
    color: #36a8e3;
    background: #001530;
    font-size: 16px;
}

.mark-all-read {
    font-size: 12px;
    color: #36a8e3;
    text-decoration: none;
    transition: opacity 0.3s;
    background: rgba(54, 168, 227, 0.1);
    padding: 5px 12px;
    border-radius: 6px;
    border: 1px solid #36a8e3;
}

.mark-all-read:hover {
    text-decoration: none;
    opacity: 0.8;
    background: rgba(54, 168, 227, 0.2);
}

.notification-dropdown-body {
    max-height: 400px;
    overflow-y: auto;
    background: #001530;
}

/* Стили скроллбара */
.notification-dropdown-body::-webkit-scrollbar {
    width: 6px;
}

.notification-dropdown-body::-webkit-scrollbar-track {
    background: #0a1a3a;
    border-radius: 3px;
}

.notification-dropdown-body::-webkit-scrollbar-thumb {
    background: #36a8e3;
    border-radius: 3px;
}

.notification-dropdown-body::-webkit-scrollbar-thumb:hover {
    background: #2d8bc0;
}

.notification-dropdown-item {
    text-decoration: none;
    display: block;
}

.notification-item {
    padding: 14px 18px;
    border-bottom: 1px solid #1a3a5a;
    transition: 0.3s;
    cursor: pointer;
    min-height: 80px;
    box-sizing: border-box;
}

.notification-item:hover {
    background: rgba(54, 168, 227, 0.1);
}

.notification-unread {
    background: rgba(54, 168, 227, 0.05);
    border-left: 3px solid #36a8e3;
}

.notification-unread:hover {
    background: rgba(54, 168, 227, 0.1);
}

.notification-title {
    font-weight: bold;
    color: #36a8e3;
    margin-bottom: 6px;
    font-size: 14px;
}

.notification-message {
    color: #91daff;
    font-size: 13px;
    margin-bottom: 6px;
    line-height: 1.4;
}

.notification-date {
    color: #6a8aaa;
    font-size: 11px;
}

.no-notifications {
    text-align: center;
    padding: 50px 20px;
    color: #6a8aaa;
}

.no-notifications i {
    font-size: 48px;
    margin-bottom: 12px;
    color: #36a8e3;
    opacity: 0.5;
}

.no-notifications p {
    margin: 0;
    font-size: 14px;
}

.notification-dropdown-footer {
    padding: 12px;
    text-align: center;
    border-top: 1px solid #36a8e3;
    background: #001530;
}

.notification-dropdown-footer a {
    color: #36a8e3;
    text-decoration: none;
    font-size: 13px;
    transition: 0.3s;
    display: inline-block;
    padding: 6px 16px;
    border-radius: 6px;
    border: 1px solid #36a8e3;
    background: rgba(54, 168, 227, 0.1);
}

.notification-dropdown-footer a:hover {
    text-decoration: none;
    opacity: 0.8;
    background: rgba(54, 168, 227, 0.2);
}

/* Адаптация для мобильных устройств */
@media (max-width: 600px) {
    .notification-dropdown {
        width: 320px;
        right: -60px;
    }
    
    .notification-dropdown-header {
        padding: 12px 15px;
        font-size: 14px;
    }
    
    .notification-item {
        padding: 12px 15px;
    }
    
    .notification-title {
        font-size: 13px;
    }
    
    .notification-message {
        font-size: 12px;
    }
}

@media (max-width: 480px) {
    .notification-dropdown {
        width: 300px;
        right: -70px;
    }
}
</style>

<script>
(function() {
    var toggle = document.getElementById('notification-toggle');
    var dropdown = document.getElementById('notification-dropdown');
    
    if (toggle && dropdown) {
        toggle.addEventListener('click', function(e) {
            e.stopPropagation();
            if (dropdown.style.display === 'none' || dropdown.style.display === '') {
                dropdown.style.display = 'flex';
            } else {
                dropdown.style.display = 'none';
            }
        });
        
        document.addEventListener('click', function(e) {
            if (!toggle.contains(e.target) && !dropdown.contains(e.target)) {
                dropdown.style.display = 'none';
            }
        });
    }
})();
</script>