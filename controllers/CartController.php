<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;
use yii\helpers\Url;
use app\models\Cart;
use app\models\CartItem;
use app\models\Product;

class CartController extends Controller
{
    /**
     * Просмотр корзины
     */
    public function actionIndex()
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['/site/login']);
        }
        
        $cart = $this->getCart();
        $items = $cart ? $cart->cartItems : [];

        return $this->render('index', [
            'items' => $items,
            'cart' => $cart,
        ]);
    }

    /**
     * AJAX получение содержимого корзины
     */
    public function actionAjaxIndex()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        
        if (Yii::$app->user->isGuest) {
            return [
                'success' => false,
                'message' => 'Требуется авторизация',
                'redirect' => Url::to(['/site/login'])
            ];
        }
        
        $cart = $this->getCart();
        $items = [];
        $total = 0;
        
        if ($cart) {
            foreach ($cart->cartItems as $item) {
                $sum = $item->price * $item->quantity;
                $total += $sum;
                $items[] = [
                    'id' => $item->id,
                    'product_id' => $item->product_id,
                    'product_name' => $item->product->name,
                    'product_image' => $item->product->image_url ?: '/img/item.png',
                    'price' => $item->price,
                    'quantity' => $item->quantity,
                    'sum' => $sum,
                ];
            }
        }
        
        return [
            'success' => true,
            'items' => $items,
            'total' => $total,
            'count' => $cart ? $cart->getItemsCount() : 0,
        ];
    }

    /**
     * AJAX добавление товара в корзину
     */
    public function actionAjaxAdd()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        if (Yii::$app->user->isGuest) {
            return [
                'success' => false,
                'message' => 'Требуется авторизация',
                'redirect' => Url::to(['/site/login'])
            ];
        }
        $productId = Yii::$app->request->post('product_id');
        $quantity = Yii::$app->request->post('quantity', 1);
        $product = Product::findOne($productId);
        if (!$product) {
            return ['success' => false, 'message' => 'Товар не найден'];
        }
        $cart = $this->getOrCreateCart();
        if (!$cart) {
            return ['success' => false, 'message' => 'Ошибка создания корзины'];
        }
        $cartItem = CartItem::find()
            ->where(['cart_id' => $cart->id, 'product_id' => $productId])
            ->one();
        
        if ($cartItem) {
            $cartItem->quantity += $quantity;
        } else {
            $cartItem = new CartItem();
            $cartItem->cart_id = $cart->id;
            $cartItem->product_id = $productId;
            $cartItem->quantity = $quantity;
            $cartItem->price = $product->price;
        }
        if ($cartItem->save()) {
            return [
                'success' => true,
                'message' => 'Товар добавлен в корзину',
                'count' => $cart->getItemsCount(),
                'total' => $cart->getTotalPrice(),
                'itemId' => $cartItem->id,
                'item' => [
                    'id' => $cartItem->id,
                    'product_id' => $cartItem->product_id,
                    'product_name' => $cartItem->product->name,
                    'price' => $cartItem->price,
                    'quantity' => $cartItem->quantity,
                    'sum' => $cartItem->price * $cartItem->quantity,
                ]
            ];
        } else {
            return ['success' => false, 'message' => 'Ошибка при добавлении товара'];
        }
    }

    /**
     * AJAX обновление количества товара
     */
    public function actionAjaxUpdate()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        
        if (Yii::$app->user->isGuest) {
            return [
                'success' => false,
                'message' => 'Требуется авторизация',
                'redirect' => Url::to(['/site/login'])
            ];
        }
        
        $itemId = Yii::$app->request->post('item_id');
        $quantity = Yii::$app->request->post('quantity');
        
        $item = CartItem::findOne($itemId);
        if (!$item) {
            return ['success' => false, 'message' => 'Товар не найден'];
        }
        
        // Проверяем, что товар принадлежит текущему пользователю
        if ($item->cart->user_id != Yii::$app->user->id) {
            return ['success' => false, 'message' => 'Доступ запрещен'];
        }
        
        if ($quantity > 0) {
            $item->quantity = $quantity;
            $item->save();
        } else {
            $item->delete();
        }
        
        $cart = $item->cart;
        
        // Пересчитываем общую сумму
        $total = 0;
        foreach ($cart->cartItems as $cartItem) {
            $total += $cartItem->price * $cartItem->quantity;
        }
        
        return [
            'success' => true,
            'count' => $cart->getItemsCount(),
            'total' => $total,
            'itemTotal' => $item->price * $item->quantity,
            'quantity' => $item->quantity,
        ];
    }

    /**
     * AJAX удаление товара
     */
    public function actionAjaxRemove()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        
        if (Yii::$app->user->isGuest) {
            return [
                'success' => false,
                'message' => 'Требуется авторизация',
                'redirect' => Url::to(['/site/login'])
            ];
        }
        
        $itemId = Yii::$app->request->post('item_id');
        
        $item = CartItem::findOne($itemId);
        if (!$item) {
            return ['success' => false, 'message' => 'Товар не найден'];
        }
        
        // Проверяем, что товар принадлежит текущему пользователю
        if ($item->cart->user_id != Yii::$app->user->id) {
            return ['success' => false, 'message' => 'Доступ запрещен'];
        }
        
        $cart = $item->cart;
        $item->delete();
        
        // Пересчитываем общую сумму
        $total = 0;
        foreach ($cart->cartItems as $cartItem) {
            $total += $cartItem->price * $cartItem->quantity;
        }
        
        return [
            'success' => true,
            'count' => $cart->getItemsCount(),
            'total' => $total,
        ];
    }

    /**
     * Получение корзины текущего пользователя
     */
    private function getCart()
    {
        if (Yii::$app->user->isGuest) {
            return null;
        }
        
        return Cart::find()
            ->where(['user_id' => Yii::$app->user->id])
            ->orderBy(['created_at' => SORT_DESC])
            ->one();
    }

    /**
     * Получение или создание корзины
     */
    private function getOrCreateCart()
    {
        if (Yii::$app->user->isGuest) {
            return null;
        }
        
        $cart = $this->getCart();
        
        if (!$cart) {
            $cart = new Cart();
            $cart->user_id = Yii::$app->user->id;
            $cart->save();
        }
        
        return $cart;
    }
}