<?php

namespace app\models;

use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

/**
 * Модель пользователя с реализацией IdentityInterface для авторизации
 */
class User extends ActiveRecord implements IdentityInterface
{
    /**
     * Виртуальное свойство для пароля (не сохраняется в БД)
     * @var string
     */
    public $password;

    /**
     * Имя таблицы в базе данных
     * @return string
     */
    public static function tableName()
    {
        return 'users';
    }

    /**
     * Правила валидации
     * @return array
     */
    public function rules()
    {
        return [
            // Обязательные поля (password_hash не required, т.к. генерируется из password)
            [['email'], 'required'],
            
            // Email валидация
            ['email', 'email'],
            // Не раскрываем факт существования email — общее сообщение об ошибке
            ['email', 'unique', 'message' => 'Не удалось завершить регистрацию. Проверьте введённые данные.'],
            
            // Пароль (при регистрации приходит как password, затем хешируется)
            ['password', 'string', 'min' => 6],
            
            // Роль
            ['role', 'in', 'range' => ['player', 'admin']],
            
            // Токен
            ['token', 'unique'],
        ];
    }

    /**
     * Атрибуты для вывода в API
     * @return array
     */
    public function fields()
    {
        $fields = parent::fields();
        // Удаляем небезопасные поля
        unset($fields['password_hash']);
        return $fields;
    }

    /**
     * Атрибуты, которые можно массово присваивать
     * @return array
     */
    public function attributes()
    {
        $attributes = parent::attributes();
        // Добавляем виртуальное свойство password
        $attributes[] = 'password';
        return $attributes;
    }

    /**
     * Связь с играми пользователя
     * @return \yii\db\ActiveQuery
     */
    public function getPlayerGames()
    {
        return $this->hasMany(PlayerGame::class, ['user_id' => 'id']);
    }

    /**
     * Связь с профилем
     * @return \yii\db\ActiveQuery
     */
    public function getProfile()
    {
        return $this->hasOne(Profile::class, ['user_id' => 'id']);
    }

    // ========== Методы IdentityInterface ==========

    /**
     * Находит пользователя по ID
     * @param mixed $id
     * @return User|null
     */
    public static function findIdentity($id)
    {
        return static::findOne($id);
    }

    /**
     * Находит пользователя по токену доступа (для REST API)
     * @param string $token Токен авторизации
     * @param mixed $type Тип токена (не используется)
     * @return User|null
     */
    public static function findIdentityByAccessToken($token, $type = null)
    {
        // Токен вида "<random>.<expires_at>": проверяем срок действия.
        // Токены без суффикса считаются бессрочными (совместимость со старыми записями).
        if (substr_count($token, '.') === 1) {
            $expiresAt = (int) substr($token, strrpos($token, '.') + 1);
            if ($expiresAt > 0 && $expiresAt < time()) {
                return null;
            }
        }
        return static::findOne(['token' => $token]);
    }

    /**
     * Возвращает ID пользователя
     * @return int|string
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * Возвращает ключ авторизации (для cookie-based auth, не используется в REST)
     * @return string|null
     */
    public function getAuthKey()
    {
        return null;
    }

    /**
     * Проверяет ключ авторизации (для cookie-based auth, не используется в REST)
     * @param string $authKey
     * @return bool
     */
    public function validateAuthKey($authKey)
    {
        return true;
    }
}
