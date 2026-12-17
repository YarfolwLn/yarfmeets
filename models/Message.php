<?php

namespace app\models;

use yii\db\ActiveRecord;

/**
 * Модель сообщения чата
 */
class Message extends ActiveRecord
{
    /**
     * Имя таблицы в базе данных
     * @return string
     */
    public static function tableName()
    {
        return 'messages';
    }

    /**
     * Правила валидации
     * @return array
     */
    public function rules()
    {
        return [
            [['match_id', 'user_id', 'text'], 'required'],
            [['match_id', 'user_id'], 'integer'],
            [['text'], 'string', 'max' => 4000],
        ];
    }

    /**
     * Связь с мэтчем
     * @return \yii\db\ActiveQuery
     */
    public function getMatch()
    {
        return $this->hasOne(MatchModel::class, ['id' => 'match_id']);
    }

    /**
     * Связь с отправителем
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }
}
