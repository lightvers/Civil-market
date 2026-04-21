<?php

namespace app\controllers;

use Yii;
use app\models\Order;
use app\models\OrderItem;
use app\models\Cart;
use app\models\CartItem;
use app\models\Product;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\AccessControl;

class OrderController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }

    /**
     * Создание заказа из корзины
     */
    public function actionCreate()
    {
        $cart = Cart::find()->where(['user_id' => Yii::$app->user->id])->one();
        
        if (!$cart || empty($cart->cartItems)) {
            Yii::$app->session->setFlash('error', 'Корзина пуста');
            return $this->redirect(['/cart/index']);
        }
        
        $transaction = Yii::$app->db->beginTransaction();
        
        try {
            // Проверяем наличие всех товаров на складе
            $errors = [];
            foreach ($cart->cartItems as $item) {
                $product = $item->product;
                if (!$product->isAvailable($item->quantity)) {
                    $errors[] = "Товар '{$product->name}' доступен в количестве {$product->getAvailableQuantity()} шт. Вы запросили {$item->quantity} шт.";
                }
            }
            
            if (!empty($errors)) {
                $transaction->rollBack();
                Yii::$app->session->setFlash('error', implode('<br>', $errors));
                return $this->redirect(['/cart/index']);
            }
            
            // Создаем заказ
            $order = new Order();
            $order->user_id = Yii::$app->user->id;
            $order->order_number = $this->generateOrderNumber();
            $order->status_id = 1; // Новый заказ
            $order->total_amount = $cart->getTotalPrice();
            $order->created_at = date('Y-m-d H:i:s');
            
            if (!$order->save()) {
                throw new \Exception('Не удалось создать заказ');
            }
            
            // Создаем позиции заказа и списываем товары со склада
            foreach ($cart->cartItems as $cartItem) {
                $orderItem = new OrderItem();
                $orderItem->order_id = $order->id;
                $orderItem->product_id = $cartItem->product_id;
                $orderItem->price = $cartItem->price;
                $orderItem->quantity = $cartItem->quantity;
                
                if (!$orderItem->save()) {
                    throw new \Exception('Не удалось создать позицию заказа');
                }
                
                // Списываем товар со склада
                $product = $cartItem->product;
                if (!$product->decreaseStock($cartItem->quantity)) {
                    throw new \Exception("Не удалось списать товар '{$product->name}' со склада");
                }
            }
            
            // Очищаем корзину
            CartItem::deleteAll(['cart_id' => $cart->id]);
            
            $transaction->commit();
            
            Yii::$app->session->setFlash('success', 'Заказ успешно оформлен! Номер заказа: ' . $order->order_number);
            return $this->redirect(['/order/view', 'id' => $order->id]);
            
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::$app->session->setFlash('error', 'Ошибка при оформлении заказа: ' . $e->getMessage());
            return $this->redirect(['/cart/index']);
        }
    }
    
    /**
     * Отмена заказа (только для админа, возврат товаров на склад)
     * @param int $id
     * @return \yii\web\Response
     */
    public function actionCancel($id)
    {
        // Проверяем, что пользователь - админ
        if (Yii::$app->user->isGuest || !Yii::$app->user->can('admin')) {
            throw new NotFoundHttpException('Страница не найдена');
        }
        
        $order = $this->findOrder($id);
        
        // Проверяем, можно ли отменить заказ (только не завершенные и не отмененные)
        if ($order->status_id == 3) {
            Yii::$app->session->setFlash('error', 'Нельзя отменить завершенный заказ');
            return $this->redirect(['/admin/order/view', 'id' => $order->id]);
        }
        
        if ($order->status_id == 4) {
            Yii::$app->session->setFlash('error', 'Заказ уже отменен');
            return $this->redirect(['/admin/order/view', 'id' => $order->id]);
        }
        
        $transaction = Yii::$app->db->beginTransaction();
        
        try {
            // Возвращаем товары на склад
            $orderItems = OrderItem::find()->where(['order_id' => $order->id])->all();
            
            foreach ($orderItems as $item) {
                $product = $item->product;
                if ($product) {
                    // Возвращаем количество товара на склад
                    if (!$product->increaseStock($item->quantity)) {
                        throw new \Exception("Не удалось вернуть товар '{$product->name}' на склад");
                    }
                }
            }
            
            // Меняем статус заказа на "Отменен" (4)
            $order->status_id = 4;
            if (!$order->save()) {
                throw new \Exception('Не удалось обновить статус заказа');
            }
            
            $transaction->commit();
            
            Yii::$app->session->setFlash('success', 'Заказ №' . $order->order_number . ' отменен. Товары возвращены на склад.');
            
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::$app->session->setFlash('error', 'Ошибка при отмене заказа: ' . $e->getMessage());
        }
        
        return $this->redirect(['/admin/order/view', 'id' => $order->id]);
    }
    
    /**
     * Генерация уникального номера заказа
     * @return string
     */
    private function generateOrderNumber()
    {
        $prefix = 'ORD';
        $date = date('Ymd');
        $random = mt_rand(1000, 9999);
        
        $number = $prefix . $date . $random;
        
        // Проверяем уникальность
        while (Order::findOne(['order_number' => $number])) {
            $random = mt_rand(1000, 9999);
            $number = $prefix . $date . $random;
        }
        
        return $number;
    }
    
    /**
     * Просмотр заказа (для пользователя)
     * @param int $id
     * @return string
     */
    public function actionView($id)
    {
        $order = $this->findOrder($id);
        
        // Проверяем, что заказ принадлежит текущему пользователю
        if ($order->user_id !== Yii::$app->user->id) {
            throw new NotFoundHttpException('Заказ не найден');
        }
        
        $items = $order->getOrderItems()->with('product')->all();
        
        return $this->render('view', [
            'order' => $order,
            'items' => $items,
        ]);
    }
    
    /**
     * История заказов пользователя
     * @return string
     */
    public function actionHistory()
    {
        $orders = Order::find()
            ->where(['user_id' => Yii::$app->user->id])
            ->with('status')
            ->orderBy(['created_at' => SORT_DESC])
            ->all();
        
        return $this->render('history', [
            'orders' => $orders,
        ]);
    }
    
    /**
     * Находит модель заказа
     * @param int $id
     * @return Order
     * @throws NotFoundHttpException
     */
    protected function findOrder($id)
    {
        if (($order = Order::findOne($id)) !== null) {
            return $order;
        }
        
        throw new NotFoundHttpException('Заказ не найден');
    }

        /**
     * Отправка уведомления пользователю о смене статуса
     */
    public function sendStatusChangeNotification($oldStatus, $newStatus)
    {
        if (!$this->user) {
            return false;
        }
        
        $title = "Статус заказа №{$this->order_number} изменен";
        
        $message = "Статус вашего заказа от " . Yii::$app->formatter->asDate($this->created_at) . " ";
        $message .= "изменен с «{$oldStatus->name}» на «{$newStatus->name}».";
        
        $type = 'info';
        if ($newStatus->id == 3) { // Завершен
            $type = 'success';
            $message .= " Заказ успешно выполнен. Спасибо за покупку!";
        } elseif ($newStatus->id == 4) { // Отменен
            $type = 'danger';
            $message .= " Заказ отменен.";
        } elseif ($newStatus->id == 2) { // В обработке
            $type = 'warning';
            $message .= " Заказ принят в обработку.";
        }
        
        return Notification::create($this->user_id, $this->id, $title, $message, $type);
    }
    
    /**
     * Обновление статуса с отправкой уведомления
     */
    public function changeStatus($newStatusId, $sendNotification = true)
    {
        if ($this->status_id == $newStatusId) {
            return true;
        }
        
        $oldStatus = $this->status;
        
        $this->status_id = $newStatusId;
        
        if ($this->save(false)) {
            if ($sendNotification) {
                $newStatus = $this->status;
                $this->sendStatusChangeNotification($oldStatus, $newStatus);
            }
            
            return true;
        }
        
        return false;
    }
}