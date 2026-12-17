<?php

namespace app\controllers;

use app\models\MatchModel;
use Yii;
use yii\filters\auth\HttpBearerAuth;

/**
 * Контроллер для совпадений (мэтчей)
 */
class MatchController extends FunctionController
{
    /**
     * Настройка поведения контроллера (авторизация обязательна для всех методов)
     * @return array
     */
    public function behaviors()
    {
        $behaviors = parent::behaviors();
        $behaviors['authenticator'] = [
            'class' => HttpBearerAuth::class,
        ];
        return $behaviors;
    }

    /**
     * Список мэтчей текущего пользователя
     * GET /matches
     * @return \yii\web\Response
     */
    public function actionIndex()
    {
        $userId = Yii::$app->user->getId();
        
        // Ищем все мэтчи, где участвует текущий пользователь
        $matches = MatchModel::find()
            ->where(['or', ['user1_id' => $userId], ['user2_id' => $userId]])
            ->all();
        
        // Формируем ответ с данными о мэтчах
        $matchesData = [];
        foreach ($matches as $match) {
            // Определяем ID собеседника
            $partnerId = ($match->user1_id == $userId) ? $match->user2_id : $match->user1_id;
            
            $matchesData[] = [
                'id' => $match->id,
                'partner_id' => $partnerId,
                'partner_nickname' => $match->user1_id == $userId ? $match->user2->profile->nickname : $match->user1->profile->nickname,
                'partner_avatar' => $match->user1_id == $userId ? $match->user2->avatar_path : $match->user1->avatar_path,
                'created_at' => $match->created_at,
            ];
        }
        
        return $this->send(200, [
            'data' => $matchesData
        ]);
    }
}
