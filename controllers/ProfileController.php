<?php

namespace app\controllers;

use app\models\Profile;
use Yii;
use yii\filters\auth\HttpBearerAuth;
use yii\web\UploadedFile;

/**
 * Контроллер для управления профилем пользователя
 */
class ProfileController extends FunctionController
{
    /**
     * Настройка поведения контроллера (авторизация обязательна для всех методов)
     * @return array
     */
    public function behaviors()
    {
        $behaviors = parent::behaviors();
        // HttpBearerAuth для всех методов
        $behaviors['authenticator'] = [
            'class' => HttpBearerAuth::class,
        ];
        return $behaviors;
    }

    /**
     * Возвращает профиль пользователя, при отсутствии создает пустой
     * @param int $userId
     * @return Profile
     */
    private function getOrCreateProfile($userId)
    {
        $profile = Profile::findOne(['user_id' => $userId]);
        if ($profile === null) {
            $profile = new Profile();
            $profile->user_id = $userId;
            $profile->nickname = '';
            $profile->age = null;
            $profile->country = '';
            $profile->timezone = '';
            $profile->description = '';
            $profile->is_looking_for_team = true;
            $profile->save(false);
        }
        return $profile;
    }

    /**
     * Получение профиля текущего пользователя
     * GET /profile
     * @return \yii\web\Response
     */
    public function actionView()
    {
        $profile = $this->getOrCreateProfile(Yii::$app->user->getId());

        return $this->send(200, [
            'data' => $profile
        ]);
    }

    /**
     * Обновление профиля и/или загрузка аватара
     * POST /profile/update
     * Принимает application/json или multipart/form-data.
     * Поле `avatar` (файл jpg/jpeg/png до 2 МБ) — опционально.
     * `birth_year` — год рождения; `age` вычисляется на сервере.
     * @return \yii\web\Response
     */
    public function actionUpdate()
    {
        $userId = Yii::$app->user->getId();
        $profile = $this->getOrCreateProfile($userId);
        $user = \app\models\User::findOne($userId);
        if ($user === null) {
            return $this->send(404, [
                'error' => [
                    'code' => 404,
                    'message' => 'User not found'
                ]
            ]);
        }

        // Данные формы: JSON body или form-data (multipart)
        $data = Yii::$app->request->post();
        if (empty($data)) {
            $data = Yii::$app->request->bodyParams;
        }
        // Оставляем только реальные колонки (birth_year может отсутствовать до миграции)
        $data = array_intersect_key($data, array_flip(array_map(
            function ($attr) { return $attr; },
            array_filter($profile->attributes(), function ($a) use ($profile) {
                return $profile->hasAttribute($a);
            })
        )));
        $profile->load($data, '');
        $profile->user_id = $userId;

        // Возраст вычисляется из года рождения; для совместимости
        // поддерживается и прямой ввод age -> выводим birth_year
        if ($profile->hasAttribute('birth_year')) {
            if ($profile->birth_year !== null && $profile->birth_year !== '') {
                $profile->age = (int)date('Y') - (int)$profile->birth_year;
            } elseif ($profile->age !== null && $profile->age !== '') {
                $profile->birth_year = (int)date('Y') - (int)$profile->age;
            }
        }

        // Валидация текстовых полей и birth_year
        if (!$profile->validate()) {
            return $this->validation($profile);
        }

        $avatarError = $this->saveAvatar($user);
        if ($avatarError !== null) {
            return $avatarError;
        }

        if (!$profile->save()) {
            return $this->send(500, [
                'error' => [
                    'code' => 500,
                    'message' => 'Internal Server Error',
                    'errors' => ['profile' => ['Ошибка сохранения профиля']]
                ]
            ]);
        }

        return $this->send(200, [
            'data' => $profile
        ]);
    }

    /**
     * Сохраняет файл аватара из запроса (поле `avatar`, опционально)
     * @param \app\models\User $user
     * @return \yii\web\Response|null Ошибка-ответ или null при успехе/отсутствии файла
     */
    private function saveAvatar($user)
    {
        // Поле avatar[] или повторные avatar-поля приходят как массив — отклоняем
        $rawAvatar = $_FILES['avatar'] ?? null;
        if ($rawAvatar !== null && is_array($rawAvatar['name'] ?? null)) {
            return $this->send(422, [
                'error' => [
                    'code' => 422,
                    'message' => 'Validation error',
                    'errors' => ['avatar' => ['Можно загрузить только один файл аватара']]
                ]
            ]);
        }

        $file = UploadedFile::getInstanceByName('avatar');
        if ($file === null) {
            return null;
        }

        $allowedExtensions = ['jpg', 'jpeg', 'png'];
        $fileExtension = strtolower($file->extension);

        if (!in_array($fileExtension, $allowedExtensions)) {
            return $this->send(422, [
                'error' => [
                    'code' => 422,
                    'message' => 'Validation error',
                    'errors' => ['avatar' => ['Допустимые форматы: jpg, jpeg, png']]
                ]
            ]);
        }

        $maxSize = 2 * 1024 * 1024; // 2 МБ

        if ($file->size > $maxSize) {
            return $this->send(422, [
                'error' => [
                    'code' => 422,
                    'message' => 'Validation error',
                    'errors' => ['avatar' => ['Максимальный размер файла: 2 МБ']]
                ]
            ]);
        }

        // Хеширование имени файла
        $hash = hash('sha256', $file->baseName) . '.' . $file->extension;

        // Путь для сохранения (физически api/assets/upload, публичный URL /assets/upload/...)
        $uploadDir = Yii::getAlias('@webroot') . '/assets/upload/';
        $filePath = $uploadDir . $hash;

        // Создаем папку если нет
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        // Удаляем старый аватар если есть
        if ($user->avatar_path) {
            $oldFilePath = $uploadDir . basename($user->avatar_path);
            if (file_exists($oldFilePath)) {
                unlink($oldFilePath);
            }
        }

        // Сохраняем новый файл
        if (!$file->saveAs($filePath)) {
            return $this->send(500, [
                'error' => [
                    'code' => 500,
                    'message' => 'Internal Server Error',
                    'errors' => ['avatar' => ['Ошибка сохранения файла']]
                ]
            ]);
        }

        // Записываем путь в таблицу users (относительный путь)
        $user->avatar_path = '/assets/upload/' . $hash;
        $user->save(false);

        return null;
    }

    /**
     * Удаление профиля текущего пользователя
     * DELETE /profile
     * Удаляет запись profiles и физический файл аватара.
     * Аккаунт пользователя (users) сохраняется.
     * @return \yii\web\Response
     */
    public function actionDelete()
    {
        $userId = Yii::$app->user->getId();

        $profile = Profile::findOne(['user_id' => $userId]);
        if ($profile === null) {
            return $this->send(404, [
                'error' => [
                    'code' => 404,
                    'message' => 'Profile not found'
                ]
            ]);
        }

        // Удаляем файл аватара с диска
        $user = \app\models\User::findOne($userId);
        if ($user !== null && $user->avatar_path) {
            $uploadDir = Yii::getAlias('@webroot') . '/assets/upload/';
            $oldFilePath = $uploadDir . basename($user->avatar_path);
            if (file_exists($oldFilePath)) {
                unlink($oldFilePath);
            }
            $user->avatar_path = null;
            $user->save(false);
        }

        $profile->delete();

        return $this->send(204, null);
    }
}
