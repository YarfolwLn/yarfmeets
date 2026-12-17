<?php

namespace app\controllers;

use app\models\User;
use Yii;
use yii\filters\auth\HttpBearerAuth;

/**
 * Контроллер для управления пользователями (регистрация, авторизация)
 */
class UserController extends FunctionController
{
    /**
     * Настройка поведения контроллера (авторизация)
     * @return array
     */
    public function behaviors()
    {
        $behaviors = parent::behaviors();
        // HttpBearerAuth для методов, требующих авторизации
        $behaviors['authenticator'] = [
            'class' => HttpBearerAuth::class,
            'only' => ['logout'], // Только logout требует авторизации
        ];
        return $behaviors;
    }

    /**
     * Регистрация нового пользователя
     * POST /register
     * @return \yii\web\Response
     */
    public function actionRegister()
    {
        $data = Yii::$app->request->post();
        
        $user = new User();
        $user->load($data, '');
        
        // Валидация
        if (!$user->validate()) {
            return $this->validation($user);
        }
        
        // Хеширование пароля
        $user->password_hash = Yii::$app->getSecurity()->generatePasswordHash($user->password);
        unset($user->password); // Удаляем plain password
        
        // Установка роли по умолчанию
        $user->role = 'player';
        
        // Сохранение
        try {
            $user->save();
        } catch (\Exception $e) {
            error_log('Save error: ' . $e->getMessage());
            return $this->send(500, [
                'error' => [
                    'code' => 500,
                    'message' => 'Database error',
                    'details' => $e->getMessage()
                ]
            ]);
        }
        
        return $this->send(201, null);
    }

    /**
     * Авторизация пользователя
     * POST /login
     * @return \yii\web\Response
     */
    public function actionLogin()
    {
        $data = Yii::$app->request->post();
        
        // Не раскрываем, существует ли email: всегда общий ответ 401
        $user = User::find()->where(['email' => $data['email'] ?? null])->one();
        $passwordOk = $user !== null
            && Yii::$app->getSecurity()->validatePassword($data['password'] ?? '', $user->password_hash);

        if (!$passwordOk) {
            return $this->send(401, [
                'error' => [
                    'code' => 401,
                    'message' => 'Unauthorized',
                    'errors' => ['credentials' => ['Неверный email или пароль']]
                ]
            ]);
        }
        
        // Генерация токена со сроком жизни 60 дней.
        // Срок хранится в самом токене в виде "<random>.<expires_at>",
        // чтобы не добавлять колонку в таблицу users.
        $token = Yii::$app->getSecurity()->generateRandomString() . '.' . (time() + 60 * 24 * 3600);
        $user->token = $token;
        $user->save(false); // Сохраняем без валидации
        
        return $this->send(200, [
            'data' => [
                'token' => $token
            ]
        ]);
    }

    /**
     * Выход из системы (удаление токена)
     * POST /logout (требует авторизации)
     * @return \yii\web\Response
     */
    public function actionLogout()
    {
        $identity = Yii::$app->user->identity;
        
        if ($identity) {
            // Получаем модель пользователя из БД
            $user = User::findOne($identity->getId());
            if ($user) {
                $user->token = null;
                $user->save(false);
            }
        }
        
        return $this->send(204, null);
    }
}
