<?php

/** @var yii\web\View $this */
/** @var app\models\User $user */
/** @var app\models\Profile|null $profile */
/** @var app\models\PlayerGame[] $games */

use yii\bootstrap5\Html;

$this->title = 'Пользователь #' . $user->id;
$this->params['breadcrumbs'][] = ['label' => 'Пользователи', 'url' => ['/admin/users']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h4 mb-0"><?= Html::encode($this->title) ?></h1>
    <?= Html::a('Назад', ['/admin/users'], ['class' => 'btn btn-outline-secondary btn-sm']) ?>
</div>

<div class="row g-4">
    <div class="col-md-5">
        <div class="card">
            <div class="card-header">Пользователь</div>
            <table class="table mb-0">
                <tr><th style="width:40%">ID</th><td><?= (int) $user->id ?></td></tr>
                <tr><th>Email</th><td><?= Html::encode($user->email) ?></td></tr>
                <tr><th>Роль</th><td><?= Html::encode($user->role) ?></td></tr>
                <tr><th>Аватар</th><td><?= Html::encode($user->avatar_path ?? '—') ?></td></tr>
                <tr><th>Создан</th><td><?= Html::encode($user->created_at) ?></td></tr>
                <tr><th>Токен</th><td><?= $user->token ? 'установлен' : 'нет' ?></td></tr>
            </table>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card mb-4">
            <div class="card-header">Профиль</div>
            <?php if ($profile === null): ?>
                <div class="card-body text-body-secondary">Профиль не создан</div>
            <?php else: ?>
                <table class="table mb-0">
                    <tr><th style="width:40%">Никнейм</th><td><?= Html::encode($profile->nickname ?? '—') ?></td></tr>
                    <tr><th>Возраст</th><td><?= Html::encode($profile->age ?? '—') ?></td></tr>
                    <tr><th>Страна</th><td><?= Html::encode($profile->country ?? '—') ?></td></tr>
                    <tr><th>Часовой пояс</th><td><?= Html::encode($profile->timezone ?? '—') ?></td></tr>
                    <tr><th>Ищет команду</th><td><?= $profile->is_looking_for_team ? 'Да' : 'Нет' ?></td></tr>
                    <tr><th>Описание</th><td><?= Html::encode($profile->description ?? '—') ?></td></tr>
                </table>
            <?php endif; ?>
        </div>

        <div class="card">
            <div class="card-header">Привязанные игры</div>
            <?php if (empty($games)): ?>
                <div class="card-body text-body-secondary">Игры не привязаны</div>
            <?php else: ?>
                <table class="table mb-0">
                    <thead><tr><th>Игра</th><th>Ранг</th><th>Elo</th><th>Платформа</th></tr></thead>
                    <tbody>
                    <?php foreach ($games as $pg): ?>
                        <tr>
                            <td><?= Html::encode($pg->game->name ?? ('#' . $pg->game_id)) ?></td>
                            <td><?= Html::encode($pg->rank ?? '—') ?></td>
                            <td><?= (int) $pg->elo ?></td>
                            <td><?= Html::encode($pg->platform) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</div>
