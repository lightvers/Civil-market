<?php

namespace app\widgets;

use Yii;
use yii\base\Widget;
use app\models\Notification;

class NotificationWidget extends Widget
{
    public function run()
    {
        if (Yii::$app->user->isGuest) {
            return $this->render('notification-widget', [
                'unreadCount' => 0,
                'recentNotifications' => [],
                'isGuest' => true,
            ]);
        }

        $userId = Yii::$app->user->id;
        $unreadCount = Notification::getUnreadCount($userId);

        // Показываем только непрочитанные уведомления (не в архиве)
        $recentNotifications = Notification::find()
            ->where(['user_id' => $userId, 'is_read' => 0, 'is_archived' => 0])
            ->orderBy(['created_at' => SORT_DESC])
            ->limit(5)
            ->all();

        return $this->render('notification-widget', [
            'unreadCount' => $unreadCount,
            'recentNotifications' => $recentNotifications,
            'isGuest' => false,
        ]);
    }
}