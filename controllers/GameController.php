<?php

namespace app\controllers;

use app\models\Game;
use app\models\GameMetric;

/**
 * Контроллер справочников: игры и их метрики.
 * Доступен без авторизации (guest и player).
 */
class GameController extends FunctionController
{
    /**
     * Разрешенные HTTP-методы по действиям
     * @return array
     */
    public function verbs()
    {
        return [
            'index' => ['GET', 'OPTIONS'],
            'metrics' => ['GET', 'OPTIONS'],
        ];
    }

    /**
     * Список игр с метриками
     * GET /games
     * @return \yii\web\Response
     */
    public function actionIndex()
    {
        $games = Game::find()->with('metrics')->orderBy(['id' => SORT_ASC])->all();

        $data = [];
        foreach ($games as $game) {
            $metrics = [];
            foreach ($game->metrics as $metric) {
                $metrics[] = [
                    'id' => (int) $metric->id,
                    'metric_name' => $metric->metric_name,
                ];
            }
            $data[] = [
                'id' => (int) $game->id,
                'name' => $game->name,
                'metrics' => $metrics,
                'created_at' => $game->created_at,
            ];
        }

        return $this->send(200, ['data' => $data]);
    }

    /**
     * Метрики конкретной игры
     * GET /games/{id}/metrics
     * @param int $id ID игры
     * @return \yii\web\Response
     */
    public function actionMetrics($id)
    {
        $game = Game::findOne((int) $id);
        if ($game === null) {
            return $this->send(404, [
                'error' => [
                    'code' => 404,
                    'message' => 'Game not found',
                ],
            ]);
        }

        $metrics = GameMetric::find()
            ->where(['game_id' => $game->id])
            ->orderBy(['id' => SORT_ASC])
            ->all();

        $data = [];
        foreach ($metrics as $metric) {
            $data[] = [
                'id' => (int) $metric->id,
                'game_id' => (int) $metric->game_id,
                'metric_name' => $metric->metric_name,
                'created_at' => $metric->created_at,
            ];
        }

        return $this->send(200, ['data' => $data]);
    }
}
