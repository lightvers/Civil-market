<?php

namespace app\controllers;

use Yii;
use app\models\Order;
use app\models\OrderForm;
use app\models\OrderItem;
use app\models\Cart;
use app\models\CartItem;
use app\models\Product;
use app\models\Notification;
use app\models\Users;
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
     * Страница оформления заказа (показывает форму)
     */
    public function actionCreate()
    {
        $cart = Cart::find()->where(['user_id' => Yii::$app->user->id])->one();
        
        if (!$cart || empty($cart->cartItems)) {
            Yii::$app->session->setFlash('error', 'Корзина пуста');
            return $this->redirect(['/cart/index']);
        }
        
        // Проверяем наличие всех товаров на складе
        $errors = [];
        foreach ($cart->cartItems as $item) {
            $product = $item->product;
            if (!$product->isAvailable($item->quantity)) {
                $errors[] = "Товар '{$product->name}' доступен в количестве {$product->getAvailableQuantity()} шт. Вы запросили {$item->quantity} шт.";
            }
        }
        
        if (!empty($errors)) {
            Yii::$app->session->setFlash('error', implode('<br>', $errors));
            return $this->redirect(['/cart/index']);
        }
        
        // Создаем форму заказа
        $model = new OrderForm();
        
        // Заполняем данными из корзины
        $model->user_id = Yii::$app->user->id;
        $model->order_number = $this->generateOrderNumber();
        $model->status_id = 1; // Новый заказ
        $model->total_amount = $cart->getTotalPrice();
        
        // Добавляем товары из корзины
        foreach ($cart->cartItems as $item) {
            $model->items[] = [
                'product_id' => $item->product_id,
                'price' => $item->price,
                'quantity' => $item->quantity,
            ];
        }
        
        return $this->render('create', [
            'model' => $model,
            'cart' => $cart,
        ]);
    }
    
    /**
     * Подтверждение и сохранение заказа
     */
    public function actionConfirm()
    {
        $cart = Cart::find()->where(['user_id' => Yii::$app->user->id])->one();
        
        if (!$cart || empty($cart->cartItems)) {
            Yii::$app->session->setFlash('error', 'Корзина пуста');
            return $this->redirect(['/cart/index']);
        }
        
        $model = new OrderForm();
        $model->load(Yii::$app->request->post());
        
        // Дополнительная проверка наличия товаров перед сохранением
        $errors = [];
        foreach ($cart->cartItems as $item) {
            $product = $item->product;
            if (!$product->isAvailable($item->quantity)) {
                $errors[] = "Товар '{$product->name}' доступен в количестве {$product->getAvailableQuantity()} шт. Вы запросили {$item->quantity} шт.";
            }
        }
        
        if (!empty($errors)) {
            Yii::$app->session->setFlash('error', implode('<br>', $errors));
            return $this->redirect(['/cart/index']);
        }
        
        $transaction = Yii::$app->db->beginTransaction();
        
        try {
            // Создаем заказ
            $order = new Order();
            $order->user_id = $model->user_id;
            $order->order_number = $model->order_number;
            $order->status_id = $model->status_id;
            $order->total_amount = $model->total_amount;
            $order->comment = $model->comment;
            $order->created_at = gmdate('Y-m-d H:i:s');
            $order->setExpiration(); // Устанавливаем дату истечения
            
            if (!$order->save()) {
                throw new \Exception('Не удалось создать заказ');
            }
            
            // Создаем позиции заказа и списываем товары со склада
            $orderItemsList = [];
            foreach ($cart->cartItems as $cartItem) {
                $orderItem = new OrderItem();
                $orderItem->order_id = $order->id;
                $orderItem->product_id = $cartItem->product_id;
                $orderItem->price = $cartItem->price;
                $orderItem->quantity = $cartItem->quantity;
                
                if (!$orderItem->save()) {
                    throw new \Exception('Не удалось создать позицию заказа');
                }
                
                $orderItemsList[] = [
                    'name' => $cartItem->product->name,
                    'quantity' => $cartItem->quantity,
                    'price' => $cartItem->price
                ];
                
                // Списываем товар со склада
                $product = $cartItem->product;
                if (!$product->decreaseStock($cartItem->quantity)) {
                    throw new \Exception("Не удалось списать товар '{$product->name}' со склада");
                }
            }
            
            // Очищаем корзину
            CartItem::deleteAll(['cart_id' => $cart->id]);
            
            $transaction->commit();
            
            // === СОЗДАЕМ УВЕДОМЛЕНИЕ ОБ УСПЕШНОМ СОЗДАНИИ ЗАКАЗА ДЛЯ ПОЛЬЗОВАТЕЛЯ ===
            
            $expiresTime = $order->getRemainingTimeFormatted();
            
            // Формируем сообщение с товарами
            $itemsText = '';
            $itemCount = count($orderItemsList);
            for ($i = 0; $i < min(5, $itemCount); $i++) {
                $item = $orderItemsList[$i];
                $itemsText .= "• {$item['name']} - {$item['quantity']} шт. x " . number_format($item['price'], 0, '.', ' ') . " ₽\n";
            }
            if ($itemCount > 5) {
                $itemsText .= "• и еще " . ($itemCount - 5) . " товаров\n";
            }
            
            $title = "Заказ №{$order->order_number} успешно оформлен";
            $message = "Ваш заказ на сумму " . number_format($order->total_amount, 0, '.', ' ') . " ₽ принят.\n\n";
            $message .= "Состав заказа:\n{$itemsText}\n";
            $message .= "⏰ Заказ будет автоматически отменен через {$expiresTime}, если не будет подтвержден менеджером.\n\n";
            $message .= "В ближайшее время с вами свяжется менеджер для подтверждения.";
            
            Notification::create(
                $order->user_id,
                $order->id,
                $title,
                $message,
                'success'
            );
            
            // === ПОЛУЧАЕМ ИМЯ И ФАМИЛИЮ ПОЛЬЗОВАТЕЛЯ ===
            $user = Users::findOne($order->user_id);
            $userName = 'Пользователь #' . $order->user_id;
            
            if ($user) {
                // Пытаемся получить имя и фамилию
                $firstName = $user->first_name ?? '';
                $lastName = $user->last_name ?? '';
                $username = $user->username ?? '';
                
                if (!empty($firstName) && !empty($lastName)) {
                    $userName = $firstName . ' ' . $lastName;
                } elseif (!empty($firstName)) {
                    $userName = $firstName;
                } elseif (!empty($lastName)) {
                    $userName = $lastName;
                } elseif (!empty($username)) {
                    $userName = $username;
                }
            }
            
            // === СОЗДАЕМ УВЕДОМЛЕНИЕ ДЛЯ ВСЕХ АДМИНОВ ===
            $admins = Users::find()->where(['role' => 'admin'])->all();
            foreach ($admins as $admin) {
                $adminTitle = "Новый заказ №{$order->order_number}";
                $adminMessage = "{$userName} оформил(а) заказ на сумму " . number_format($order->total_amount, 0, '.', ' ') . " ₽\n\n";
                $adminMessage .= "Номер заказа: {$order->order_number}\n";
                $adminMessage .= "Дата оформления: " . date('d.m.Y H:i:s') . "\n";
                $adminMessage .= "⏰ Срок действия заказа: до " . date('d.m.Y H:i:s', strtotime($order->expires_at)) . "\n\n";
                $adminMessage .= "Для просмотра заказа перейдите по ссылке.";
                
                Notification::create(
                    $admin->id,
                    $order->id,
                    $adminTitle,
                    $adminMessage,
                    'info'
                );
            }
            
            Yii::$app->session->setFlash('success', 'Заказ успешно оформлен! Номер заказа: ' . $order->order_number);
            return $this->redirect(['/order/success']);
            
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::$app->session->setFlash('error', 'Ошибка при оформлении заказа: ' . $e->getMessage());
            return $this->redirect(['/cart/index']);
        }
    }
    
    /**
 * Страница успешного оформления заказа
 */
public function actionSuccess()
{
    // Получаем последний заказ пользователя
    $order = Order::find()
        ->where(['user_id' => Yii::$app->user->id])
        ->orderBy(['id' => SORT_DESC])
        ->one();
    
    return $this->render('success', [
        'order' => $order,
    ]);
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
        
        // Проверяем, не истек ли срок заказа
        if ($order->isExpired()) {
            Yii::$app->session->setFlash('error', 'Невозможно отменить просроченный заказ, он будет автоматически отменен системой');
            return $this->redirect(['/admin/order/view', 'id' => $order->id]);
        }
        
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
            
            // Получаем имя пользователя для уведомления
            $user = Users::findOne($order->user_id);
            $userName = 'Пользователь #' . $order->user_id;
            
            if ($user) {
                $firstName = $user->first_name ?? '';
                $lastName = $user->last_name ?? '';
                $username = $user->username ?? '';
                
                if (!empty($firstName) && !empty($lastName)) {
                    $userName = $firstName . ' ' . $lastName;
                } elseif (!empty($firstName)) {
                    $userName = $firstName;
                } elseif (!empty($lastName)) {
                    $userName = $lastName;
                } elseif (!empty($username)) {
                    $userName = $username;
                }
            }
            
            // Уведомление пользователю об отмене заказа
            Notification::create(
                $order->user_id,
                $order->id,
                "Заказ №{$order->order_number} отменен",
                "Ваш заказ был отменен администратором {$userName}. Товары возвращены на склад.",
                'danger'
            );
            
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
    // Перед показом истории проверяем просроченные заказы пользователя
    Order::cancelExpiredForUser(Yii::$app->user->id);
    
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
 * AJAX проверка статуса заказа (для автоматического обновления)
 * @param int $id
 * @return \yii\web\Response
 */
public function actionCheckStatus($id)
{
    Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    
    $order = $this->findOrder($id);
    
    // Проверяем права доступа
    if ($order->user_id !== Yii::$app->user->id && !Yii::$app->user->can('admin')) {
        return ['error' => 'Доступ запрещен'];
    }
    
    $oldStatusId = $order->status_id;
    
    // Если заказ новый и истек - отменяем его
    if ($order->status_id == OrderStatus::STATUS_NEW && $order->isExpired()) {
        $order->autoCancel();
        
        // Перезагружаем модель
        $order->refresh();
        
        return [
            'status_changed' => true,
            'old_status_id' => $oldStatusId,
            'new_status_id' => $order->status_id,
            'new_status_name' => $order->getStatusName(),
            'is_expired' => true
        ];
    }
    
    return [
        'status_changed' => false,
        'status_id' => $order->status_id,
        'status_name' => $order->getStatusName(),
        'is_expired' => $order->isExpired()
    ];
}
/**
 * Фоновая проверка всех заказов пользователя
 */
public function actionCheckAllStatus()
{
    Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    
    $userId = Yii::$app->user->id;
    
    // Ищем просроченные заказы пользователя
    $expiredOrders = Order::find()
        ->where(['user_id' => $userId, 'status_id' => OrderStatus::STATUS_NEW])
        ->andWhere(['<=', 'expires_at', date('Y-m-d H:i:s')])
        ->all();
    
    $cancelledOrders = [];
    
    foreach ($expiredOrders as $order) {
        if ($order->autoCancel()) {
            $order->refresh();
            $cancelledOrders[] = [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'new_status_name' => $order->getStatusName()
            ];
        }
    }
    
    return [
        'checked' => true,
        'cancelled_count' => count($cancelledOrders),
        'cancelled_orders' => $cancelledOrders
    ];
}
public function beforeAction($action)
{
    // Автоматически отменяем просроченные заказы текущего пользователя
    if (!Yii::$app->user->isGuest) {
        Order::cancelExpiredForUser(Yii::$app->user->id);
    }
    
    return parent::beforeAction($action);
}
}