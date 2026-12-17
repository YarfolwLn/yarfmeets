<?php

namespace app\models;

use yii\db\ActiveRecord;

/**
 * Модель профиля пользователя
 * Связь 1 к 1 с таблицей users через user_id
 */
class Profile extends ActiveRecord
{
    /**
     * Имя таблицы в базе данных
     * @return string
     */
    public static function tableName()
    {
        return 'profiles';
    }

    /**
     * Правила валидации
     * @return array
     */
    public function rules()
    {
        return [
            [['user_id'], 'required'],
            [['user_id'], 'integer'],
            [['user_id'], 'unique'],
            
            // Текстовые поля
            [['nickname'], 'string', 'max' => 50],
            [['country'], 'string', 'max' => 100],
            [['timezone'], 'string', 'max' => 50],
            [['description'], 'string'],
            
            // Числовые поля
            [['age'], 'integer', 'min' => 1, 'max' => 120],
            [['birth_year'], 'integer', 'min' => 1900, 'max' => (int)date('Y')],
            
            // Булево поле
            [['is_looking_for_team'], 'boolean'],
        ];
    }

    /**
     * Геттер аватара — путь хранится в таблице users
     * @return string|null
     */
    public function getAvatarPath()
    {
        return $this->user ? $this->user->avatar_path : null;
    }

    /**
     * Связь с пользователем (1 к 1)
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    /**
     * Связь с играми пользователя (через таблицу users)
     * @return \yii\db\ActiveQuery
     */
    public function getPlayerGames()
    {
        return $this->hasMany(PlayerGame::class, ['user_id' => 'user_id']);
    }

    /**
     * Атрибуты для вывода в API
     * AR::fields() по умолчанию возвращает только колонки БД,
     * поэтому виртуальный avatar_path добавляем через closure —
     * строковое имя 'avatar_path' ищет геттер 'getavatar_path'
     * (регистрозависимый method_exists), что не срабатывает.
     * @return array
     */
    public function fields()
    {
        $fields = parent::fields();
        $fields['avatar_path'] = function ($model) {
            return $model->getAvatarPath();
        };
        return $fields;
    }

}
