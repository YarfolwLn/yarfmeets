<?php

namespace app\models;

use yii\db\ActiveRecord;

/**
 * Модель связи пользователя и игры (player_games)
 */
class PlayerGame extends ActiveRecord
{
    /**
     * Имя таблицы в базе данных
     * @return string
     */
    public static function tableName()
    {
        return 'player_games';
    }

    /**
     * Правила валидации
     * @return array
     */
    public function rules()
    {
        return [
            [['user_id', 'game_id'], 'required'],
            [['user_id', 'game_id', 'elo'], 'integer'],
            [['rank'], 'string', 'max' => 50],
            [['platform'], 'string', 'max' => 10],
            [['pubg_player_id'], 'string', 'max' => 100],
            [['stats_data'], 'safe'],
            [['elo'], 'default', 'value' => 1000],
            [['platform'], 'default', 'value' => 'steam'],
            [['user_id', 'game_id'], 'unique', 'targetAttribute' => ['user_id', 'game_id'], 'message' => 'Вы уже привязали эту игру'],
        ];
    }

    /**
     * Агрегированная статистика игрока (из stats_data) или null
     * @return array|null
     */
    public function getStats()
    {
        if (empty($this->stats_data)) {
            return null;
        }
        $data = json_decode($this->stats_data, true);
        return $data['summary'] ?? null;
    }

    /**
     * Связь с пользователем
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    /**
     * Связь с игрой
     * @return \yii\db\ActiveQuery
     */
    public function getGame()
    {
        return $this->hasOne(Game::class, ['id' => 'game_id']);
    }
}
