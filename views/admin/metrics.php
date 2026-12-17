<?php

/** @var yii\web\View $this */
/** @var app\models\GameMetric[] $metrics */
/** @var app\models\Game[] $games */
/** @var int $gameId */
/** @var yii\data\Pagination $pagination */

use yii\bootstrap5\Html;
use yii\widgets\LinkPager;

$this->title = 'Метрики';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0"><?= Html::encode($this->title) ?></h1>
    <?= Html::a('Создать метрику', ['/admin/metrics/create', 'game_id' => $gameId ?: null], ['class' => 'btn btn-primary btn-sm']) ?>
</div>

<?= Html::beginForm(['/admin/metrics'], 'get', ['class' => 'row g-2 mb-3']) ?>
    <div class="col-auto">
        <?= Html::dropDownList('game_id', $gameId, \yii\helpers\ArrayHelper::map($games, 'id', 'name'), [
            'class' => 'form-select',
            'prompt' => 'Все игры',
        ]) ?>
    </div>
    <div class="col-auto">
        <?= Html::submitButton('Фильтр', ['class' => 'btn btn-outline-secondary']) ?>
    </div>
<?= Html::endForm() ?>

<div class="table-responsive">
    <table class="table table-striped table-hover align-middle">
        <thead>
            <tr>
                <th>ID</th>
                <th>Игра</th>
                <th>Метрика</th>
                <th>Создана</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($metrics as $metric): ?>
            <tr>
                <td><?= (int) $metric->id ?></td>
                <td><?= Html::encode($metric->game->name ?? ('#' . $metric->game_id)) ?></td>
                <td><?= Html::encode($metric->metric_name) ?></td>
                <td><?= Html::encode($metric->created_at) ?></td>
                <td class="text-nowrap">
                    <?= Html::a('Изменить', ['/admin/metrics/update', 'metric_id' => $metric->id], ['class' => 'btn btn-sm btn-outline-primary']) ?>
                    <?= Html::beginForm(['/admin/metrics/delete'], 'post', ['class' => 'd-inline']) ?>
                        <?= Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->csrfToken) ?>
                        <?= Html::hiddenInput('metric_id', $metric->id) ?>
                        <?= Html::submitButton('Удалить', ['class' => 'btn btn-sm btn-outline-danger']) ?>
                    <?= Html::endForm() ?>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($metrics)): ?>
            <tr><td colspan="5" class="text-center text-body-secondary">Метрики не найдены</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<?= LinkPager::widget(['pagination' => $pagination]) ?>
