<?php

namespace app\controllers;

use app\models\Game;
use app\models\PlayerGame;
use Yii;
use yii\filters\auth\HttpBearerAuth;

/**
 * Контроллер привязок игр пользователя (/profile/games).
 * Требуется Bearer Token.
 */
class PlayerGameController extends FunctionController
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
     * Разрешенные HTTP-методы по действиям
     * @return array
     */
    public function verbs()
    {
        return [
            'index' => ['GET', 'OPTIONS'],
            'create' => ['POST', 'OPTIONS'],
            'update' => ['PUT', 'OPTIONS'],
            'delete' => ['DELETE', 'OPTIONS'],
        ];
    }

    /**
     * Список игр текущего пользователя
     * GET /profile/games
     * @return \yii\web\Response
     */
    public function actionIndex()
    {
        $playerGames = PlayerGame::find()
            ->where(['user_id' => Yii::$app->user->id])
            ->with('game')
            ->orderBy(['id' => SORT_ASC])
            ->all();

        $data = [];
        foreach ($playerGames as $playerGame) {
            $data[] = $this->format($playerGame);
        }

        return $this->send(200, ['data' => $data]);
    }

    /**
     * Привязка игры к пользователю
     * POST /profile/games
     * Body: {"game_id": 1, "rank": "Diamond"}
     * @return \yii\web\Response
     */
    public function actionCreate()
    {
        $request = Yii::$app->request;

        $gameId = (int) $request->getBodyParam('game_id');
        $rank = $request->getBodyParam('rank');

        $game = Game::findOne($gameId);
        if ($game === null) {
            return $this->send(404, [
                'error' => [
                    'code' => 404,
                    'message' => 'Game not found',
                ],
            ]);
        }

        $playerGame = new PlayerGame();
        $playerGame->user_id = Yii::$app->user->id;
        $playerGame->game_id = $game->id;
        $playerGame->rank = $rank;

        if (!$playerGame->validate()) {
            return $this->validation($playerGame);
        }

        $playerGame->save(false);
        $playerGame->refresh();

        return $this->send(201, [
            'data' => $this->format($playerGame),
        ]);
    }

    /**
     * Изменение ранга привязанной игры
     * PUT /profile/games/{gameId}
     * Body: {"rank": "Master"}
     * @param int $gameId ID игры
     * @return \yii\web\Response
     */
    public function actionUpdate($gameId)
    {
        $playerGame = $this->findPlayerGame((int) $gameId);
        if ($playerGame === null) {
            return $this->send(404, [
                'error' => [
                    'code' => 404,
                    'message' => 'Player game not found',
                ],
            ]);
        }

        $rank = Yii::$app->request->getBodyParam('rank');
        $playerGame->rank = $rank;

        if (!$playerGame->validate()) {
            return $this->validation($playerGame);
        }

        $playerGame->save(false);
        $playerGame->refresh();

        return $this->send(200, [
            'data' => $this->format($playerGame),
        ]);
    }

    /**
     * Отвязка игры от пользователя
     * DELETE /profile/games/{gameId}
     * @param int $gameId ID игры
     * @return \yii\web\Response
     */
    public function actionDelete($gameId)
    {
        $playerGame = $this->findPlayerGame((int) $gameId);
        if ($playerGame === null) {
            return $this->send(404, [
                'error' => [
                    'code' => 404,
                    'message' => 'Player game not found',
                ],
            ]);
        }

        $playerGame->delete();

        return $this->send(204, null);
    }

    /**
     * Поиск привязки игры текущего пользователя
     * @param int $gameId
     * @return PlayerGame|null
     */
    private function findPlayerGame($gameId)
    {
        return PlayerGame::findOne([
            'user_id' => Yii::$app->user->id,
            'game_id' => $gameId,
        ]);
    }

    /**
     * Форматирование player_games для ответа API
     * @param PlayerGame $playerGame
     * @return array
     */
    private function format(PlayerGame $playerGame)
    {
        $game = $playerGame->game;

        return [
            'game_id' => (int) $playerGame->game_id,
            'game_name' => $game !== null ? $game->name : null,
            'rank' => $playerGame->rank,
            'elo' => (int) $playerGame->elo,
            'platform' => $playerGame->platform,
            'stats' => $playerGame->stats,
            'created_at' => $playerGame->created_at,
            'updated_at' => $playerGame->updated_at,
        ];
    }
}
