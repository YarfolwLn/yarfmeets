<?php

namespace app\models;

use yii\db\ActiveRecord;

/**
 * Модель кэша внешнего API
 */
class ExternalApiCache extends ActiveRecord
{
    /**
     * Имя таблицы в базе данных
     * @return string
     */
    public static function tableName()
    {
        return 'external_api_cache';
    }

    /**
     * Правила валидации
     * @return array
     */
    public function rules()
    {
        return [
            [['cache_key', 'response_data'], 'required'],
            [['cache_key'], 'string', 'max' => 255],
            [['cache_key'], 'unique'],
            [['response_data'], 'string'],
            [['expires_at'], 'safe'],
        ];
    }

    /**
     * Проверка, действителен ли кэш
     * @return bool
     */
    public function isValid()
    {
        return $this->expires_at === null || strtotime($this->expires_at) > time();
    }
}
