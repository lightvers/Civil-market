<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "order".
 *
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
 */
class Order extends \yii\db\ActiveRecord
{

 public $items = [];
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'order';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['comment'], 'default', 'value' => null],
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

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'Пользователь',
            'order_number' => 'Номер заказа',
            'status_id' => 'Статус',
            'total_amount' => 'Общая сумма',
            'comment' => 'Комментарий',
            'created_at' => 'Дата создания',
        ];
    }

    /**
     * Gets query for [[Status]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStatus()
    {
        return $this->hasOne(OrderStatus::class, ['id' => 'status_id']);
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
}