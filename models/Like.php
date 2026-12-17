<?php

namespace app\models;

use yii\db\ActiveRecord;

/**
 * Модель лайка/дизлайка
 */
class Like extends ActiveRecord
{
    /**
     * Имя таблицы в базе данных
     * @return string
     */
    public static function tableName()
    {
        return 'likes';
    }

    /**
     * Правила валидации
     * @return array
     */
    public function rules()
    {
        return [
            [['user_id', 'target_user_id', 'type'], 'required'],
            [['user_id', 'target_user_id'], 'integer'],
            [['type'], 'in', 'range' => ['like', 'dislike']],
            [['user_id', 'target_user_id'], 'unique', 'targetAttribute' => ['user_id', 'target_user_id']],
        ];
    }

    /**
     * Связь с пользователем, который поставил лайк
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    /**
     * Связь с целевым пользователем
     * @return \yii\db\ActiveQuery
     */
    public function getTargetUser()
    {
        return $this->hasOne(User::class, ['id' => 'target_user_id']);
    }
}
