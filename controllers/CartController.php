<?php

namespace app\controllers;

use Yii;
use app\models\Cart;
use app\models\CartItem;
use app\models\Product;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class CartController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function beforeAction($action)
    {
        // Устанавливаем JSON формат для AJAX-экшенов
        if (in_array($action->id, ['ajax-add', 'ajax-update', 'ajax-remove', 'ajax-index'])) {
            Yii::$app->response->format = Response::FORMAT_JSON;
        }
        return parent::beforeAction($action);
    }

    /**
     * Получение или создание корзины для текущего пользователя
     * @return Cart|null
     */
    private function getCart()
    {
        if (Yii::$app->user->isGuest) {
            return null;
        }
        
        $userId = Yii::$app->user->id;
        $cart = Cart::find()->where(['user_id' => $userId])->one();
        
        if (!$cart) {
            $cart = new Cart();
            $cart->user_id = $userId;
            $cart->save();
        }
        
        return $cart;
    }

    /**
     * Отображение корзины
     * @return string
     */
    public function actionIndex()
    {
        if (Yii::$app->user->isGuest) {
            return $this->render('index', ['items' => [], 'cart' => null]);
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
            return ['success' => false, 'items' => [], 'count' => 0, 'total' => 0];
        }
        
        $cart = $this->getCart();
        if (!$cart) {
            return ['success' => true, 'items' => [], 'count' => 0, 'total' => 0];
        }
        
        $items = [];
        $total = 0;
        foreach ($cart->cartItems as $item) {
            $product = $item->product;
            $itemTotal = $item->price * $item->quantity;
            $total += $itemTotal;
            
            $items[] = [
                'id' => $item->id,
                'product_id' => $item->product_id,
                'name' => $product ? $product->name : 'Товар удален',
                'price' => $item->price,
                'quantity' => $item->quantity,
                'total' => $itemTotal,
                'image_url' => $product ? ($product->image_url ?: '/img/item.png') : '/img/item.png',
                'available_stock' => $product ? $product->getAvailableQuantity() : 0,
            ];
        }
        
        return [
            'success' => true,
            'items' => $items,
            'count' => $cart->getItemsCount(),
            'total' => $total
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
                'redirect' => Yii::$app->urlManager->createUrl(['/site/login']),
                'error' => 'Необходимо авторизоваться'
            ];
        }
        
        $productId = Yii::$app->request->post('product_id');
        $quantity = (int)Yii::$app->request->post('quantity', 1);
        
        if (!$productId) {
            return ['success' => false, 'error' => 'Не указан товар'];
        }
        
        $product = Product::findOne($productId);
        if (!$product) {
            return ['success' => false, 'error' => 'Товар не найден'];
        }
        
        // Проверяем наличие на складе
        if (!$product->isAvailable($quantity)) {
            return [
                'success' => false, 
                'error' => 'Товара нет в наличии. Доступно: ' . $product->getAvailableQuantity() . ' шт.'
            ];
        }
        
        $cart = $this->getCart();
        if (!$cart) {
            return ['success' => false, 'error' => 'Не удалось создать корзину'];
        }
        
        // Ищем товар в корзине
        $cartItem = CartItem::find()
            ->where(['cart_id' => $cart->id, 'product_id' => $productId])
            ->one();
        
        if ($cartItem) {
            // Проверяем, не превышает ли новое количество остаток
            $newQuantity = $cartItem->quantity + $quantity;
            if (!$product->isAvailable($newQuantity)) {
                return [
                    'success' => false, 
                    'error' => 'Нельзя добавить больше, чем есть на складе. Доступно: ' . $product->getAvailableQuantity() . ' шт.'
                ];
            }
            $cartItem->quantity = $newQuantity;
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
                'count' => $cart->getItemsCount(),
                'itemId' => $cartItem->id,
                'availableStock' => $product->getAvailableQuantity(),
                'message' => 'Товар добавлен в корзину'
            ];
        }
        
        return ['success' => false, 'error' => 'Не удалось добавить товар'];
    }

    /**
     * AJAX обновление количества товара
     */
    public function actionAjaxUpdate()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        
        if (Yii::$app->user->isGuest) {
            return ['success' => false, 'redirect' => Yii::$app->urlManager->createUrl(['/site/login'])];
        }
        
        $itemId = Yii::$app->request->post('item_id');
        $quantity = (int)Yii::$app->request->post('quantity');
        
        if (!$itemId || $quantity < 1) {
            return ['success' => false, 'error' => 'Некорректные данные'];
        }
        
        $cartItem = CartItem::findOne($itemId);
        if (!$cartItem) {
            return ['success' => false, 'error' => 'Товар не найден в корзине'];
        }
        
        $product = $cartItem->product;
        if (!$product) {
            return ['success' => false, 'error' => 'Товар не найден'];
        }
        
        // Проверяем доступное количество на складе
        if ($quantity > $product->getAvailableQuantity()) {
            return [
                'success' => false, 
                'error' => 'Недостаточно товара на складе. Доступно: ' . $product->getAvailableQuantity() . ' шт.',
                'maxAvailable' => $product->getAvailableQuantity()
            ];
        }
        
        $cartItem->quantity = $quantity;
        
        if ($cartItem->save()) {
            $cart = $this->getCart();
            return [
                'success' => true,
                'count' => $cart ? $cart->getItemsCount() : 0,
                'itemTotal' => $cartItem->price * $cartItem->quantity,
                'availableStock' => $product->getAvailableQuantity()
            ];
        }
        
        return ['success' => false, 'error' => 'Не удалось обновить количество'];
    }

    /**
     * AJAX удаление товара из корзины
     */
    public function actionAjaxRemove()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        
        if (Yii::$app->user->isGuest) {
            return ['success' => false, 'redirect' => Yii::$app->urlManager->createUrl(['/site/login'])];
        }
        
        $itemId = Yii::$app->request->post('item_id');
        
        if (!$itemId) {
            return ['success' => false, 'error' => 'Не указан товар'];
        }
        
        $cartItem = CartItem::findOne($itemId);
        if ($cartItem && $cartItem->delete()) {
            $cart = $this->getCart();
            return [
                'success' => true,
                'count' => $cart ? $cart->getItemsCount() : 0
            ];
        }
        
        return ['success' => false, 'error' => 'Не удалось удалить товар'];
    }
}