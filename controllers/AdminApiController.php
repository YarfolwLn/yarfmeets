<?php

namespace app\controllers;

use app\models\Game;
use app\models\GameMetric;
use app\models\MatchModel;
use app\models\Message;
use app\models\PlayerGame;
use app\models\Profile;
use app\models\User;
use Yii;
use yii\filters\auth\HttpBearerAuth;

/**
 * Admin API (JSON) — зеркало веб-админки /admin/*.
 * Доступ: Bearer-токен + users.role = 'admin'.
 */
class AdminApiController extends FunctionController
{
    /**
     * Настройка поведений: Bearer-авторизация для всех методов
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
            'dashboard' => ['GET', 'OPTIONS'],
            'games-index' => ['GET', 'OPTIONS'],
            'games-create' => ['POST', 'OPTIONS'],
            'game-view' => ['GET', 'OPTIONS'],
            'game-update' => ['PUT', 'OPTIONS'],
            'game-delete' => ['DELETE', 'OPTIONS'],
            'game-metrics' => ['GET', 'OPTIONS'],
            'metrics-index' => ['GET', 'OPTIONS'],
            'metric-create' => ['POST', 'OPTIONS'],
            'metric-update' => ['PUT', 'OPTIONS'],
            'metric-delete' => ['DELETE', 'OPTIONS'],
            'users-index' => ['GET', 'OPTIONS'],
            'user-view' => ['GET', 'OPTIONS'],
            'user-role' => ['PUT', 'OPTIONS'],
        ];
    }

    /**
     * Проверка роли администратора после Bearer-авторизации
     * @param \yii\base\Action $action
     * @return bool|\yii\web\Response
     */
    public function beforeAction($action)
    {
        if (!parent::beforeAction($action)) {
            return false;
        }

        $user = Yii::$app->user->identity;
        if ($user === null || $user->role !== 'admin') {
            return $this->send(403, [
                'error' => [
                    'code' => 403,
                    'message' => 'Forbidden',
                ],
            ]);
        }

        return true;
    }

    // ==================== DASHBOARD ====================

    /**
     * Счетчики для дашборда
     * GET /admin-api/dashboard
     * @return \yii\web\Response
     */
    public function actionDashboard()
    {
        return $this->send(200, [
            'data' => [
                'users' => User::find()->count(),
                'profiles' => Profile::find()->count(),
                'games' => Game::find()->count(),
                'metrics' => GameMetric::find()->count(),
                'player_games' => PlayerGame::find()->count(),
                'matches' => MatchModel::find()->count(),
                'messages' => Message::find()->count(),
            ],
        ]);
    }

    // ==================== ИГРЫ ====================

    /**
     * Список игр (поиск по названию, пагинация)
     * GET /admin-api/games?q=&page=&per_page=
     * @return \yii\web\Response
     */
    public function actionGamesIndex()
    {
        $q = (string) Yii::$app->request->get('q', '');

        $query = Game::find()->with('metrics')->orderBy(['id' => SORT_ASC]);
        if ($q !== '') {
            $query->andWhere(['like', 'name', $q]);
        }

        [$rows, $pagination] = $this->paginate($query);

        $data = [];
        foreach ($rows as $game) {
            $data[] = $this->formatGame($game);
        }

        return $this->send(200, [
            'data' => $data,
            'pagination' => $pagination,
        ]);
    }

    /**
     * Создание игры
     * POST /admin-api/games  Body: {"name": "..."}
     * @return \yii\web\Response
     */
    public function actionGamesCreate()
    {
        $game = new Game();
        $game->load(Yii::$app->request->post(), '');

        if (!$game->validate()) {
            return $this->validation($game);
        }

        $game->save(false);
        $game->refresh();

        return $this->send(201, [
            'data' => $this->formatGame($game),
        ]);
    }

    /**
     * Одна игра с метриками
     * GET /admin-api/games/{id}
     * @param int $id
     * @return \yii\web\Response
     */
    public function actionGameView($id)
    {
        $game = $this->findGame($id);
        if ($game instanceof \yii\web\Response) {
            return $game;
        }

        return $this->send(200, [
            'data' => $this->formatGame($game),
        ]);
    }

    /**
     * Обновление игры
     * PUT /admin-api/games/{id}  Body: {"name": "..."}
     * @param int $id
     * @return \yii\web\Response
     */
    public function actionGameUpdate($id)
    {
        $game = $this->findGame($id);
        if ($game instanceof \yii\web\Response) {
            return $game;
        }

        $game->load(Yii::$app->request->post(), '');

        if (!$game->validate()) {
            return $this->validation($game);
        }

        $game->save(false);

        return $this->send(200, [
            'data' => $this->formatGame($game),
        ]);
    }

    /**
     * Удаление игры (запрещено при наличии player_games или метрик)
     * DELETE /admin-api/games/{id}
     * @param int $id
     * @return \yii\web\Response
     */
    public function actionGameDelete($id)
    {
        $game = $this->findGame($id);
        if ($game instanceof \yii\web\Response) {
            return $game;
        }

        if ($game->getPlayerGames()->exists() || $game->getMetrics()->exists()) {
            return $this->send(422, [
                'error' => [
                    'code' => 422,
                    'message' => 'Validation error',
                    'errors' => [
                        'game' => ['Нельзя удалить игру: есть привязанные пользователи или метрики'],
                    ],
                ],
            ]);
        }

        $game->delete();

        return $this->send(204, null);
    }

    /**
     * Метрики конкретной игры
     * GET /admin-api/games/{id}/metrics
     * @param int $id
     * @return \yii\web\Response
     */
    public function actionGameMetrics($id)
    {
        $game = $this->findGame($id);
        if ($game instanceof \yii\web\Response) {
            return $game;
        }

        $metrics = GameMetric::find()
            ->where(['game_id' => $game->id])
            ->orderBy(['id' => SORT_ASC])
            ->all();

        $data = [];
        foreach ($metrics as $metric) {
            $data[] = $this->formatMetric($metric);
        }

        return $this->send(200, ['data' => $data]);
    }

    // ==================== МЕТРИКИ ====================

    /**
     * Список метрик (фильтр по game_id, пагинация)
     * GET /admin-api/metrics?game_id=&page=&per_page=
     * @return \yii\web\Response
     */
    public function actionMetricsIndex()
    {
        $gameId = (int) Yii::$app->request->get('game_id', 0);

        $query = GameMetric::find()->orderBy(['game_id' => SORT_ASC, 'id' => SORT_ASC]);
        if ($gameId > 0) {
            $query->andWhere(['game_id' => $gameId]);
        }

        [$rows, $pagination] = $this->paginate($query);

        $data = [];
        foreach ($rows as $metric) {
            $data[] = $this->formatMetric($metric);
        }

        return $this->send(200, [
            'data' => $data,
            'pagination' => $pagination,
        ]);
    }

    /**
     * Создание метрики
     * POST /admin-api/metrics  Body: {"game_id": 1, "metric_name": "..."}
     * @return \yii\web\Response
     */
    public function actionMetricCreate()
    {
        $metric = new GameMetric();
        $metric->load(Yii::$app->request->post(), '');

        if (!$metric->validate()) {
            return $this->validation($metric);
        }

        $metric->save(false);
        $metric->refresh();

        return $this->send(201, [
            'data' => $this->formatMetric($metric),
        ]);
    }

    /**
     * Обновление метрики
     * PUT /admin-api/metrics/{id}  Body: {"game_id": 1, "metric_name": "..."}
     * @param int $id
     * @return \yii\web\Response
     */
    public function actionMetricUpdate($id)
    {
        $metric = $this->findMetric($id);
        if ($metric instanceof \yii\web\Response) {
            return $metric;
        }

        $metric->load(Yii::$app->request->post(), '');

        if (!$metric->validate()) {
            return $this->validation($metric);
        }

        $metric->save(false);

        return $this->send(200, [
            'data' => $this->formatMetric($metric),
        ]);
    }

    /**
     * Удаление метрики
     * DELETE /admin-api/metrics/{id}
     * @param int $id
     * @return \yii\web\Response
     */
    public function actionMetricDelete($id)
    {
        $metric = $this->findMetric($id);
        if ($metric instanceof \yii\web\Response) {
            return $metric;
        }

        $metric->delete();

        return $this->send(204, null);
    }

    // ==================== ПОЛЬЗОВАТЕЛИ ====================

    /**
     * Список пользователей (поиск по email/id, пагинация)
     * GET /admin-api/users?q=&page=&per_page=
     * @return \yii\web\Response
     */
    public function actionUsersIndex()
    {
        $q = (string) Yii::$app->request->get('q', '');

        $query = User::find()->with('profile')->orderBy(['id' => SORT_ASC]);
        if ($q !== '') {
            $query->andWhere(['or', ['like', 'email', $q], ['like', 'id', $q]]);
        }

        [$rows, $pagination] = $this->paginate($query);

        $data = [];
        foreach ($rows as $user) {
            $data[] = $this->formatUser($user) + [
                'nickname' => $user->profile->nickname ?? null,
            ];
        }

        return $this->send(200, [
            'data' => $data,
            'pagination' => $pagination,
        ]);
    }

    /**
     * Карточка пользователя: user + profile + player_games
     * GET /admin-api/users/{id}
     * @param int $id
     * @return \yii\web\Response
     */
    public function actionUserView($id)
    {
        $user = User::findOne((int) $id);
        if ($user === null) {
            return $this->notFound('User not found');
        }

        $profile = $user->profile;
        $games = [];
        foreach ($user->playerGames as $pg) {
            $games[] = $pg->attributes;
        }

        return $this->send(200, [
            'data' => $this->formatUser($user) + [
                'profile' => $profile !== null ? $profile->toArray() : null,
                'games' => $games,
            ],
        ]);
    }

    /**
     * Смена роли пользователя (player <-> admin)
     * PUT /admin-api/users/{id}/role  Body: {"role": "admin"}
     * @param int $id
     * @return \yii\web\Response
     */
    public function actionUserRole($id)
    {
        $user = User::findOne((int) $id);
        if ($user === null) {
            return $this->notFound('User not found');
        }

        // Нельзя снять роль с самого себя — иначе потеряем доступ к админке
        if ((int) $id === (int) Yii::$app->user->id) {
            return $this->send(422, [
                'error' => [
                    'code' => 422,
                    'message' => 'Validation error',
                    'errors' => ['role' => ['Нельзя изменить свою роль']],
                ],
            ]);
        }

        $role = Yii::$app->request->post('role');
        $user->role = $role;

        if (!$user->validate(['role'])) {
            return $this->validation($user);
        }

        $user->save(false, ['role']);

        return $this->send(200, [
            'data' => $this->formatUser($user),
        ]);
    }

    // ==================== HELPERS ====================

    /**
     * Пагинация выборки: page >= 1, 1 <= per_page <= 100 (по умолчанию 20)
     * @param \yii\db\ActiveQuery $query
     * @return array [rows, pagination]
     */
    private function paginate($query)
    {
        $page = max(1, (int) Yii::$app->request->get('page', 1));
        $perPage = min(100, max(1, (int) Yii::$app->request->get('per_page', 20)));

        $total = (int) (clone $query)->count();
        $rows = $query->offset(($page - 1) * $perPage)->limit($perPage)->all();

        return [$rows, [
            'page' => $page,
            'per_page' => $perPage,
            'total' => $total,
        ]];
    }

    /**
     * Игра с вложенными метриками (формат как в публичном GET /games)
     * @param Game $game
     * @return array
     */
    private function formatGame(Game $game)
    {
        $metrics = [];
        foreach ($game->metrics as $metric) {
            $metrics[] = [
                'id' => (int) $metric->id,
                'metric_name' => $metric->metric_name,
            ];
        }

        return [
            'id' => (int) $game->id,
            'name' => $game->name,
            'metrics' => $metrics,
            'created_at' => $game->created_at,
        ];
    }

    /**
     * @param GameMetric $metric
     * @return array
     */
    private function formatMetric(GameMetric $metric)
    {
        return [
            'id' => (int) $metric->id,
            'game_id' => (int) $metric->game_id,
            'metric_name' => $metric->metric_name,
            'created_at' => $metric->created_at,
        ];
    }

    /**
     * Безопасные поля пользователя (без password_hash и token)
     * @param User $user
     * @return array
     */
    private function formatUser(User $user)
    {
        return [
            'id' => (int) $user->id,
            'email' => $user->email,
            'role' => $user->role,
            'avatar_path' => $user->avatar_path,
            'created_at' => $user->created_at,
        ];
    }

    /**
     * @param int $id
     * @return Game|\yii\web\Response
     */
    private function findGame($id)
    {
        $game = Game::findOne((int) $id);
        if ($game === null) {
            return $this->notFound('Game not found');
        }
        return $game;
    }

    /**
     * @param int $id
     * @return GameMetric|\yii\web\Response
     */
    private function findMetric($id)
    {
        $metric = GameMetric::findOne((int) $id);
        if ($metric === null) {
            return $this->notFound('Metric not found');
        }
        return $metric;
    }

    /**
     * @param string $message
     * @return \yii\web\Response
     */
    private function notFound($message)
    {
        return $this->send(404, [
            'error' => [
                'code' => 404,
                'message' => $message,
            ],
        ]);
    }
}
