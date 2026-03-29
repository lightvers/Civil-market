<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "contact_messages".
 *
 * @property int $id
 * @property int|null $user_id
 * @property string $name
 * @property string $email
 * @property string $subject
 * @property string $body
 * @property int $status
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property Users $user
 */
class ContactMessage extends ActiveRecord
{
    const STATUS_NEW = 0;
    const STATUS_READ = 1;
    const STATUS_ANSWERED = 2;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'contact_messages';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'email', 'subject', 'body'], 'required'],
            [['body'], 'string'],
            [['status', 'user_id'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['name', 'subject'], 'string', 'max' => 255],
            [['email'], 'string', 'max' => 100],
            [['email'], 'email'],
            ['status', 'default', 'value' => self::STATUS_NEW],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'Пользователь',
            'name' => 'Имя',
            'email' => 'Email',
            'subject' => 'Тема',
            'body' => 'Сообщение',
            'status' => 'Статус',
            'created_at' => 'Дата создания',
            'updated_at' => 'Дата обновления',
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'timestamp' => [
                'class' => 'yii\behaviors\TimestampBehavior',
                'attributes' => [
                    ActiveRecord::EVENT_BEFORE_INSERT => ['created_at', 'updated_at'],
                    ActiveRecord::EVENT_BEFORE_UPDATE => ['updated_at'],
                ],
                'value' => date('Y-m-d H:i:s'),
            ],
        ];
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(Users::class, ['id' => 'user_id']);
    }

    /**
     * Получить статус в виде текста
     */
    public function getStatusText()
    {
        $statuses = [
            self::STATUS_NEW => 'Новое',
            self::STATUS_READ => 'Прочитано',
            self::STATUS_ANSWERED => 'Отвечено',
        ];
        return $statuses[$this->status] ?? 'Неизвестно';
    }

    /**
     * Получить цвет статуса для CSS
     */
    public function getStatusColor()
    {
        $colors = [
            self::STATUS_NEW => 'warning',
            self::STATUS_READ => 'info',
            self::STATUS_ANSWERED => 'success',
        ];
        return $colors[$this->status] ?? 'secondary';
    }
    
    /**
     * Получить имя пользователя или "Гость"
     */
    public function getUserName()
    {
        return $this->user ? $this->user->first_name . ' ' . $this->user->last_name : 'Гость (не авторизован)';
    }
}