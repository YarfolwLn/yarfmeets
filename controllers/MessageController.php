<?php

namespace app\controllers;

use app\models\MatchModel;
use app\models\Message;
use Yii;
use yii\filters\auth\HttpBearerAuth;

/**
 * Контроллер чата в мэтчах.
 * Доступ только участникам мэтча (user1_id / user2_id).
 */
class MessageController extends FunctionController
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
            'read' => ['POST', 'OPTIONS'],
        ];
    }

    /**
     * История сообщений мэтча с пагинацией
     * GET /matches/{id}/messages?page=1&per_page=20
     * @param int $id ID мэтча
     * @return \yii\web\Response
     */
    public function actionIndex($id)
    {
        $match = $this->findParticipantMatch((int) $id);
        if ($match instanceof \yii\web\Response) {
            return $match;
        }

        $page = max(1, (int) Yii::$app->request->get('page', 1));
        $perPage = (int) Yii::$app->request->get('per_page', 20);
        $perPage = min(100, max(1, $perPage));

        $query = Message::find()->where(['match_id' => $match->id]);
        $total = (int) $query->count();

        $messages = $query
            ->orderBy(['created_at' => SORT_ASC, 'id' => SORT_ASC])
            ->offset(($page - 1) * $perPage)
            ->limit($perPage)
            ->all();

        $data = [];
        foreach ($messages as $message) {
            $data[] = $this->format($message);
        }

        return $this->send(200, [
            'data' => $data,
            'pagination' => [
                'page' => $page,
                'per_page' => $perPage,
                'total' => $total,
            ],
        ]);
    }

    /**
     * Отправка сообщения в мэтч
     * POST /matches/{id}/messages
     * Body: {"text": "Привет!"}
     * @param int $id ID мэтча
     * @return \yii\web\Response
     */
    public function actionCreate($id)
    {
        $match = $this->findParticipantMatch((int) $id);
        if ($match instanceof \yii\web\Response) {
            return $match;
        }

        $text = Yii::$app->request->getBodyParam('text');

        $message = new Message();
        $message->match_id = $match->id;
        $message->user_id = Yii::$app->user->id;
        $message->text = $text;

        if (!$message->validate()) {
            return $this->validation($message);
        }

        $message->save(false);

        return $this->send(201, [
            'data' => $this->format($message),
        ]);
    }

    /**
     * Пометка входящих сообщений мэтча прочитанными
     * POST /matches/{id}/messages/read
     * @param int $id ID мэтча
     * @return \yii\web\Response
     */
    public function actionRead($id)
    {
        $match = $this->findParticipantMatch((int) $id);
        if ($match instanceof \yii\web\Response) {
            return $match;
        }

        $updated = Message::updateAll(
            ['read_at' => date('Y-m-d H:i:s')],
            [
                'and',
                ['match_id' => $match->id],
                ['!=', 'user_id', Yii::$app->user->id],
                ['read_at' => null],
            ]
        );

        return $this->send(200, [
            'data' => ['updated' => (int) $updated],
        ]);
    }

    /**
     * Поиск мэтча с проверкой участия текущего пользователя.
     * Возвращает MatchModel либо готовый Response с ошибкой 403/404.
     * @param int $matchId
     * @return MatchModel|\yii\web\Response
     */
    private function findParticipantMatch($matchId)
    {
        $match = MatchModel::findOne($matchId);
        if ($match === null) {
            return $this->send(404, [
                'error' => [
                    'code' => 404,
                    'message' => 'Match not found',
                ],
            ]);
        }

        $userId = Yii::$app->user->id;
        if ($match->user1_id != $userId && $match->user2_id != $userId) {
            return $this->send(403, [
                'error' => [
                    'code' => 403,
                    'message' => 'Forbidden',
                ],
            ]);
        }

        return $match;
    }

    /**
     * Форматирование сообщения для ответа API
     * @param Message $message
     * @return array
     */
    private function format(Message $message)
    {
        return [
            'id' => (int) $message->id,
            'match_id' => (int) $message->match_id,
            'user_id' => (int) $message->user_id,
            'text' => $message->text,
            'read_at' => $message->read_at,
            'created_at' => $message->created_at,
        ];
    }
}
