<?php

namespace app\controllers\admin;

use Yii;
use yii\web\Controller;
use app\models\Category;
use app\models\Product;
use app\models\Order;
use app\models\Users;

class DefaultController extends Controller
{
    public $layout = '@app/views/layouts/admin';

    public function actionIndex()
    {
        // Статистика
        $stats = [
            'categories' => Category::find()->count(),
            'products' => Product::find()->count(),
            'orders' => Order::find()->count(),
            'users' => Users::find()->count(),
            'new_orders' => Order::find()->where(['status_id' => 1])->count(),
        ];

        return $this->render('index', [
            'stats' => $stats,
        ]);
    }
}