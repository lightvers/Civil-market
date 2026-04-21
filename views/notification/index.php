<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Уведомления';

// Функция для русского форматирования даты
function ruDate($date)
{
    $now = new DateTime();
    $diff = $now->diff(new DateTime($date));
    
    if ($diff->days == 0) {
        if ($diff->h == 0) {
            if ($diff->i == 0) {
                return 'только что';
            }
            return $diff->i . ' минут назад';
        }
        return $diff->h . ' ' . getNumEnding($diff->h, ['час', 'часа', 'часов']) . ' назад';
    } elseif ($diff->days == 1) {
        return 'вчера';
    } elseif ($diff->days <= 4) {
        return $diff->days . ' ' . getNumEnding($diff->days, ['день', 'дня', 'дней']) . ' назад';
    } else {
        return date('d.m.Y', strtotime($date));
    }
}

function getNumEnding($number, $titles)
{
    $cases = [2, 0, 1, 1, 1, 2];
    return $titles[($number % 100 > 4 && $number % 100 < 20) ? 2 : $cases[min($number % 10, 5)]];
}
?>

<style>
.notifications-index {
    padding: 20px;
}

.notifications-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    flex-wrap: wrap;
    gap: 15px;
}

.notifications-title {
    color: #36a8e3;
    margin: 0;
}

.notifications-controls {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    flex-wrap: wrap;
    gap: 15px;
}

.tabs-group {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.tab-btn {
    background: #001530;
    color: #36a8e3;
    border: 1px solid #36a8e3;
    padding: 8px 20px;
    text-decoration: none;
    border-radius: 6px;
    display: inline-block;
    transition: all 0.3s;
}

.tab-btn.active {
    background: #36a8e3;
    color: white;
}

.mark-all-btn {
    background: #36a8e3;
    padding: 10px;
    border-radius: 6px;
    color: white;
    text-decoration: none;
    display: inline-block;
    transition: opacity 0.3s;
    white-space: nowrap;
}

.mark-all-btn:hover {
    opacity: 0.9;
    text-decoration: none;
    color: white;
}

.notification-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 0;
    border-bottom: 1px solid #295d7c;
    gap: 20px;
}

.notification-content {
    flex: 1;
    min-width: 0; /* Важно для обрезания текста */
}

.notification-link {
    text-decoration: none;
    display: block;
}

.notification-title-wrap {
    color: #36a8e3;
    font-weight: bold;
    margin-bottom: 5px;
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
}

.new-label {
    background: #c34339;
    color: white;
    padding: 2px 8px;
    border-radius: 4px;
    font-size: 10px;
    white-space: nowrap;
}

.notification-text {
    color: #fff;
    margin-bottom: 8px;
    word-wrap: break-word;
    overflow-wrap: break-word;
}

.notification-time {
    color: #666;
    font-size: 12px;
}

.notification-actions {
    display: flex;
    gap: 5px;
    flex-shrink: 0;
}

.action-link {
    background: rgba(54, 168, 227, 0.1);
    border: 1px solid #36a8e3;
    padding: 10px 30px;
    border-radius: 6px;
    color: #36a8e3;
    text-decoration: none;
    display: inline-block;
    transition: all 0.3s;
    white-space: nowrap;
}

.action-link:hover {
    background: rgba(54, 168, 227, 0.2);
    text-decoration: none;
    color: #36a8e3;
}

.action-link-small {
    padding: 10px 15px;
}

.empty-state {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 60vh;
    text-align: center;
    color: #91daff;
}

.empty-content {
    padding: 30px;
}

/* Адаптив для планшетов */
@media (max-width: 768px) {
    .notifications-index {
        padding: 15px;
    }
    
    .notification-item {
        padding: 12px 0;
        gap: 15px;
    }
    
    .action-link {
        padding: 8px 20px;
    }
    
    .action-link-small {
        padding: 8px 12px;
    }
    
    .notification-title-wrap {
        font-size: 14px;
    }
    
    .notification-text {
        font-size: 13px;
    }
}

/* Адаптив для телефонов */
@media (max-width: 600px) {
    .notifications-index {
        padding: 10px;
    }
    
    .notifications-header {
        margin-bottom: 15px;
    }
    
    .notifications-title {
        font-size: 20px;
    }
    
    .notifications-controls {
        flex-direction: column;
        align-items: stretch;
        margin-bottom: 15px;
    }
    
    .tabs-group {
        justify-content: stretch;
    }
    
    .tab-btn {
        flex: 1;
        text-align: center;
        padding: 8px 12px;
        font-size: 14px;
    }
    
    .mark-all-btn {
        text-align: center;
        padding: 8px 12px;
        font-size: 14px;
    }
    
    .notification-item {
        flex-direction: row;
        align-items: center;
        padding: 12px 0;
        gap: 12px;
    }
    
    .notification-content {
        flex: 1;
    }
    
    .notification-title-wrap {
        font-size: 14px;
    }
    
    .notification-text {
        font-size: 12px;
    }
    
    .notification-time {
        font-size: 11px;
    }
    
    .notification-actions {
        flex-shrink: 0;
    }
    
    .action-link {
        padding: 6px 15px;
        font-size: 12px;
        white-space: nowrap;
    }
    
    .action-link-small {
        padding: 6px 12px;
    }
}

/* Адаптив для маленьких телефонов */
@media (max-width: 480px) {
    .notifications-index {
        padding: 8px;
    }
    
    .notifications-title {
        font-size: 18px;
    }
    
    .tab-btn {
        padding: 6px 10px;
        font-size: 13px;
    }
    
    .mark-all-btn {
        padding: 6px 10px;
        font-size: 13px;
    }
    
    .notification-item {
        gap: 10px;
        padding: 10px 0;
    }
    
    .notification-title-wrap {
        font-size: 13px;
    }
    
    .notification-text {
        font-size: 11px;
    }
    
    .action-link {
        padding: 5px 12px;
        font-size: 11px;
    }
    
    .action-link-small {
        padding: 5px 10px;
    }
}

/* Для очень маленьких экранов - кнопка может быть чуть меньше */
@media (max-width: 380px) {
    .action-link {
        padding: 5px 10px;
        font-size: 10px;
    }
    
    .notification-title-wrap {
        font-size: 12px;
    }
    
    .notification-text {
        font-size: 10px;
    }
}
</style>

<div class="notifications-index">
    <div class="notifications-header">
        <h2 class="notifications-title"><?= Html::encode($this->title) ?></h2>
    </div>

    <div class="notifications-controls">
        <div class="tabs-group">
            <a href="?tab=active" class="tab-btn <?= $tab == 'active' ? 'active' : '' ?>">Активные</a>
            <a href="?tab=archived" class="tab-btn <?= $tab == 'archived' ? 'active' : '' ?>">Архив</a>
        </div>
        <a href="<?= Url::to(['mark-all-as-read', 'tab' => $tab]) ?>" class="mark-all-btn">✓ Прочитать все</a>
    </div>

    <div>
        <?php if (empty($notifications)): ?>
            <div class="empty-state">
                <div class="empty-content">Нет уведомлений</div>
            </div>
        <?php else: ?>
            <?php foreach ($notifications as $n): ?>
                <div class="notification-item">
                    <div class="notification-content">
                        <a href="<?= Url::to(['view', 'id' => $n->id]) ?>" class="notification-link">
                            <div class="notification-title-wrap">
                                <?= Html::encode($n->title) ?>
                                <?php if (!$n->is_read && $tab != 'archived'): ?>
                                    <span class="new-label">Новое</span>
                                <?php endif; ?>
                            </div>
                            <div class="notification-text"><?= Html::encode($n->message) ?></div>
                            <div class="notification-time"><?= ruDate($n->created_at) ?></div>
                        </a>
                    </div>
                    <div class="notification-actions">
                        <?php if ($tab == 'archived'): ?>
                            <a href="<?= Url::to(['restore', 'id' => $n->id]) ?>" class="action-link action-link-small">Восстановить</a>
                        <?php else: ?>
                            <a href="<?= Url::to(['archive', 'id' => $n->id]) ?>" class="action-link">В архив</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>