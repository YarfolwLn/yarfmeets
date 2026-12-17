<?php

namespace app\controllers;

use app\models\Like;
use app\models\MatchModel;
use app\models\PlayerGame;
use app\models\Profile;
use Yii;
use yii\filters\auth\HttpBearerAuth;
use yii\web\NotFoundHttpException;

/**
 * Контроллер для карточек (поиск союзников)
 */
class CardController extends FunctionController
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
     * Выдача карточек других пользователей
     * GET /cards
     * @return \yii\web\Response
     */
    public function actionIndex()
    {
        $userId = Yii::$app->user->getId();
        
        // Получаем параметры фильтрации
        $gameId = Yii::$app->request->get('game_id');
        $rank = Yii::$app->request->get('rank');
        
        // Ищем профили других пользователей
        $query = Profile::find()
            ->where(['!=', 'user_id', $userId])
            ->andWhere(['is_looking_for_team' => true]);
        
        // Исключаем тех, кого уже лайкнули или дизлайкнули
        $likedOrDislikedUserIds = Like::find()
            ->select('target_user_id')
            ->where(['user_id' => $userId])
            ->column();
        
        if (!empty($likedOrDislikedUserIds)) {
            $query->andWhere(['not in', 'user_id', $likedOrDislikedUserIds]);
        }
        
        // Фильтры по игре и рангу (подзапрос по player_games)
        if ($gameId || $rank) {
            $pgQuery = PlayerGame::find()->select('user_id');
            if ($gameId) {
                $pgQuery->andWhere(['game_id' => $gameId]);
            }
            if ($rank) {
                $pgQuery->andWhere(['rank' => $rank]);
            }
            $query->andWhere(['in', 'user_id', $pgQuery]);
        }
        
        $profiles = $query->all();
        
        // Формируем ответ с данными профиля и играми
        $cards = [];
        foreach ($profiles as $profile) {
            $cards[] = [
                'id' => $profile->user_id,
                'user_id' => $profile->user_id,
                'nickname' => $profile->nickname,
                'age' => $profile->age,
                'country' => $profile->country,
                'timezone' => $profile->timezone,
                'description' => $profile->description,
                'avatar_path' => $profile->user->avatar_path ?? null,
                'games' => $profile->user->playerGames,
            ];
        }
        
        return $this->send(200, [
            'data' => $cards
        ]);
    }

    /**
     * Лайк карточки
     * POST /cards/{id}/like
     * @param int $id ID профиля
     * @return \yii\web\Response
     */
    public function actionLike($id)
    {
        $userId = Yii::$app->user->getId();
        
        // Нельзя лайкнуть самого себя
        if ($id == $userId) {
            return $this->send(422, [
                'error' => [
                    'code' => 422,
                    'message' => 'Validation error',
                    'errors' => ['id' => ['Нельзя лайкнуть самого себя']]
                ]
            ]);
        }
        
        // Проверяем, существует ли целевой пользователь
        $targetProfile = Profile::findOne(['user_id' => $id]);
        if ($targetProfile === null) {
            return $this->send(404, [
                'error' => [
                    'code' => 404,
                    'message' => 'Profile not found'
                ]
            ]);
        }
        
        // Проверяем, есть ли уже лайк/дизлайк
        $existingLike = Like::findOne(['user_id' => $userId, 'target_user_id' => $id]);
        if ($existingLike !== null) {
            return $this->send(422, [
                'error' => [
                    'code' => 422,
                    'message' => 'Validation error',
                    'errors' => ['id' => ['Вы уже оценили этого пользователя']]
                ]
            ]);
        }
        
        // Создаем лайк
        $like = new Like();
        $like->user_id = $userId;
        $like->target_user_id = $id;
        $like->type = 'like';
        $like->save();
        
        // Проверяем, есть ли встречный лайк
        $mutualLike = Like::findOne(['user_id' => $id, 'target_user_id' => $userId, 'type' => 'like']);
        
        if ($mutualLike !== null) {
            // Создаем совпадение
            $match = new MatchModel();
            $match->user1_id = min($userId, $id);
            $match->user2_id = max($userId, $id);
            $match->save();
            
            return $this->send(200, [
                'data' => [
                    'matched' => true,
                    'match_id' => $match->id
                ]
            ]);
        }
        
        return $this->send(200, [
            'data' => [
                'matched' => false
            ]
        ]);
    }

    /**
     * Дизлайк карточки
     * POST /cards/{id}/dislike
     * @param int $id ID профиля
     * @return \yii\web\Response
     */
    public function actionDislike($id)
    {
        $userId = Yii::$app->user->getId();
        
        // Нельзя дизлайкнуть самого себя
        if ($id == $userId) {
            return $this->send(422, [
                'error' => [
                    'code' => 422,
                    'message' => 'Validation error',
                    'errors' => ['id' => ['Нельзя дизлайкнуть самого себя']]
                ]
            ]);
        }
        
        // Проверяем, существует ли целевой пользователь
        $targetProfile = Profile::findOne(['user_id' => $id]);
        if ($targetProfile === null) {
            return $this->send(404, [
                'error' => [
                    'code' => 404,
                    'message' => 'Profile not found'
                ]
            ]);
        }
        
        // Проверяем, есть ли уже лайк/дизлайк
        $existingLike = Like::findOne(['user_id' => $userId, 'target_user_id' => $id]);
        if ($existingLike !== null) {
            return $this->send(422, [
                'error' => [
                    'code' => 422,
                    'message' => 'Validation error',
                    'errors' => ['id' => ['Вы уже оценили этого пользователя']]
                ]
            ]);
        }
        
        // Создаем дизлайк
        $like = new Like();
        $like->user_id = $userId;
        $like->target_user_id = $id;
        $like->type = 'dislike';
        $like->save();
        
        return $this->send(200, [
            'data' => [
                'success' => true
            ]
        ]);
    }
}
