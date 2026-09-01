<?php

namespace app\controllers;

use Yii;
use app\models\Notification;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\AccessControl;
use yii\web\NotFoundHttpException;

class NotificationController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['index', 'mark-all-as-read', 'view', 'archive', 'restore', 'delete'],
                'rules' => [
                    [
                        'actions' => ['index', 'mark-all-as-read', 'view', 'archive', 'restore', 'delete'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }

    public function beforeAction($action)
    {
        // Устанавливаем JSON формат только для AJAX-запросов и для конкретных экшенов
        if (Yii::$app->request->isAjax && in_array($action->id, ['get-unread-count', 'mark-all-as-read'])) {
            Yii::$app->response->format = Response::FORMAT_JSON;
        }
        return parent::beforeAction($action);
    }

    /**
     * Список уведомлений с фильтром по вкладкам
     */
    public function actionIndex($tab = 'active')
    {
        $query = Notification::find()->where(['user_id' => Yii::$app->user->id]);
        
        if ($tab == 'active') {
            $query->andWhere(['is_archived' => 0]);
        } elseif ($tab == 'archived') {
            $query->andWhere(['is_archived' => 1]);
        }
        
        $notifications = $query->orderBy(['created_at' => SORT_DESC])->all();
        
        return $this->render('index', [
            'notifications' => $notifications,
            'tab' => $tab
        ]);
    }

    /**
     * Получение количества непрочитанных уведомлений (AJAX)
     */
    public function actionGetUnreadCount()
    {
        if (Yii::$app->user->isGuest) {
            return ['count' => 0];
        }
        
        return ['count' => Notification::getUnreadCount(Yii::$app->user->id)];
    }

    /**
     * Отметить все как прочитанные
     */
    public function actionMarkAllAsRead()
    {
        $userId = Yii::$app->user->id;
        
        // Обновляем все уведомления пользователя
        Notification::updateAll(['is_read' => 1], ['user_id' => $userId, 'is_archived' => 0]);
        
        // Если AJAX запрос - возвращаем JSON
        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => true];
        }
        
        // Если обычный GET запрос со страницы - редирект обратно
        $tab = Yii::$app->request->get('tab', 'active');
        return $this->redirect(['index', 'tab' => $tab]);
    }

    /**
     * Просмотр уведомления
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);
        $model->markAsRead();

        if ($model->order_id) {
            return $this->redirect(['/order/view', 'id' => $model->order_id]);
        }

        return $this->redirect(['index']);
    }

    /**
     * Отправить в архив
     */
    public function actionArchive($id)
    {
        $model = $this->findModel($id);
        $model->is_archived = 1;
        $model->save();
        return $this->redirect(['index', 'tab' => 'active']);
    }

    /**
     * Восстановить из архива
     */
    public function actionRestore($id)
    {
        $model = $this->findModel($id);
        $model->is_archived = 0;
        $model->save();
        return $this->redirect(['index', 'tab' => 'archived']);
    }

    /**
     * Удалить уведомление
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();
        return $this->redirect(['index']);
    }

    /**
     * Поиск модели
     */
    protected function findModel($id)
    {
        if (($model = Notification::findOne(['id' => $id, 'user_id' => Yii::$app->user->id])) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('Уведомление не найдено.');
    }
}