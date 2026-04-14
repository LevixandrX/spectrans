<?php

namespace app\models;

use Yii;
use yii\web\IdentityInterface;

/**
 * This is the model class for table "user".
 *
 * @property int $id
 * @property string $username
 * @property string $password
 * @property string $full_name
 * @property string $phone
 * @property string $email
 * @property int $consent
 * @property int $admin
 *
 * @property Application[] $applications
 */
class User extends \yii\db\ActiveRecord implements IdentityInterface
{
    public $password_repeat;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'user';
    }

    public function formName()
    {
        return '';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['full_name'], 'match', 'pattern' => '/^[а-яё\s]+$/iu', 'message' => 'Только кириллица и пробелы'],
            [['username'], 'match', 'pattern' => '/^[a-z0-9]+$/i', 'message' => 'Только латиница и цифры'],
            [['username'], 'string', 'min' => 6],
            [['email'], 'email'],
            [['password'], 'string', 'min' => 8],
            [['password_repeat'], 'compare', 'compareAttribute' => 'password', 'message' => 'Пароли должны совпадать'],
            [['consent'], 'compare', 'compareValue' => true, 'message' => 'Согласие обязательно'],
            [['admin'], 'default', 'value' => 0],
            [['username', 'full_name', 'phone', 'email', 'password', 'password_repeat', 'consent'], 'required'],
            [['consent', 'admin'], 'integer'],
            [['username', 'full_name', 'email', 'password', 'password_repeat'], 'string', 'max' => 255],
            [['phone'], 'string', 'max' => 50],
            [['username'], 'unique'],
            [['email'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'username' => 'Логин',
            'full_name' => 'ФИО',
            'phone' => 'Телефон',
            'email' => 'Емейл',
            'password' => 'Пароль',
            'password_repeat' => 'Повтор пароля',
            'consent' => 'Согласие на обработку данных',
            'admin' => 'Admin',
        ];
    }

    /**
     * Gets query for [[Applications]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getApplications()
    {
        return $this->hasMany(Application::class, ['user_id' => 'id']);
    }

    // PKGH IdentityInterface {
    public static function findIdentity($id)
    {
        return static::findOne($id);
    }

    public static function findIdentityByAccessToken($token, $type = null) {}

    public function getId()
    {
        return $this->id;
    }

    public function getAuthKey() {}

    public function validateAuthKey($authKey) {}
    // } PKGH IdentityInterface

    public function beforeSave($insert)
    {
        if (!parent::beforeSave($insert)) {
            return false;
        }

        if ($this->isAttributeChanged('password') && !empty($this->password)) {
            $this->password = Yii::$app->security->generatePasswordHash($this->password);
        }

        return true;
    }

    /**
     * Validates password
     */
    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword($password, $this->password);
    }

    /**
     * Finds user by username
     *
     * @param string $username
     * @return static|null
     */
    public static function findByUsername($username)
    {
        return User::findOne(['username' => $username]);
    }

    public function isAdmin()
    {
        return boolval($this->admin);
    }


}
