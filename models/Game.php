<?php

namespace app\models;

use yii\db\ActiveRecord;

/**
 * Модель игры (справочник)
 */
class Game extends ActiveRecord
{
    /**
     * Имя таблицы в базе данных
     * @return string
     */
    public static function tableName()
    {
        return 'games';
    }

    /**
     * Правила валидации
     * @return array
     */
    public function rules()
    {
        return [
            [['name'], 'required'],
            [['name'], 'string', 'max' => 100],
            [['name'], 'unique'],
        ];
    }

    /**
     * Связь с player_games
     * @return \yii\db\ActiveQuery
     */
    public function getPlayerGames()
    {
        return $this->hasMany(\app\models\PlayerGame::class, ['game_id' => 'id']);
    }

    /**
     * Связь с метриками игры
     * @return \yii\db\ActiveQuery
     */
    public function getMetrics()
    {
        return $this->hasMany(GameMetric::class, ['game_id' => 'id']);
    }
}
