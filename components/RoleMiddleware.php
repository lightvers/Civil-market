<?php

namespace app\components;

use Yii;
use yii\base\ActionFilter;
use yii\web\ForbiddenHttpException;

class RoleMiddleware extends ActionFilter
{
    public $allowedRoles = ['user', 'admin'];
    
    public function beforeAction($action)
    {
        $user = Yii::$app->user;
        
        if ($user->isGuest) {
            Yii::$app->response->redirect(['/site/login'])->send();
            return false;
        }
        
        if (!in_array($user->identity->role, $this->allowedRoles)) {
            throw new ForbiddenHttpException('У вас нет прав для этого действия');
        }
        
        return parent::beforeAction($action);
    }
}