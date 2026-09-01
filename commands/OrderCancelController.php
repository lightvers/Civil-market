<?php

namespace app\commands;

use Yii;
use yii\console\Controller;
use app\models\Order;
use app\models\OrderStatus;

class OrderCancelController extends Controller
{
    /**
     * Отмена просроченных заказов
     * Запуск: php yii order-cancel/process
     */
   public function actionProcess()
    {
        // Используем UTC для консоли
        date_default_timezone_set('UTC');
        
        $now = gmdate('Y-m-d H:i:s');
        echo "[" . $now . " UTC] Поиск просроченных заказов...\n";
        
        $expiredOrders = Order::find()
            ->where(['status_id' => OrderStatus::STATUS_NEW])
            ->andWhere(['<=', 'expires_at', $now])
            ->all();
        
        $count = count($expiredOrders);
        
        if ($count === 0) {
            echo "[" . $now . "] Просроченных заказов не найдено\n";
            return 0;
        }
        
        echo "[" . $now . "] Найдено просроченных заказов: {$count}\n";
        
        $cancelled = 0;
        
        foreach ($expiredOrders as $order) {
            echo "  Обработка заказа #{$order->id} ({$order->order_number})... ";
            echo "expires_at={$order->expires_at}, now={$now}";
            
            if ($order->autoCancel()) {
                $cancelled++;
                echo " => ОТМЕНЕН\n";
            } else {
                echo " => ОШИБКА\n";
            }
        }
        
        echo "[" . date('Y-m-d H:i:s') . "] Отменено заказов: {$cancelled}\n";
        
        return 0;
    }
}