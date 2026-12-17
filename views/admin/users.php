<?php

/** @var yii\web\View $this */
/** @var app\models\User[] $users */
/** @var yii\data\Pagination $pagination */
/** @var string $q */

use yii\bootstrap5\Html;
use yii\widgets\LinkPager;

$this->title = 'Пользователи';
$this->params['breadcrumbs'][] = $this->title;
?>
<h1 class="h4 mb-3"><?= Html::encode($this->title) ?></h1>

<?= Html::beginForm(['/admin/users'], 'get', ['class' => 'row g-2 mb-3']) ?>
    <div class="col-auto">
        <?= Html::textInput('q', $q, ['class' => 'form-control', 'placeholder' => 'Email или ID']) ?>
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
                <th>Email</th>
                <th>Никнейм</th>
                <th>Роль</th>
                <th>Игрок с</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($users as $user): ?>
            <tr>
                <td><?= (int) $user->id ?></td>
                <td><?= Html::encode($user->email) ?></td>
                <td><?= Html::encode($user->profile->nickname ?? '—') ?></td>
                <td>
                    <span class="badge <?= $user->role === 'admin' ? 'bg-danger' : 'bg-secondary' ?>">
                        <?= Html::encode($user->role) ?>
                    </span>
                </td>
                <td><?= Html::encode($user->created_at) ?></td>
                <td>
                    <?= Html::a('Карточка', ['/admin/users/view', 'user_id' => $user->id], ['class' => 'btn btn-sm btn-outline-primary']) ?>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($users)): ?>
            <tr><td colspan="6" class="text-center text-body-secondary">Пользователи не найдены</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<?= LinkPager::widget(['pagination' => $pagination]) ?>
