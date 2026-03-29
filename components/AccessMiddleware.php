<?php

namespace app\components;

use Yii;
use yii\base\ActionFilter;
use yii\web\ForbiddenHttpException;

class AccessMiddleware extends ActionFilter
{
    public $roles = ['@']; // По умолчанию только авторизованные
    
    public function beforeAction($action)
    {
        $user = Yii::$app->user;
        
        // Проверка на авторизацию
        if (in_array('@', $this->roles) && $user->isGuest) {
            Yii::$app->session->setFlash('error', 'Для доступа необходимо авторизоваться');
            Yii::$app->response->redirect(['/site/login'])->send();
            return false;
        }
        
        // Проверка на роль admin
        if (in_array('admin', $this->roles) && $user->identity->role !== 'admin') {
            throw new ForbiddenHttpException('У вас нет прав для доступа к этой странице');
        }
        
        return parent::beforeAction($action);
    }
}