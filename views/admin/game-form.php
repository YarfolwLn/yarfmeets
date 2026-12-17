<?php

/** @var yii\web\View $this */
/** @var app\models\Game $game */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = $game->isNewRecord ? 'Новая игра' : 'Редактирование игры';
$this->params['breadcrumbs'][] = ['label' => 'Игры', 'url' => ['/admin/games']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h1 class="h5 mb-4"><?= Html::encode($this->title) ?></h1>

                <?php $form = ActiveForm::begin(); ?>

                <?= $form->field($game, 'name')->textInput(['maxlength' => 100]) ?>

                <div class="d-flex gap-2">
                    <?= Html::submitButton('Сохранить', ['class' => 'btn btn-primary']) ?>
                    <?= Html::a('Отмена', ['/admin/games'], ['class' => 'btn btn-outline-secondary']) ?>
                </div>

                <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>
</div>
