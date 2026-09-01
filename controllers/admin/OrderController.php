<?php

namespace app\controllers\admin;

use Yii;
use app\models\Order;
use app\models\OrderItem;
use app\models\Product;
use app\models\OrderStatus;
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
                        'cancel' => ['POST'],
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
        
        $items = Yii::$app->db->createCommand('
            SELECT oi.*, p.name as product_name, p.stock_quantity
            FROM order_item oi
            LEFT JOIN product p ON p.id = oi.product_id
            WHERE oi.order_id = :order_id
        ', [':order_id' => $id])->queryAll();

        return $this->render('view', [
            'model' => $model,
            'items' => $items,
        ]);
    }

    /**
     * В обработку
     */
    public function actionProcess($id)
    {
        $model = $this->findModel($id);
        
        // Проверяем, не истек ли срок заказа
        if ($model->isExpired()) {
            Yii::$app->session->setFlash('error', 'Нельзя перевести в обработку просроченный заказ. Заказ будет автоматически отменен.');
            return $this->redirect(['view', 'id' => $model->id]);
        }
        
        if ($model->changeStatus(OrderStatus::STATUS_PROCESSING)) {
            Yii::$app->session->setFlash('success', 'Заказ в обработке. Уведомление отправлено пользователю.');
        } else {
            Yii::$app->session->setFlash('error', 'Ошибка при изменении статуса заказа');
        }
        
        return $this->redirect(['view', 'id' => $model->id]);
    }

    /**
     * Завершить
     */
    public function actionComplete($id)
    {
        $model = $this->findModel($id);
        
        // Проверяем, не истек ли срок заказа
        if ($model->isExpired()) {
            Yii::$app->session->setFlash('error', 'Нельзя завершить просроченный заказ. Заказ будет автоматически отменен.');
            return $this->redirect(['view', 'id' => $model->id]);
        }
        
        if ($model->changeStatus(OrderStatus::STATUS_COMPLETED)) {
            Yii::$app->session->setFlash('success', 'Заказ завершен. Уведомление отправлено пользователю.');
        } else {
            Yii::$app->session->setFlash('error', 'Ошибка при изменении статуса заказа');
        }
        
        return $this->redirect(['view', 'id' => $model->id]);
    }

    /**
     * Изменение статуса заказа
     */
    public function actionChangeStatus($id, $status_id)
    {
        $model = $this->findModel($id);
        $oldStatusId = $model->status_id;
        
        // Если новый статус - "Отменен" и старый статус не был отменен
        if ($status_id == OrderStatus::STATUS_CANCELLED && $oldStatusId != OrderStatus::STATUS_CANCELLED) {
            $transaction = Yii::$app->db->beginTransaction();
            
            try {
                // Возвращаем товары на склад
                $sql = "UPDATE product p 
                        JOIN order_item oi ON oi.product_id = p.id 
                        SET p.stock_quantity = p.stock_quantity + oi.quantity 
                        WHERE oi.order_id = :order_id";
                
                Yii::$app->db->createCommand($sql, [':order_id' => $id])->execute();
                
                if ($model->changeStatus($status_id)) {
                    $transaction->commit();
                    Yii::$app->session->setFlash('success', 'Заказ отменен, товары возвращены на склад. Уведомление отправлено пользователю.');
                } else {
                    throw new \Exception('Не удалось изменить статус');
                }
                
            } catch (\Exception $e) {
                $transaction->rollBack();
                Yii::$app->session->setFlash('error', 'Ошибка: ' . $e->getMessage());
            }
        } else {
            if ($model->changeStatus($status_id)) {
                Yii::$app->session->setFlash('success', 'Статус заказа изменен. Уведомление отправлено пользователю.');
            } else {
                Yii::$app->session->setFlash('error', 'Ошибка при изменении статуса');
            }
        }
        
        return $this->redirect(['view', 'id' => $model->id]);
    }

    /**
     * Отмена заказа - возврат товаров на склад
     */
    public function actionCancel($id)
    {
        $model = $this->findModel($id);
        
        if ($model->status_id == OrderStatus::STATUS_COMPLETED) {
            Yii::$app->session->setFlash('error', 'Нельзя отменить завершенный заказ');
            return $this->redirect(['view', 'id' => $model->id]);
        }
        
        if ($model->status_id == OrderStatus::STATUS_CANCELLED) {
            Yii::$app->session->setFlash('error', 'Заказ уже отменен');
            return $this->redirect(['view', 'id' => $model->id]);
        }
        
        // Проверяем, не истек ли срок заказа
        if ($model->isExpired() && $model->status_id != OrderStatus::STATUS_CANCELLED) {
            Yii::$app->session->setFlash('error', 'Просроченный заказ будет автоматически отменен системой');
            return $this->redirect(['view', 'id' => $model->id]);
        }
        
        $transaction = Yii::$app->db->beginTransaction();
        
        try {
            // Возвращаем товары на склад
            $sql = "UPDATE product p 
                    JOIN order_item oi ON oi.product_id = p.id 
                    SET p.stock_quantity = p.stock_quantity + oi.quantity 
                    WHERE oi.order_id = :order_id";
            
            Yii::$app->db->createCommand($sql, [':order_id' => $id])->execute();
            
            if ($model->changeStatus(OrderStatus::STATUS_CANCELLED)) {
                $transaction->commit();
                Yii::$app->session->setFlash('success', 'Заказ №' . $model->order_number . ' отменен. Товары возвращены на склад. Уведомление отправлено пользователю.');
            } else {
                throw new \Exception('Не удалось изменить статус');
            }
            
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::$app->session->setFlash('error', 'Ошибка: ' . $e->getMessage());
        }
        
        return $this->redirect(['view', 'id' => $model->id]);
    }

    public function actionCreate()
    {
        $model = new Order();

        if ($this->request->isPost) {
            $transaction = Yii::$app->db->beginTransaction();
            try {
                if ($model->load($this->request->post()) && $model->save()) {
                    $items = Yii::$app->request->post('items', []);
                    foreach ($items as $item) {
                        if (!empty($item['product_id'])) {
                            Yii::$app->db->createCommand()->insert('order_item', [
                                'order_id' => $model->id,
                                'product_id' => $item['product_id'],
                                'price' => $item['price'],
                                'quantity' => $item['quantity'],
                            ])->execute();
                            
                            Yii::$app->db->createCommand("
                                UPDATE product SET stock_quantity = stock_quantity - :quantity WHERE id = :product_id
                            ", [
                                ':quantity' => $item['quantity'],
                                ':product_id' => $item['product_id']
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
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            $transaction = Yii::$app->db->beginTransaction();
            try {
                // Возвращаем старые товары
                $oldItems = Yii::$app->db->createCommand('
                    SELECT * FROM order_item WHERE order_id = :order_id
                ', [':order_id' => $model->id])->queryAll();
                
                foreach ($oldItems as $item) {
                    Yii::$app->db->createCommand("
                        UPDATE product SET stock_quantity = stock_quantity + :quantity WHERE id = :product_id
                    ", [
                        ':quantity' => $item['quantity'],
                        ':product_id' => $item['product_id']
                    ])->execute();
                }
                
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
                        
                        Yii::$app->db->createCommand("
                            UPDATE product SET stock_quantity = stock_quantity - :quantity WHERE id = :product_id
                        ", [
                            ':quantity' => $item['quantity'],
                            ':product_id' => $item['product_id']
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
            $items = Yii::$app->db->createCommand('
                SELECT * FROM order_item WHERE order_id = :order_id
            ', [':order_id' => $id])->queryAll();
            
            foreach ($items as $item) {
                Yii::$app->db->createCommand("
                    UPDATE product SET stock_quantity = stock_quantity + :quantity WHERE id = :product_id
                ", [
                    ':quantity' => $item['quantity'],
                    ':product_id' => $item['product_id']
                ])->execute();
            }
            
            Yii::$app->db->createCommand('DELETE FROM order_item WHERE order_id = :order_id', [
                ':order_id' => $id
            ])->execute();
            
            $this->findModel($id)->delete();
            
            $transaction->commit();
            
            Yii::$app->session->setFlash('success', 'Заказ удален, товары возвращены на склад');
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

    /**
     * Тестовое уведомление (только для отладки)
     */
    public function actionTestNotif($id)
    {
        $order = $this->findModel($id);
        
        // Создаем уведомление напрямую
        $result = \app\models\Notification::create(
            $order->user_id,
            $order->id,
            'Тест уведомления',
            'Это тестовое уведомление для заказа №' . $order->order_number,
            'info'
        );
        
        if ($result) {
            echo "✅ Уведомление создано! ID: " . $result->id;
            echo "<br>User ID: " . $result->user_id;
            echo "<br>Order ID: " . $result->order_id;
            echo "<br>Title: " . $result->title;
        } else {
            echo "❌ Ошибка создания уведомления";
        }
        
        // Проверяем сколько всего уведомлений
        $count = \app\models\Notification::find()->count();
        echo "<br><br>Всего уведомлений в базе: " . $count;
    }

    /**
     * Ручной запуск отмены просроченных заказов (только для админов)
     */
   /**
 * Ручной запуск отмены просроченных заказов
 */
public function actionCancelExpired()
{
    $expiredOrders = Order::find()
        ->where(['status_id' => OrderStatus::STATUS_NEW])
        ->andWhere(['<=', 'expires_at', date('Y-m-d H:i:s')])
        ->all();
    
    $cancelledCount = 0;
    $errors = [];
    
    foreach ($expiredOrders as $order) {
        if ($order->autoCancel()) {
            $cancelledCount++;
        } else {
            $errors[] = $order->order_number;
        }
    }
    
    if ($cancelledCount > 0) {
        Yii::$app->session->setFlash('success', "Автоматически отменено {$cancelledCount} просроченных заказов.");
    } else {
        Yii::$app->session->setFlash('info', "Просроченных заказов не найдено.");
    }
    
    if (!empty($errors)) {
        Yii::$app->session->setFlash('warning', "Не удалось отменить заказы: " . implode(', ', $errors));
    }
    
    return $this->redirect(['index']);
}
}