<?php

namespace app\models;

use yii\db\ActiveRecord;

/**
 * Модель метрики игры (справочник game_metrics)
 */
class GameMetric extends ActiveRecord
{
    /**
     * Имя таблицы в базе данных
     * @return string
     */
    public static function tableName()
    {
        return 'game_metrics';
    }

    /**
     * Правила валидации
     * @return array
     */
    public function rules()
    {
        return [
            [['game_id', 'metric_name'], 'required'],
            [['game_id'], 'integer'],
            [['game_id'], 'exist', 'skipOnError' => true, 'targetClass' => Game::class, 'targetAttribute' => ['game_id' => 'id']],
            [['metric_name'], 'string', 'max' => 100],
            [['game_id', 'metric_name'], 'unique', 'targetAttribute' => ['game_id', 'metric_name']],
        ];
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
