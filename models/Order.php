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
 *
 * @property OrderStatus $status
 * @property Users $user
 * @property OrderItem[] $orderItems
 */
class Order extends ActiveRecord
{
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
            [['created_at'], 'safe'],
            [['order_number'], 'string', 'max' => 50],
            [['order_number'], 'unique'],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['user_id' => 'id']],
            [['status_id'], 'exist', 'skipOnError' => true, 'targetClass' => OrderStatus::class, 'targetAttribute' => ['status_id' => 'id']],
        ];
    }

    // СВЯЗЬ С ПОЛЬЗОВАТЕЛЕМ (Оставляем только одну копию)
    public function getUser()
    {
        return $this->hasOne(Users::class, ['id' => 'user_id']);
    }

    // СВЯЗЬ СО СТАТУСОМ
    public function getStatus()
    {
        return $this->hasOne(OrderStatus::class, ['id' => 'status_id']);
    }

    // СВЯЗЬ С ТОВАРАМИ (Добавляем сюда)
    public function getOrderItems()
    {
        return $this->hasMany(OrderItem::class, ['order_id' => 'id']);
    }

    /**
     * Автоматическое создание уведомлений при смене статуса
     */
    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);

        if (!$insert && isset($changedAttributes['status_id'])) {
            $oldStatusId = $changedAttributes['status_id'];
            $oldStatus = OrderStatus::findOne($oldStatusId);
            $newStatus = $this->status;

            if ($newStatus) {
                $title = "Заказ №" . $this->order_number;
                $oldName = $oldStatus ? $oldStatus->name : 'неизвестен';
                $message = "Статус заказа изменен с «{$oldName}» на «{$newStatus->name}».";
                
                // Типы для стилизации (согласно вашим цветам)
                $type = 'new'; 
                if ($newStatus->id == 2) $type = 'pending';
                if ($newStatus->id == 3) $type = 'completed';
                if ($newStatus->id == 4) $type = 'cancelled';

                Notification::create($this->user_id, $this->id, $title, $message, $type);
            }
        }
    }
}