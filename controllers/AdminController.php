<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\AdminLoginForm;
use app\models\Game;
use app\models\GameMetric;
use app\models\MatchModel;
use app\models\Message;
use app\models\PlayerGame;
use app\models\Profile;
use app\models\User;
use Yii;
use yii\data\Pagination;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * Админ-панель (web-интерфейс, сессионная авторизация, только role='admin')
 */
class AdminController extends Controller
{
    public $layout = 'admin';

    private const SESSION_KEY = 'admin_user_id';

    /**
     * @return array
     */
    public function behaviors(): array
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                    'games-delete' => ['post'],
                    'metrics-delete' => ['post'],
                    'games-create' => ['get', 'post'],
                    'games-update' => ['get', 'post'],
                    'metrics-create' => ['get', 'post'],
                    'metrics-update' => ['get', 'post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function beforeAction($action)
    {
        // Админка — HTML, а не JSON API
        $this->response->format = Response::FORMAT_HTML;

        if (!in_array($action->id, ['login', 'logout'], true)) {
            $admin = $this->getAdmin();
            if ($admin === null) {
                return $this->redirect(['/admin/login']);
            }
            if ($admin->role !== 'admin') {
                throw new ForbiddenHttpException('Доступ запрещён');
            }
        }

        return parent::beforeAction($action);
    }

    /**
     * Текущий администратор из сессии
     */
    private function getAdmin(): User|null
    {
        $id = Yii::$app->session->get(self::SESSION_KEY);
        return $id === null ? null : User::findOne($id);
    }

    /**
     * Форма входа / вход администратора
     * GET|POST /admin/login
     */
    public function actionLogin()
    {
        if ($this->getAdmin() !== null && $this->getAdmin()->role === 'admin') {
            return $this->redirect(['/admin']);
        }

        $model = new AdminLoginForm();

        if ($model->load(Yii::$app->request->post()) && ($admin = $model->getAdmin()) !== null) {
            Yii::$app->session->set(self::SESSION_KEY, $admin->id);
            Yii::$app->session->setFlash('success', 'Вы вошли как администратор');
            return $this->redirect(['/admin']);
        }

        return $this->render('login', ['model' => $model]);
    }

    /**
     * Выход администратора
     * POST /admin/logout
     */
    public function actionLogout()
    {
        Yii::$app->session->remove(self::SESSION_KEY);
        return $this->redirect(['/admin/login']);
    }

    /**
     * Dashboard со счетчиками
     * GET /admin
     */
    public function actionIndex()
    {
        return $this->render('index', [
            'stats' => [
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
     * Список игр (поиск, пагинация)
     * GET /admin/games?q=&page=
     */
    public function actionGames()
    {
        $q = Yii::$app->request->get('q', '');

        $query = Game::find()->orderBy(['id' => SORT_ASC]);
        if ($q !== '') {
            $query->andWhere(['like', 'name', $q]);
        }

        $count = (clone $query)->count();
        $pagination = $this->getPagination($count);
        $games = $query->offset($pagination->offset)->limit($pagination->limit)->all();

        return $this->render('games', [
            'games' => $games,
            'pagination' => $pagination,
            'q' => $q,
        ]);
    }

    /**
     * Создание игры
     * GET|POST /admin/games/create
     */
    public function actionGamesCreate()
    {
        $game = new Game();

        if ($game->load(Yii::$app->request->post()) && $game->save()) {
            Yii::$app->session->setFlash('success', 'Игра создана');
            return $this->redirect(['/admin/games']);
        }

        return $this->render('game-form', ['game' => $game]);
    }

    /**
     * Редактирование игры
     * GET|POST /admin/games/update?game_id=
     */
    public function actionGamesUpdate()
    {
        $game = $this->findGame();

        if ($game->load(Yii::$app->request->post()) && $game->save()) {
            Yii::$app->session->setFlash('success', 'Игра обновлена');
            return $this->redirect(['/admin/games']);
        }

        return $this->render('game-form', ['game' => $game]);
    }

    /**
     * Удаление игры
     * POST /admin/games/delete (game_id)
     */
    public function actionGamesDelete()
    {
        $game = $this->findGame();

        if ($game->getPlayerGames()->exists() || $game->getMetrics()->exists()) {
            Yii::$app->session->setFlash('error', 'Нельзя удалить игру: есть привязанные пользователи или метрики');
            return $this->redirect(['/admin/games']);
        }

        $game->delete();
        Yii::$app->session->setFlash('success', 'Игра удалена');
        return $this->redirect(['/admin/games']);
    }

    // ==================== МЕТРИКИ ====================

    /**
     * Список метрик (фильтр по игре)
     * GET /admin/metrics?game_id=&page=
     */
    public function actionMetrics()
    {
        $gameId = (int) Yii::$app->request->get('game_id', 0);

        $query = GameMetric::find()->with('game')->orderBy(['game_id' => SORT_ASC, 'id' => SORT_ASC]);
        if ($gameId > 0) {
            $query->andWhere(['game_id' => $gameId]);
        }

        $count = (clone $query)->count();
        $pagination = $this->getPagination($count);
        $metrics = $query->offset($pagination->offset)->limit($pagination->limit)->all();

        return $this->render('metrics', [
            'metrics' => $metrics,
            'games' => Game::find()->orderBy(['name' => SORT_ASC])->all(),
            'gameId' => $gameId,
            'pagination' => $pagination,
        ]);
    }

    /**
     * Создание метрики
     * GET|POST /admin/metrics/create
     */
    public function actionMetricsCreate()
    {
        $metric = new GameMetric();
        $metric->game_id = (int) Yii::$app->request->get('game_id', 0) ?: null;

        if ($metric->load(Yii::$app->request->post()) && $metric->save()) {
            Yii::$app->session->setFlash('success', 'Метрика создана');
            return $this->redirect(['/admin/metrics', 'game_id' => $metric->game_id]);
        }

        return $this->render('metric-form', [
            'metric' => $metric,
            'games' => Game::find()->orderBy(['name' => SORT_ASC])->all(),
        ]);
    }

    /**
     * Редактирование метрики
     * GET|POST /admin/metrics/update?metric_id=
     */
    public function actionMetricsUpdate()
    {
        $metric = $this->findMetric();

        if ($metric->load(Yii::$app->request->post()) && $metric->save()) {
            Yii::$app->session->setFlash('success', 'Метрика обновлена');
            return $this->redirect(['/admin/metrics', 'game_id' => $metric->game_id]);
        }

        return $this->render('metric-form', [
            'metric' => $metric,
            'games' => Game::find()->orderBy(['name' => SORT_ASC])->all(),
        ]);
    }

    /**
     * Удаление метрики
     * POST /admin/metrics/delete (metric_id)
     */
    public function actionMetricsDelete()
    {
        $this->findMetric()->delete();
        Yii::$app->session->setFlash('success', 'Метрика удалена');
        return $this->redirect(['/admin/metrics']);
    }

    // ==================== ПОЛЬЗОВАТЕЛИ ====================

    /**
     * Список пользователей (поиск по email, пагинация)
     * GET /admin/users?q=&page=
     */
    public function actionUsers()
    {
        $q = Yii::$app->request->get('q', '');

        $query = User::find()->with('profile')->orderBy(['id' => SORT_ASC]);
        if ($q !== '') {
            $query->andWhere(['or', ['like', 'email', $q], ['like', 'id', $q]]);
        }

        $count = (clone $query)->count();
        $pagination = $this->getPagination($count);
        $users = $query->offset($pagination->offset)->limit($pagination->limit)->all();

        return $this->render('users', [
            'users' => $users,
            'pagination' => $pagination,
            'q' => $q,
        ]);
    }

    /**
     * Карточка пользователя (read-only)
     * GET /admin/users/view?user_id=
     */
    public function actionUsersView()
    {
        $user = User::findOne((int) Yii::$app->request->get('user_id'));
        if ($user === null) {
            throw new NotFoundHttpException('Пользователь не найден');
        }

        return $this->render('user-view', [
            'user' => $user,
            'profile' => $user->profile,
            'games' => $user->playerGames,
        ]);
    }

    // ==================== HELPERS ====================

    private function findGame(): Game
    {
        $game = Game::findOne((int) Yii::$app->request->get('game_id'));
        if ($game === null) {
            throw new NotFoundHttpException('Игра не найдена');
        }
        return $game;
    }

    private function findMetric(): GameMetric
    {
        $metric = GameMetric::findOne((int) Yii::$app->request->get('metric_id'));
        if ($metric === null) {
            throw new NotFoundHttpException('Метрика не найдена');
        }
        return $metric;
    }

    private function getPagination(int $totalCount): Pagination
    {
        $pagination = new Pagination(['totalCount' => $totalCount]);
        $pagination->pageSize = 20;
        return $pagination;
    }
}
