<?php

declare(strict_types=1);

namespace app\commands;

use app\models\User;
use yii\console\Controller;
use yii\console\ExitCode;

/**
 * Управление администраторами через консоль
 *
 * ./yii admin/promote <email>  — назначить пользователя администратором
 */
class AdminController extends Controller
{
    /**
     * Назначает роль admin пользователю по email
     * @param string $email
     * @return int
     */
    public function actionPromote(string $email): int
    {
        $user = User::findOne(['email' => $email]);
        if ($user === null) {
            $this->stderr("Пользователь с email '{$email}' не найден\n");
            return ExitCode::DATAERR;
        }

        if ($user->role === 'admin') {
            $this->stdout("Пользователь {$email} уже является администратором\n");
            return ExitCode::OK;
        }

        $user->role = 'admin';
        if (!$user->save(false, ['role'])) {
            $this->stderr("Не удалось сохранить пользователя\n");
            return ExitCode::SOFTWARE;
        }

        $this->stdout("Пользователь {$email} (id={$user->id}) теперь администратор\n");
        return ExitCode::OK;
    }

    /**
     * Снимает роль admin (отладка)
     * @param string $email
     * @return int
     */
    public function actionDemote(string $email): int
    {
        $user = User::findOne(['email' => $email]);
        if ($user === null) {
            $this->stderr("Пользователь с email '{$email}' не найден\n");
            return ExitCode::DATAERR;
        }

        $user->role = 'player';
        if (!$user->save(false, ['role'])) {
            $this->stderr("Не удалось сохранить пользователя\n");
            return ExitCode::SOFTWARE;
        }

        $this->stdout("Роль администратора снята у {$email}\n");
        return ExitCode::OK;
    }
}
