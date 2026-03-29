<?php

namespace app\models;

use Yii;
use yii\base\Model;

class OrderForm extends Model
{
    public $user_id;
    public $order_number;
    public $status_id;
    public $total_amount;
    public $comment;
    public $items = [];
    public $addItem = false;

    public function rules()
    {
        return [
            [['user_id', 'order_number', 'status_id'], 'required'],
            [['user_id', 'status_id'], 'integer'],
            [['total_amount'], 'number'],
            [['comment'], 'string'],
            [['order_number'], 'string', 'max' => 50],
            [['items'], 'safe'],
            [['addItem'], 'boolean'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'user_id' => 'Пользователь',
            'order_number' => 'Номер заказа',
            'status_id' => 'Статус',
            'total_amount' => 'Общая сумма',
            'comment' => 'Комментарий',
        ];
    }

    public function save()
    {
        $transaction = Yii::$app->db->beginTransaction();
        try {
            // Создаем заказ
            $order = new Order();
            $order->user_id = $this->user_id;
            $order->order_number = $this->order_number;
            $order->status_id = $this->status_id;
            $order->total_amount = $this->total_amount;
            $order->comment = $this->comment;
            
            if (!$order->save()) {
                $transaction->rollBack();
                return false;
            }

            // Создаем позиции заказа (прямо в таблицу order_item)
            foreach ($this->items as $item) {
                $sql = "INSERT INTO order_item (order_id, product_id, price, quantity) 
                        VALUES (:order_id, :product_id, :price, :quantity)";
                Yii::$app->db->createCommand($sql, [
                    ':order_id' => $order->id,
                    ':product_id' => $item['product_id'],
                    ':price' => $item['price'],
                    ':quantity' => $item['quantity'],
                ])->execute();
            }

            $transaction->commit();
            return true;
        } catch (\Exception $e) {
            $transaction->rollBack();
            return false;
        }
    }
}