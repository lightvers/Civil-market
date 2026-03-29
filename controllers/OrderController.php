<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use app\models\Cart;
use app\models\Order;
use app\models\OrderForm;
use app\models\OrderStatus;
use app\models\OrderItem;
use app\models\CartItem;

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
        'verbs' => [
            'class' => VerbFilter::class,
            'actions' => [
                'confirm' => ['post'], // Только confirm через POST
                // 'create' удаляем из verbs
            ],
        ],
    ];
}

    /**
     * Создание заказа из корзины
     */
    public function actionCreate()
    {
        // Получаем корзину пользователя
        $cart = Cart::find()->where(['user_id' => Yii::$app->user->id])->one();
        
        if (!$cart || empty($cart->cartItems)) {
            Yii::$app->session->setFlash('error', 'Корзина пуста');
            return $this->redirect(['/cart/index']);
        }

        $model = new OrderForm();
        
        // Генерируем номер заказа
        $model->order_number = $this->generateOrderNumber();
        $model->user_id = Yii::$app->user->id;
        $model->status_id = 1; // Новый заказ
        $model->total_amount = $cart->getTotalPrice();
        
        // Заполняем товары из корзины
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
        $model = new OrderForm();
        
        if ($model->load(Yii::$app->request->post())) {
            // Получаем корзину для проверки
            $cart = Cart::find()->where(['user_id' => Yii::$app->user->id])->one();
            
            if (!$cart || empty($cart->cartItems)) {
                Yii::$app->session->setFlash('error', 'Корзина пуста');
                return $this->redirect(['/cart/index']);
            }

            // Проверяем, что сумма совпадает
            $cartTotal = $cart->getTotalPrice();
            if ($model->total_amount != $cartTotal) {
                Yii::$app->session->setFlash('error', 'Сумма заказа изменилась');
                return $this->redirect(['create']);
            }

            if ($model->save()) {
                // Очищаем корзину после успешного заказа
                CartItem::deleteAll(['cart_id' => $cart->id]);
                $cart->delete();
                
                Yii::$app->session->setFlash('success', 'Заказ успешно оформлен');
                return $this->redirect(['success']);
            } else {
                Yii::$app->session->setFlash('error', 'Ошибка при оформлении заказа');
            }
        }
        
        return $this->redirect(['create']);
    }

    /**
     * Страница успешного оформления
     */
    public function actionSuccess()
    {
        return $this->render('success');
    }

    /**
     * Просмотр истории заказов
     */
    public function actionIndex()
    {
        $orders = Order::find()
            ->where(['user_id' => Yii::$app->user->id])
            ->orderBy(['created_at' => SORT_DESC])
            ->all();

        return $this->render('index', [
            'orders' => $orders,
        ]);
    }

    /**
     * Просмотр деталей заказа
     */
    public function actionView($id)
    {
        $order = Order::findOne($id);
        
        if (!$order || $order->user_id != Yii::$app->user->id) {
            throw new \yii\web\NotFoundHttpException('Заказ не найден');
        }

        // Получаем товары заказа
        $items = OrderItem::find()
            ->where(['order_id' => $order->id])
            ->all();

        return $this->render('view', [
            'order' => $order,
            'items' => $items,
        ]);
    }

    /**
     * Генерация уникального номера заказа
     */
    private function generateOrderNumber()
    {
        $prefix = 'ORD';
        $date = date('Ymd');
        $random = rand(1000, 9999);
        
        $number = $prefix . '-' . $date . '-' . $random;
        
        // Проверяем уникальность
        while (Order::find()->where(['order_number' => $number])->exists()) {
            $random = rand(1000, 9999);
            $number = $prefix . '-' . $date . '-' . $random;
        }
        
        return $number;
    }
}