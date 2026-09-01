<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property int $user_id
 * @property int|null $order_id
 * @property string $title
 * @property string $message
 * @property int $is_read
 * @property int $is_archived
 * @property string $type
 * @property string $created_at
 */
class Notification extends ActiveRecord
{
    public static function tableName()
    {
        return 'notification';
    }

    public function rules()
    {
        return [
            [['user_id', 'title', 'message'], 'required'],
            [['user_id', 'order_id', 'is_read', 'is_archived'], 'integer'],
            [['message'], 'string'],
            [['created_at'], 'safe'],
            [['title', 'type'], 'string', 'max' => 255],
            ['is_read', 'default', 'value' => 0],
            ['is_archived', 'default', 'value' => 0],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'Пользователь',
            'order_id' => 'Заказ',
            'title' => 'Заголовок',
            'message' => 'Сообщение',
            'is_read' => 'Прочитано',
            'is_archived' => 'В архиве',
            'type' => 'Тип',
            'created_at' => 'Дата создания',
        ];
    }

    public function getUser()
    {
        return $this->hasOne(Users::class, ['id' => 'user_id']);
    }

    public function getOrder()
    {
        return $this->hasOne(Order::class, ['id' => 'order_id']);
    }

    /**
     * Создание уведомления
     */
    public static function create($userId, $orderId, $title, $message, $type = 'new')
    {
        $notification = new self();
        $notification->user_id = $userId;
        $notification->order_id = $orderId;
        $notification->title = $title;
        $notification->message = $message;
        $notification->type = $type;
        $notification->created_at = date('Y-m-d H:i:s');
        $notification->is_read = 0;
        $notification->is_archived = 0;
        return $notification->save();
    }

    /**
     * Получение последних уведомлений
     */
    public static function getRecent($userId, $limit = 5)
    {
        return self::find()
            ->where(['user_id' => $userId, 'is_archived' => 0])
            ->orderBy(['created_at' => SORT_DESC])
            ->limit($limit)
            ->all();
    }

    /**
     * Получение количества непрочитанных уведомлений
     */
    public static function getUnreadCount($userId)
    {
        if (!$userId) {
            return 0;
        }
        
        return (int)self::find()
            ->where(['user_id' => $userId, 'is_read' => 0, 'is_archived' => 0])
            ->count();
    }

    /**
     * Отметить как прочитанное
     */
    public function markAsRead()
    {
        if (!$this->is_read) {
            $this->is_read = 1;
            return $this->save(false);
        }
        return true;
    }
    
    /**
     * Отметить все уведомления пользователя как прочитанные
     */
    public static function markAllAsReadByUser($userId)
    {
        return self::updateAll(['is_read' => 1], ['user_id' => $userId, 'is_archived' => 0]);
    }
}