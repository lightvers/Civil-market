<?php
use yii\helpers\Url;
use yii\helpers\Html;
?>

<div class="notification-dropdown">
    <a href="#" class="notification-icon" id="notificationToggle">
        <i class="fa-regular fa-bell" style="font-size: 23px;"></i>
        <?php if ($unreadCount > 0): ?>
            <span class="notification-badge" id="notificationBadge"><?= $unreadCount ?></span>
        <?php endif; ?>
    </a>
    
    <div class="notification-dropdown-menu" id="notificationMenu" style="display: none;">
        <div class="notification-header">
            <strong>Уведомления</strong>
            <?php if ($unreadCount > 0): ?>
                <a href="#" id="markAllReadLink" class="mark-all-link" data-url="<?= Url::to(['/notification/mark-all-as-read']) ?>">✓ Отметить все</a>
            <?php endif; ?>
        </div>
        
        <div class="notification-list" id="notificationList">
            <?php if (empty($recentNotifications)): ?>
                <div class="notification-empty">Нет уведомлений</div>
            <?php else: ?>
                <?php foreach ($recentNotifications as $notif): ?>
                    <div class="notification-item-wrapper <?= !$notif->is_read ? 'unread-wrapper' : '' ?>" data-id="<?= $notif->id ?>">
                        <a href="<?= Url::to(['/notification/view', 'id' => $notif->id]) ?>" class="notification-item <?= !$notif->is_read ? 'unread' : '' ?>">
                            <div class="notification-content">
                                <div class="notification-title"><?= Html::encode($notif->title) ?></div>
                                <div class="notification-message"><?= Html::encode(mb_substr($notif->message, 0, 50)) ?>...</div>
                                <div class="notification-time"><?= Yii::$app->formatter->asRelativeTime($notif->created_at) ?></div>
                            </div>
                            <?php if (!$notif->is_read): ?>
                                <span class="notification-new-badge">NEW</span>
                            <?php endif; ?>
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <div class="notification-footer">
            <a href="<?= Url::to(['/notification/index']) ?>">Все уведомления →</a>
        </div>
    </div>
</div>

<script>
(function() {
    var toggle = document.getElementById('notificationToggle');
    var menu = document.getElementById('notificationMenu');
    var markAllLink = document.getElementById('markAllReadLink');
    var badge = document.getElementById('notificationBadge');
    var notificationList = document.getElementById('notificationList');
    
    function markAllAsRead(e) {
        if (e) {
            e.preventDefault();
            e.stopPropagation();
        }
        
        var url = markAllLink ? markAllLink.getAttribute('data-url') : '<?= Url::to(['/notification/mark-all-as-read']) ?>';
        
        fetch(url, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/json',
                'X-CSRF-Token': '<?= Yii::$app->request->csrfToken ?>'
            },
            credentials: 'same-origin'
        })
        .then(function(response) {
            return response.json();
        })
        .then(function(data) {
            if (data.success) {
                var unreadWrappers = document.querySelectorAll('.notification-item-wrapper.unread-wrapper');
                unreadWrappers.forEach(function(wrapper) {
                    wrapper.remove();
                });
                
                if (badge) {
                    badge.style.display = 'none';
                }
                
                if (markAllLink) {
                    markAllLink.style.display = 'none';
                }
                
                var remaining = document.querySelectorAll('.notification-item-wrapper');
                if (remaining.length === 0 && notificationList) {
                    notificationList.innerHTML = '<div class="notification-empty">Нет уведомлений</div>';
                }
            }
        })
        .catch(function(error) {
            console.error('Error:', error);
        });
    }
    
    if (markAllLink) {
        markAllLink.addEventListener('click', markAllAsRead);
    }
    
    if (toggle && menu) {
        toggle.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            menu.style.display = menu.style.display === 'none' ? 'block' : 'none';
        });
        
        document.addEventListener('click', function(e) {
            if (toggle && menu && !toggle.contains(e.target) && !menu.contains(e.target)) {
                menu.style.display = 'none';
            }
        });
    }
})();
</script>

<style>
/* Твои исходные стили (не тронуты) */
.notification-item-wrapper {
    transition: opacity 0.3s ease;
}
.notification-item-wrapper.unread-wrapper {
    background-color: rgba(54, 168, 227, 0.1);
}
.notification-badge[style*="display: none"] {
    display: none !important;
}

/* === ДОБАВЛЕН ТОЛЬКО АДАПТИВ ДЛЯ МОБИЛКИ (не меняет твои стили) === */
@media (max-width: 768px) {
    /* Само выпадающее меню на мобилке — на всю ширину, фиксированное позиционирование */
    .notification-dropdown {
        position: static;
    }
    
    .notification-dropdown-menu {
        position: fixed !important;
        top: 50px !important; /* подстрой под свою шапку, если нужно */
        left: 10px !important;
        right: 10px !important;
        width: auto !important;
        max-width: none !important;
        min-width: auto !important;
        border-radius: 12px !important;
        max-height: 80vh;
        overflow-y: auto;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        z-index: 10000;
    }
    
    /* Иконка и бейдж не трогаем, оставляем как есть */
    
    /* Делаем элементы уведомлений удобнее для пальца */
    .notification-item {
        padding: 14px 12px !important;
        display: flex !important;
        align-items: flex-start !important;
        gap: 10px;
    }
    
    /* Заголовок и текст чуть крупнее для читаемости */
    .notification-title {
        font-size: 15px !important;
        font-weight: 500;
    }
    
    .notification-message {
        font-size: 13px !important;
        line-height: 1.4;
    }
    
    .notification-time {
        font-size: 11px !important;
        margin-top: 6px;
    }
    
    /* NEW-бейдж не ломает вёрстку */
    .notification-new-badge {
        flex-shrink: 0;
        margin-left: 8px;
        font-size: 10px;
        padding: 2px 8px;
    }
    
    /* Шапка и футер тоже адаптируются */
    .notification-header {
        padding: 12px 16px !important;
        flex-wrap: wrap;
        gap: 8px;
    }
    
    .notification-footer {
        padding: 12px 16px !important;
    }
    
    /* Ссылка "Отметить все" не переносится криво */
    .mark-all-link {
        white-space: nowrap;
    }
    
    /* Пустое состояние */
    .notification-empty {
        padding: 32px 20px !important;
        font-size: 14px;
    }
}

/* Для совсем маленьких экранов (до 480px) можно чуть уменьшить отступы */
@media (max-width: 480px) {
    .notification-dropdown-menu {
        top: 45px !important;
        left: 8px !important;
        right: 8px !important;
        border-radius: 10px !important;
    }
    
    .notification-item {
        padding: 12px 10px !important;
    }
}
</style>