<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var string $name */
/** @var string $message */
/** @var Exception $exception */

use yii\helpers\Html;
use yii\web\HttpException;

$this->title = $name;
$statusCode = $exception instanceof HttpException ? $exception->statusCode : 500;

$titles = [
    400 => 'Некорректный запрос',
    403 => 'Доступ запрещён',
    404 => 'Страница не найдена',
    500 => 'Внутренняя ошибка сервера',
];
$descriptions = [
    400 => 'Сервер не смог обработать запрос.',
    403 => 'У вас нет прав для доступа к этой странице.',
    404 => 'Запрашиваемая страница не существует или была перемещена.',
    500 => 'Произошла непредвиденная ошибка. Мы уже работаем над её устранением.',
];

$errorTitle = $titles[$statusCode] ?? $name;
$errorText = $descriptions[$statusCode] ?? $message;
?>
<div class="site-error d-flex align-items-center justify-content-center text-center">
    <div class="site-error-content mx-auto">
        <h1 class="display-1 fw-bold text-body-secondary mb-0"><?= Html::encode($statusCode) ?></h1>

        <h2 class="display-6 fw-semibold mb-3"><?= Html::encode($errorTitle) ?></h2>

        <p class="text-body-secondary mb-4">
            <?= Html::encode($errorText) ?><br>
            Если вы считаете, что это ошибка сервера — попробуйте обновить страницу позже.
        </p>

        <?= Html::a(
            'На главную',
            Yii::$app->homeUrl,
            ['class' => 'btn btn-outline-primary btn-lg'],
        ) ?>
    </div>
</div>
