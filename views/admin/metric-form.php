<?php

/** @var yii\web\View $this */
/** @var app\models\GameMetric $metric */
/** @var app\models\Game[] $games */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\helpers\ArrayHelper;

$this->title = $metric->isNewRecord ? 'Новая метрика' : 'Редактирование метрики';
$this->params['breadcrumbs'][] = ['label' => 'Метрики', 'url' => ['/admin/metrics']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h1 class="h5 mb-4"><?= Html::encode($this->title) ?></h1>

                <?php $form = ActiveForm::begin(); ?>

                <?= $form->field($metric, 'game_id')->dropDownList(
                    ArrayHelper::map($games, 'id', 'name'),
                    ['prompt' => '— выберите игру —'],
                ) ?>
                <?= $form->field($metric, 'metric_name')->textInput(['maxlength' => 100]) ?>

                <div class="d-flex gap-2">
                    <?= Html::submitButton('Сохранить', ['class' => 'btn btn-primary']) ?>
                    <?= Html::a('Отмена', ['/admin/metrics'], ['class' => 'btn btn-outline-secondary']) ?>
                </div>

                <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>
</div>
