<?php
// controllers/SearchController.php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;
use app\models\Product;
use app\models\Category;

class SearchController extends Controller
{
    /**
     * Отключаем CSRF для AJAX запросов
     */
    public function beforeAction($action)
    {
        if ($action->id === 'autocomplete') {
            $this->enableCsrfValidation = false;
        }
        return parent::beforeAction($action);
    }

   /**
 * Автоподсказки для поиска
 */
public function actionAutocomplete()
{
    Yii::$app->response->format = Response::FORMAT_JSON;
    
    $query = Yii::$app->request->get('q', '');
    
    // Меняем с 2 на 1 символ для мгновенных подсказок
    if (strlen($query) < 1) {
        return ['results' => []];
    }
    
    $searchTerm = '%' . $query . '%';
    
    // Поиск товаров
    $products = Product::find()
        ->select(['id', 'name', 'image_url', 'price'])
        ->where(['like', 'name', $searchTerm, false])
        ->limit(5)
        ->asArray()
        ->all();
    
    // Поиск категорий
    $categories = Category::find()
        ->select(['id', 'name'])
        ->where(['like', 'name', $searchTerm, false])
        ->limit(3)
        ->asArray()
        ->all();
    
    $results = [];
    
    // Добавляем категории
    foreach ($categories as $category) {
        $results[] = [
            'type' => 'category',
            'id' => $category['id'],
            'title' => $category['name'],
            'url' => Yii::$app->urlManager->createUrl(['site/catalog', 'category_id' => $category['id']]),
            'icon' => 'fa-folder',
            'text' => 'Категория: ' . $category['name']
        ];
    }
    
    // Добавляем товары
    foreach ($products as $product) {
        $results[] = [
            'type' => 'product',
            'id' => $product['id'],
            'title' => $product['name'],
            'price' => $product['price'],
            'image' => $product['image_url'],
            'url' => Yii::$app->urlManager->createUrl(['site/product', 'id' => $product['id']]),
            'icon' => 'fa-box',
            'text' => $product['name']
        ];
    }
    
    return ['results' => $results];
}
    
    /**
     * Страница результатов поиска
     */
    public function actionIndex()
    {
        $query = Yii::$app->request->get('q', '');
        $query = trim($query);
        
        // Проверяем длину запроса
        if (strlen($query) < 2) {
            Yii::$app->session->setFlash('error', 'Для поиска введите минимум 2 символа');
            return $this->redirect(['site/index']);
        }
        
        $searchTerm = '%' . $query . '%';
        
        // Поиск товаров - используем правильный синтаксис с escape=false
        $products = Product::find()
            ->where(['like', 'name', $searchTerm, false])
            ->orWhere(['like', 'description', $searchTerm, false])
            ->orderBy(['status_id' => SORT_ASC])
            ->all();
        
        // Поиск категорий
        $categories = Category::find()
            ->where(['like', 'name', $searchTerm, false])
            ->all();
        
        return $this->render('index', [
            'query' => $query,
            'products' => $products,
            'categories' => $categories,
        ]);
    }
}