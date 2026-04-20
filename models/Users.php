<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

/**
 * This is the model class for table "users".
 *
 * @property int $id
 * @property string $phone
 * @property string|null $email
 * @property string $password_hash
 * @property string|null $first_name
 * @property string|null $last_name
 * @property string $role
 * @property string|null $created_at
 */
class Users extends ActiveRecord implements IdentityInterface
{
    public $password;
    public $password_repeat;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'users';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['phone', 'first_name', 'last_name'], 'required', 'on' => 'signup'],
            [['phone', 'first_name', 'last_name'], 'required', 'on' => 'create'],
            [['phone', 'email', 'first_name', 'last_name'], 'required', 'on' => 'update'],
            
            [['phone'], 'required'],
            [['phone'], 'string', 'max' => 20],
            [['phone'], 'unique', 'message' => 'Этот телефон уже зарегистрирован'],
            
            [['email'], 'email'],
            [['email'], 'unique', 'required', 'skipOnEmpty' => true, 'message' => 'Этот email уже занят'],
            
            [['first_name', 'last_name', 'required'], 'string', 'max' => 100],
            [['role'], 'string', 'max' => 50],
            [['role'], 'default', 'value' => 'user'],
            
            [['password'], 'required', 'on' => ['signup', 'create']],
            [['password'], 'string', 'min' => 6],
            
            [['password_repeat'], 'compare', 'compareAttribute' => 'password', 'on' => ['signup', 'create', 'update']],
            
            [['created_at'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'phone' => 'Телефон',
            'email' => 'Email',
            'password' => 'Пароль',
            'password_repeat' => 'Повторите пароль',
            'password_hash' => 'Хэш пароля',
            'first_name' => 'Имя',
            'last_name' => 'Фамилия',
            'role' => 'Роль',
            'created_at' => 'Дата регистрации',
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($this->password) {
                $this->password_hash = Yii::$app->security->generatePasswordHash($this->password);
            }
            return true;
        }
        return false;
    }

    /**
     * {@inheritdoc}
     */
    public static function findIdentity($id)
    {
        return static::findOne($id);
    }

    /**
     * {@inheritdoc}
     */
    public static function findIdentityByAccessToken($token, $type = null)
    {
        return null;
    }

    /**
     * Finds user by phone
     *
     * @param string $phone
     * @return static|null
     */
    public static function findByPhone($phone)
    {
        return static::findOne(['phone' => $phone]);
    }

    /**
     * Finds user by email
     *
     * @param string $email
     * @return static|null
     */
    public static function findByEmail($email)
    {
        return static::findOne(['email' => $email]);
    }

    /**
     * {@inheritdoc}
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * {@inheritdoc}
     */
    public function getAuthKey()
    {
        return null;
    }

    /**
     * {@inheritdoc}
     */
    public function validateAuthKey($authKey)
    {
        return false;
    }

    /**
     * Validates password
     *
     * @param string $password password to validate
     * @return bool if password provided is valid for current user
     */
    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword($password, $this->password_hash);
    }

    /**
     * Gets user full name
     *
     * @return string
     */
    public function getFullName()
    {
        return trim($this->first_name . ' ' . $this->last_name);
    }
}