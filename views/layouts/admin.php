<?php

/** @var yii\web\View $this */
/** @var string $content */

use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;

$this->render('_head');
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" data-bs-theme="light">
<head>
    <?php $this->head() ?>
    <title><?= Html::encode($this->title) ?> — YarfMeets Admin</title>
</head>
<body>
<?php $this->beginBody() ?>

<?php
$adminEmail = Yii::$app->session->get('admin_user_id')
    ? (\app\models\User::findOne(Yii::$app->session->get('admin_user_id'))?->email ?? '')
    : '';

NavBar::begin([
    'brandLabel' => 'YarfMeets Admin',
    'brandUrl' => ['/admin'],
    'options' => ['class' => 'navbar-expand-md navbar-dark bg-dark'],
]);
echo Nav::widget([
    'options' => ['class' => 'navbar-nav me-auto'],
    'items' => [
        ['label' => 'Dashboard', 'url' => ['/admin']],
        ['label' => 'Игры', 'url' => ['/admin/games']],
        ['label' => 'Метрики', 'url' => ['/admin/metrics']],
        ['label' => 'Пользователи', 'url' => ['/admin/users']],
    ],
]);
if ($adminEmail !== '') {
    echo '<span class="navbar-text text-light me-3">' . Html::encode($adminEmail) . '</span>';
}
echo Html::beginForm(['/admin/logout'], 'post', ['class' => 'd-inline'])
    . Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->csrfToken)
    . Html::submitButton('Выход', ['class' => 'btn btn-outline-light btn-sm'])
    . Html::endForm();
NavBar::end();
?>

<main class="container py-4">
    <?= \app\widgets\Alert::widget() ?>
    <?= $content ?>
</main>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
