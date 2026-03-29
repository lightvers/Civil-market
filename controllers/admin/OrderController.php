<?php

namespace app\controllers\admin;

use Yii;
use app\models\Order;
use app\models\search\OrderSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

class OrderController extends Controller
{
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }

    public function actionIndex()
    {
        $searchModel = new OrderSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id)
    {
        $model = $this->findModel($id);
        
        // Получаем товары заказа
        $items = Yii::$app->db->createCommand('
            SELECT oi.*, p.name as product_name 
            FROM order_item oi
            LEFT JOIN product p ON p.id = oi.product_id
            WHERE oi.order_id = :order_id
        ', [':order_id' => $id])->queryAll();

        return $this->render('view', [
            'model' => $model,
            'items' => $items,
        ]);
    }

    public function actionCreate()
    {
        $model = new Order();

        if ($this->request->isPost) {
            $transaction = Yii::$app->db->beginTransaction();
            try {
                if ($model->load($this->request->post()) && $model->save()) {
                    // Сохраняем товары
                    $items = Yii::$app->request->post('items', []);
                    foreach ($items as $item) {
                        if (!empty($item['product_id'])) {
                            Yii::$app->db->createCommand()->insert('order_item', [
                                'order_id' => $model->id,
                                'product_id' => $item['product_id'],
                                'price' => $item['price'],
                                'quantity' => $item['quantity'],
                            ])->execute();
                        }
                    }
                    $transaction->commit();
                    return $this->redirect(['view', 'id' => $model->id]);
                }
            } catch (\Exception $e) {
                $transaction->rollBack();
                throw $e;
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            // Обновляем товары
            $transaction = Yii::$app->db->beginTransaction();
            try {
                // Удаляем старые товары
                Yii::$app->db->createCommand('DELETE FROM order_item WHERE order_id = :order_id', [
                    ':order_id' => $model->id
                ])->execute();
                
                // Добавляем новые
                $items = Yii::$app->request->post('items', []);
                foreach ($items as $item) {
                    if (!empty($item['product_id'])) {
                        Yii::$app->db->createCommand()->insert('order_item', [
                            'order_id' => $model->id,
                            'product_id' => $item['product_id'],
                            'price' => $item['price'],
                            'quantity' => $item['quantity'],
                        ])->execute();
                    }
                }
                $transaction->commit();
            } catch (\Exception $e) {
                $transaction->rollBack();
                throw $e;
            }
            return $this->redirect(['view', 'id' => $model->id]);
        }

        // Получаем товары заказа для формы
        $items = Yii::$app->db->createCommand('
            SELECT product_id, price, quantity 
            FROM order_item 
            WHERE order_id = :order_id
        ', [':order_id' => $model->id])->queryAll();
        
        $model->items = $items;

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    public function actionDelete($id)
    {
        $transaction = Yii::$app->db->beginTransaction();
        try {
            // Удаляем товары
            Yii::$app->db->createCommand('DELETE FROM order_item WHERE order_id = :order_id', [
                ':order_id' => $id
            ])->execute();
            
            // Удаляем заказ
            $this->findModel($id)->delete();
            
            $transaction->commit();
        } catch (\Exception $e) {
            $transaction->rollBack();
            throw $e;
        }

        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        if (($model = Order::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Запрашиваемая страница не существует.');
    }
}