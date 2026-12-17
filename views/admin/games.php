<?php

/** @var yii\web\View $this */
/** @var app\models\Game[] $games */
/** @var yii\data\Pagination $pagination */
/** @var string $q */

use yii\bootstrap5\Html;
use yii\widgets\LinkPager;

$this->title = 'Игры';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0"><?= Html::encode($this->title) ?></h1>
    <?= Html::a('Создать игру', ['/admin/games/create'], ['class' => 'btn btn-primary btn-sm']) ?>
</div>

<?= Html::beginForm(['/admin/games'], 'get', ['class' => 'row g-2 mb-3']) ?>
    <div class="col-auto">
        <?= Html::textInput('q', $q, ['class' => 'form-control', 'placeholder' => 'Поиск по названию']) ?>
    </div>
    <div class="col-auto">
        <?= Html::submitButton('Найти', ['class' => 'btn btn-outline-secondary']) ?>
    </div>
<?= Html::endForm() ?>

<div class="table-responsive">
    <table class="table table-striped table-hover align-middle">
        <thead>
            <tr>
                <th>ID</th>
                <th>Название</th>
                <th>Метрик</th>
                <th>Создана</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($games as $game): ?>
            <tr>
                <td><?= (int) $game->id ?></td>
                <td><?= Html::encode($game->name) ?></td>
                <td><?= (int) $game->getMetrics()->count() ?></td>
                <td><?= Html::encode($game->created_at) ?></td>
                <td class="text-nowrap">
                    <?= Html::a('Изменить', ['/admin/games/update', 'game_id' => $game->id], ['class' => 'btn btn-sm btn-outline-primary']) ?>
                    <?= Html::a('Метрики', ['/admin/metrics', 'game_id' => $game->id], ['class' => 'btn btn-sm btn-outline-secondary']) ?>
                    <?= Html::beginForm(['/admin/games/delete'], 'post', ['class' => 'd-inline']) ?>
                        <?= Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->csrfToken) ?>
                        <?= Html::hiddenInput('game_id', $game->id) ?>
                        <?= Html::submitButton('Удалить', [
                            'class' => 'btn btn-sm btn-outline-danger',
                            'data' => ['confirm' => 'Удалить игру «' . $game->name . '»?'],
                        ]) ?>
                    <?= Html::endForm() ?>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($games)): ?>
            <tr><td colspan="5" class="text-center text-body-secondary">Игры не найдены</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<?= LinkPager::widget(['pagination' => $pagination]) ?>
