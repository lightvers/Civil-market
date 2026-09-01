<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property int $user_id
 * @property string $order_number
 * @property int $status_id
 * @property float $total_amount
 * @property string|null $comment
 * @property string|null $created_at
 * @property string|null $expires_at
 *
 * @property OrderStatus $status
 * @property Users $user
 * @property OrderItem[] $orderItems
 */
class Order extends ActiveRecord
{
    // Время жизни заказа в секундах (например, 24 часа = 86400)
    const ORDER_TTL = 86400; // 24 часа
    
    public $items = [];

    public static function tableName()
    {
        return 'order';
    }

    public function rules()
    {
        return [
            [['user_id', 'order_number', 'status_id', 'total_amount'], 'required'],
            [['user_id', 'status_id'], 'integer'],
            [['total_amount'], 'number'],
            [['comment'], 'string'],
            [['created_at', 'expires_at'], 'safe'],
            [['order_number'], 'string', 'max' => 50],
            [['order_number'], 'unique'],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['user_id' => 'id']],
            [['status_id'], 'exist', 'skipOnError' => true, 'targetClass' => OrderStatus::class, 'targetAttribute' => ['status_id' => 'id']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'Пользователь',
            'order_number' => 'Номер заказа',
            'status_id' => 'Статус',
            'total_amount' => 'Сумма заказа',
            'comment' => 'Комментарий',
            'created_at' => 'Дата создания',
            'expires_at' => 'Истекает',
        ];
    }

    /**
     * Связь с пользователем
     */
    public function getUser()
    {
        return $this->hasOne(Users::class, ['id' => 'user_id']);
    }

    /**
     * Связь со статусом
     */
    public function getStatus()
    {
        return $this->hasOne(OrderStatus::class, ['id' => 'status_id']);
    }

    /**
     * Связь с товарами заказа
     */
    public function getOrderItems()
    {
        return $this->hasMany(OrderItem::class, ['order_id' => 'id']);
    }

/**
 * Установка даты истечения заказа
 * @param int $ttl Время жизни в секундах
 */
public function setExpiration($ttl = self::ORDER_TTL)
{
    // Сохраняем в UTC (как в базе данных)
    $this->expires_at = gmdate('Y-m-d H:i:s', time() + $ttl);
}

    /**
 * Проверка, истек ли срок заказа
 * @return bool
 */
/**
 * Проверка, истек ли срок заказа
 * @return bool
 */
/**
 * Проверка, истек ли срок заказа
 * @return bool
 */
public function isExpired()
{
    if ($this->expires_at === null) {
        return false;
    }
    
    // Сравниваем в UTC
    $expiresTimestamp = strtotime($this->expires_at);
    $currentTimestamp = time(); // time() возвращает timestamp UTC
    
    return $currentTimestamp > $expiresTimestamp;
}

    /**
     * Проверка, можно ли автоматически отменить заказ
     * Автоматически отменяются только заказы со статусом "Новый" (1)
     * @return bool
     */
    public function canAutoCancel()
    {
        return $this->status_id == OrderStatus::STATUS_NEW && $this->isExpired();
    }

    /**
     * Автоматическая отмена просроченного заказа
     * @return bool
     */
    public function autoCancel()
    {
        if (!$this->canAutoCancel()) {
            return false;
        }
        
        $transaction = Yii::$app->db->beginTransaction();
        
        try {
            // Возвращаем товары на склад
            foreach ($this->orderItems as $item) {
                $product = $item->product;
                if ($product) {
                    $product->increaseStock($item->quantity);
                }
            }
            
            // Меняем статус на "Отменен"
            $oldStatusId = $this->status_id;
            $this->status_id = OrderStatus::STATUS_CANCELLED;
            
            if (!$this->save(false)) {
                throw new \Exception('Не удалось сохранить статус заказа');
            }
            
            $transaction->commit();
            
            // Логируем автоматическую отмену
            Yii::info("Заказ ID {$this->id} автоматически отменен по истечении срока", 'order');
            
            // Создаем уведомление пользователю
            Notification::create(
                $this->user_id,
                $this->id,
                "Заказ №{$this->order_number} автоматически отменен",
                "Ваш заказ был автоматически отменен, так как не был подтвержден в течение " . (self::ORDER_TTL / 3600) . " часов.",
                'warning'
            );
            
            return true;
            
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error("Ошибка при автоматической отмене заказа ID {$this->id}: " . $e->getMessage(), 'order');
            return false;
        }
    }

    /**
     * Изменение статуса заказа
     * @param int $newStatusId
     * @return bool
     */
    public function changeStatus($newStatusId)
    {
        // Если статус не изменился
        if ($this->status_id == $newStatusId) {
            return true;
        }
        
        // Если заказ истек - нельзя изменить статус (кроме как через autoCancel)
        if ($this->isExpired() && $this->status_id != OrderStatus::STATUS_CANCELLED) {
            Yii::warning("Попытка изменить статус просроченного заказа ID: {$this->id}", 'order');
            return false;
        }
        
        // Валидация: нельзя отменить завершенный заказ
        if ($newStatusId == OrderStatus::STATUS_CANCELLED && $this->status_id == OrderStatus::STATUS_COMPLETED) {
            Yii::warning("Попытка отменить завершенный заказ ID: {$this->id}", 'order');
            return false;
        }
        
        // Валидация: нельзя завершить отмененный заказ
        if ($newStatusId == OrderStatus::STATUS_COMPLETED && $this->status_id == OrderStatus::STATUS_CANCELLED) {
            Yii::warning("Попытка завершить отмененный заказ ID: {$this->id}", 'order');
            return false;
        }
        
        $oldStatusId = $this->status_id;
        $this->status_id = $newStatusId;
        
        // Если заказ переводится в статус "В обработке" - убираем дату истечения
        if ($newStatusId == OrderStatus::STATUS_PROCESSING) {
            $this->expires_at = null;
        }
        
        // Сохраняем (уведомление отправится автоматически в afterSave)
        $saved = $this->save(false);
        
        if ($saved) {
            Yii::info("Статус заказа ID {$this->id} изменен с {$oldStatusId} на {$newStatusId}", 'order');
        } else {
            Yii::error("Не удалось изменить статус заказа ID {$this->id}", 'order');
        }
        
        return $saved;
    }

    /**
     * Автоматическое создание уведомлений при смене статуса
     */
    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);

        // Только при обновлении и изменении статуса
        if (!$insert && isset($changedAttributes['status_id'])) {
            $oldStatusId = $changedAttributes['status_id'];
            $oldStatus = OrderStatus::findOne($oldStatusId);
            $newStatus = $this->status;

            if ($newStatus) {
                $title = "Заказ №" . $this->order_number;
                $oldName = $oldStatus ? $oldStatus->name : 'неизвестен';
                $message = "Статус заказа изменен с «{$oldName}» на «{$newStatus->name}».";
                
                // Типы для стилизации
                $type = 'info';
                if ($newStatus->id == OrderStatus::STATUS_NEW) $type = 'new';
                if ($newStatus->id == OrderStatus::STATUS_PROCESSING) $type = 'processing';
                if ($newStatus->id == OrderStatus::STATUS_COMPLETED) $type = 'completed';
                if ($newStatus->id == OrderStatus::STATUS_CANCELLED) $type = 'cancelled';

                // Создаем уведомление
                Notification::create($this->user_id, $this->id, $title, $message, $type);
            }
        }
    }

    public function beforeSave($insert)
{
    if ($insert) {
        // Устанавливаем дату истечения для нового заказа
        $this->setExpiration();
    } else {
        // Проверяем и отменяем просроченные заказы при сохранении
        if ($this->status_id == OrderStatus::STATUS_NEW && $this->isExpired()) {
            $this->autoCancel();
        }
    }
    
    return parent::beforeSave($insert);
}
    /**
     * Получить название статуса
     * @return string
     */
    public function getStatusName()
    {
        return $this->status ? $this->status->name : 'Неизвестно';
    }

    /**
     * Проверка, можно ли отменить заказ
     * @return bool
     */
    public function getCanCancel()
    {
        return !in_array($this->status_id, [
            OrderStatus::STATUS_COMPLETED,
            OrderStatus::STATUS_CANCELLED
        ]) && !$this->isExpired();
    }

    /**
     * Проверка, можно ли завершить заказ
     * @return bool
     */
    public function getCanComplete()
    {
        return !in_array($this->status_id, [
            OrderStatus::STATUS_COMPLETED,
            OrderStatus::STATUS_CANCELLED
        ]) && !$this->isExpired();
    }
    
    /**
     * Получить оставшееся время жизни заказа в секундах
     * @return int|null
     */
    public function getRemainingTime()
    {
        if ($this->expires_at === null) {
            return null;
        }
        
        $expires = strtotime($this->expires_at);
        $remaining = $expires - time();
        
        return $remaining > 0 ? $remaining : 0;
    }
   /**
 * Получить оставшееся время в читаемом формате
 * @return string
 */
public function getRemainingTimeFormatted()
{
    $remaining = $this->getRemainingTime();
    
    if ($remaining === null || $remaining <= 0) {
        return 'Истек';
    }
    
    $hours = floor($remaining / 3600);
    $minutes = floor(($remaining % 3600) / 60);
    $seconds = $remaining % 60;
    
    if ($hours > 0) {
        return "{$hours} ч " . ($minutes > 0 ? "{$minutes} мин" : '');
    }
    
    if ($minutes > 0) {
        return "{$minutes} мин {$seconds} с";
    }
    
    return "{$seconds} с";
}

   /**
 * Проверка и отмена просроченных заказов пользователя
 * @param int $userId
 * @return int количество отмененных заказов
 */
public static function cancelExpiredForUser($userId)
{
    $now = date('Y-m-d H:i:s'); // Локальное время Екатеринбурга
    
    $expiredOrders = self::find()
        ->where(['user_id' => $userId, 'status_id' => OrderStatus::STATUS_NEW])
        ->andWhere(['<=', 'expires_at', $now])
        ->all();
    
    $cancelledCount = 0;
    foreach ($expiredOrders as $order) {
        if ($order->autoCancel()) {
            $cancelledCount++;
        }
    }
    
    return $cancelledCount;
}
/**
 * Автоматическая отмена всех просроченных заказов
 * @return int количество отмененных заказов
 */
public static function autoCancelExpired()
{
    $expiredOrders = self::find()
        ->where(['status_id' => OrderStatus::STATUS_NEW])
        ->andWhere(['<=', 'expires_at', date('Y-m-d H:i:s')])
        ->all();
    
    $cancelled = 0;
    foreach ($expiredOrders as $order) {
        if ($order->autoCancel()) {
            $cancelled++;
        }
    }
    
    return $cancelled;
}
}