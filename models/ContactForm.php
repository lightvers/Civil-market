<?php

namespace app\models;

use Yii;
use yii\base\Model;

class ContactForm extends Model
{
    public $name;
    public $email;
    public $subject;
    public $body;
    public $honeypot; // скрытое поле для ботов

    public function rules()
    {
        return [
            [['name', 'email', 'subject', 'body'], 'required'],
            ['email', 'email'],
            ['honeypot', 'string', 'max' => 0, 'message' => 'Спам-защита'], // поле должно быть пустым
        ];
    }

    public function attributeLabels()
    {
        return [
            'name' => 'Ваше имя',
            'email' => 'Email',
            'subject' => 'Тема',
            'body' => 'Сообщение',
        ];
    }

    public function contact($email)
{
    if ($this->validate()) {
        $message = new ContactMessage();
        $message->user_id = Yii::$app->user->isGuest ? null : Yii::$app->user->id;
        $message->name = $this->name;
        $message->email = $this->email;
        $message->subject = $this->subject;
        
        // Удаляем эмодзи перед сохранением
        $message->body = preg_replace('/[\x{10000}-\x{10FFFF}]/u', '', $this->body);
        
        $message->status = ContactMessage::STATUS_NEW;
        
        if (!$message->save()) {
            Yii::error('Ошибка сохранения сообщения: ' . print_r($message->errors, true));
            return false;
        }
        
        Yii::$app->session->setFlash('contactFormSubmitted', true);
        
        try {
            Yii::$app->mailer->compose()
                ->setTo($email)
                ->setFrom([Yii::$app->params['senderEmail'] => Yii::$app->params['senderName']])
                ->setReplyTo([$this->email => $this->name])
                ->setSubject($this->subject)
                ->setTextBody($this->body)
                ->send();
        } catch (\Exception $e) {
            Yii::error('Ошибка отправки email: ' . $e->getMessage());
        }

        return true;
    }
    return false;
}
    
    public function fillUserData()
    {
        if (!Yii::$app->user->isGuest) {
            $user = Yii::$app->user->identity;
            $this->name = trim($user->first_name . ' ' . $user->last_name);
            if (empty($this->name)) {
                $this->name = $user->phone;
            }
            $this->email = $user->email;
        }
    }
}