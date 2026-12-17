<?php

/** @var yii\web\View $this */
/** @var array $stats */

use yii\bootstrap5\Html;

$this->title = 'Dashboard';
?>
<h1 class="h3 mb-4"><?= Html::encode($this->title) ?></h1>

<div class="row g-3">
    <?php
    $cards = [
        'Пользователи' => $stats['users'],
        'Профили' => $stats['profiles'],
        'Игры' => $stats['games'],
        'Метрики' => $stats['metrics'],
        'Привязки игр' => $stats['player_games'],
        'Мэтчи' => $stats['matches'],
        'Сообщения' => $stats['messages'],
    ];
    foreach ($cards as $label => $value): ?>
        <div class="col-md-3 col-sm-6">
            <div class="card text-center">
                <div class="card-body">
                    <div class="display-6"><?= (int) $value ?></div>
                    <div class="text-body-secondary"><?= Html::encode($label) ?></div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
