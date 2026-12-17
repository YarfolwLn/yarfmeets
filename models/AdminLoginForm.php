<?php

declare(strict_types=1);

namespace app\models;

use Yii;
use yii\base\Model;

/**
 * Форма входа в админ-панель (email + password, только role='admin')
 */
class AdminLoginForm extends Model
{
    public string $email = '';
    public string $password = '';

    /**
     * @return array правила валидации
     */
    public function rules(): array
    {
        return [
            [['email', 'password'], 'required'],
            ['email', 'email'],
            ['password', 'validateCredentials'],
        ];
    }

    /**
     * Проверяет email/пароль и роль администратора
     */
    public function validateCredentials(string $attribute, array|null $params): void
    {
        if ($this->hasErrors($attribute)) {
            return;
        }

        $user = User::findOne(['email' => $this->email]);

        $passwordOk = false;
        if ($user !== null && $user->password_hash !== null && $user->password_hash !== '') {
            try {
                $passwordOk = Yii::$app->getSecurity()
                    ->validatePassword($this->password, $user->password_hash);
            } catch (\Throwable) {
                $passwordOk = false;
            }
        }

        if ($user === null || !$passwordOk || $user->role !== 'admin') {
            $this->addError('password', 'Неверный email или пароль');
        }
    }

    /**
     * Возвращает администратора при успешной валидации
     */
    public function getAdmin(): User|null
    {
        if (!$this->validate()) {
            return null;
        }
        return User::findOne(['email' => $this->email]);
    }
}
