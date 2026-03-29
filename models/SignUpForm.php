<?php

namespace app\models;

use Yii;
use yii\base\Model;

class SignupForm extends Model
{
    public $phone;
    public $email;
    public $first_name;
    public $last_name;
    public $password;
    public $password_repeat;

    public function rules()
    {
        return [
            [['phone', 'first_name', 'last_name', 'password', 'password_repeat'], 'required'],
            ['phone', 'string', 'max' => 20],
            ['phone', 'unique', 'targetClass' => '\app\models\Users', 'message' => 'Этот телефон уже зарегистрирован.'],
            
            ['email', 'email'],
            ['email', 'unique', 'targetClass' => '\app\models\Users', 'message' => 'Этот email уже занят.'],
            
            [['first_name', 'last_name'], 'string', 'max' => 100],
            
            ['password', 'string', 'min' => 6],
            ['password_repeat', 'compare', 'compareAttribute' => 'password', 'message' => 'Пароли не совпадают'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'phone' => 'Телефон',
            'email' => 'Email (необязательно)',
            'first_name' => 'Имя',
            'last_name' => 'Фамилия',
            'password' => 'Пароль',
            'password_repeat' => 'Повторите пароль',
        ];
    }

    public function signup()
    {
        if (!$this->validate()) {
            return null;
        }
        
        $user = new Users();
        $user->scenario = 'signup';
        $user->phone = $this->phone;
        $user->email = $this->email ?: null;
        $user->first_name = $this->first_name;
        $user->last_name = $this->last_name;
        $user->password = $this->password;
        $user->role = 'user';
        
        if ($user->save()) {
            return $user;
        }
        
        Yii::error('Ошибка при сохранении пользователя: ' . print_r($user->errors, true));
        return null;
    }
}