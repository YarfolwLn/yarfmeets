<?php

namespace app\controllers;

use app\models\Game;
use app\models\PlayerGame;
use Yii;
use yii\filters\auth\HttpBearerAuth;

/**
 * Контроллер для интеграции с PUBG API
 */
class PubgController extends FunctionController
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
     * Привязка PUBG аккаунта
     * POST /pubg/link
     * Body: {"nickname": "Yarfol", "platform": "steam"}
     * @return \yii\web\Response
     */
    public function actionLink()
    {
        $data = Yii::$app->request->post();
        $nickname = $data['nickname'] ?? null;
        $platform = $data['platform'] ?? 'steam';

        if ($nickname === null || $nickname === '') {
            return $this->send(422, [
                'error' => [
                    'code' => 422,
                    'message' => 'Validation error',
                    'errors' => ['nickname' => ['Nickname is required']]
                ]
            ]);
        }

        // В текущей версии поддерживается только steam
        if ($platform !== 'steam') {
            return $this->send(422, [
                'error' => [
                    'code' => 422,
                    'message' => 'Validation error',
                    'errors' => ['platform' => ['Поддерживается только платформа steam']]
                ]
            ]);
        }

        // Получаем статистику из PUBG API (с кэшированием)
        $pubgClient = Yii::$app->pubgApiClient;
        $stats = $pubgClient->getPlayerStats($nickname);

        if ($stats === false) {
            return $this->send(404, [
                'error' => [
                    'code' => 404,
                    'message' => 'Player not found in PUBG'
                ]
            ]);
        }

        if ($stats === null) {
            return $this->send(502, [
                'error' => [
                    'code' => 502,
                    'message' => 'PUBG API unavailable'
                ]
            ]);
        }

        $summary = $stats['summary'];

        // Находим или создаем игру PUBG
        $game = Game::findOne(['name' => 'PUBG']);
        if ($game === null) {
            $game = new Game();
            $game->name = 'PUBG';
            $game->save();
        }

        $userId = Yii::$app->user->getId();

        // Находим или создаем запись в player_games
        $playerGame = PlayerGame::findOne(['user_id' => $userId, 'game_id' => $game->id]);
        if ($playerGame === null) {
            $playerGame = new PlayerGame();
            $playerGame->user_id = $userId;
            $playerGame->game_id = $game->id;
        }

        $elo = $pubgClient->calculateElo($summary['kills_per_round'], $summary['win_rate']);

        $playerGame->rank = 'Calculated';
        $playerGame->elo = $elo;
        $playerGame->platform = 'steam';
        $playerGame->pubg_player_id = $stats['account_id'];
        $playerGame->stats_data = json_encode([
            'summary' => $summary,
            'modes' => $stats['modes'],
        ]);
        $playerGame->save();

        return $this->send(200, [
            'data' => [
                'game_id' => (int) $game->id,
                'game_name' => $game->name,
                'nickname' => $stats['name'],
                'platform' => 'steam',
                'rounds_played' => $summary['rounds_played'],
                'wins' => $summary['wins'],
                'kills' => $summary['kills'],
                'top10s' => $summary['top10s'],
                'win_rate' => $summary['win_rate'],
                'kills_per_round' => $summary['kills_per_round'],
                'elo' => $elo,
                'rank' => 'Calculated',
            ]
        ]);
    }
}
