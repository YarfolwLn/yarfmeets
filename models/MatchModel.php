<?php

namespace app\models;

use yii\db\ActiveRecord;

/**
 * Модель совпадения (взаимные лайки)
 */
class MatchModel extends ActiveRecord
{
    /**
     * Имя таблицы в базе данных
     * @return string
     */
    public static function tableName()
    {
        return 'matches';
    }

    /**
     * Правила валидации
     * @return array
     */
    public function rules()
    {
        return [
            [['user1_id', 'user2_id'], 'required'],
            [['user1_id', 'user2_id'], 'integer'],
            [['user1_id', 'user2_id'], 'unique', 'targetAttribute' => ['user1_id', 'user2_id']],
        ];
    }

    /**
     * Связь с первым пользователем
     * @return \yii\db\ActiveQuery
     */
    public function getUser1()
    {
        return $this->hasOne(User::class, ['id' => 'user1_id']);
    }

    /**
     * Связь со вторым пользователем
     * @return \yii\db\ActiveQuery
     */
    public function getUser2()
    {
        return $this->hasOne(User::class, ['id' => 'user2_id']);
    }
}
