<?php
// ВРЕМЕННЫЙ диагностический файл — удалить после отладки!

require __DIR__ . '/../env.php';
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../vendor/yiisoft/yii2/Yii.php';

defined('YII_DEBUG') or define('YII_DEBUG', true);
defined('YII_ENV') or define('YII_ENV', 'dev');

$config = require __DIR__ . '/../config/web.php';
new yii\web\Application($config);

header('Content-Type: text/plain; charset=utf-8');

$rc = new ReflectionClass('app\models\Profile');
$file = $rc->getFileName();
echo "Profile class file: " . $file . "\n";
echo "mtime: " . date('c', filemtime($file)) . "\n";

$content = @file_get_contents($file);
echo "Has getAvatarPath: " . (strpos($content, 'getAvatarPath') !== false ? 'YES' : 'NO') . "\n";
echo "Has attributes(): " . (preg_match('/function\s+attributes\s*\(/', $content) ? 'YES' : 'NO') . "\n";
echo "Has fields(): " . (strpos($content, 'function fields') !== false ? 'YES' : 'NO') . "\n";

$profile = app\models\Profile::findOne(3);
echo "method_exists getAvatarPath: " . var_export(method_exists($profile, 'getAvatarPath'), true) . "\n";
echo "method_exists getavatar_path: " . var_export(method_exists($profile, 'getavatar_path'), true) . "\n";
echo "canGetProperty avatar_path: " . var_export($profile->canGetProperty('avatar_path'), true) . "\n";

// Покажем все public-методы модели, содержащие Avatar/avatar
$methods = get_class_methods($profile);
echo "Avatar-related methods: " . json_encode(array_values(array_filter($methods, function ($m) {
    return stripos($m, 'avatar') !== false;
}))) . "\n";
