<?php

namespace app\components;

use app\models\ExternalApiCache;
use Yii;
use yii\base\Component;

/**
 * Клиент для PUBG API с кэшированием.
 * HTTP-запросы выполняются через cURL (расширение php-curl).
 */
class PubgApiClient extends Component
{
    /**
     * Базовый URL PUBG API (платформа steam)
     */
    const BASE_URL = 'https://api.pubg.com/shards/steam';

    /**
     * Время жизни кэша (в секундах) - 1 час
     */
    const CACHE_TTL = 3600;

    /**
     * Получить статистику игрока по никнейму.
     * Два запроса к PUBG API: поиск account ID, затем lifetime-статистика.
     *
     * @param string $nickname Никнейм игрока (регистрозависим)
     * @return array|false|null
     *   array — ['account_id','name','summary','modes'] при успехе;
     *   false — игрок не найден (404);
     *   null  — ошибка/недоступность API.
     */
    public function getPlayerStats($nickname)
    {
        $cacheKey = 'pubg_stats_' . md5($nickname);

        // Проверяем кэш
        $cached = ExternalApiCache::findOne(['cache_key' => $cacheKey]);
        if ($cached !== null && $cached->isValid()) {
            return json_decode($cached->response_data, true);
        }

        // Шаг 1: поиск игрока по никнейму
        $player = $this->findPlayer($nickname);
        if ($player === false) {
            return false;
        }
        if ($player === null) {
            return null;
        }

        // Шаг 2: lifetime-статистика по всем игровым режимам
        $season = $this->getLifetimeStats($player['id']);
        if ($season === null) {
            return null;
        }

        $modes = $season['gameModeStats'] ?? [];
        if (!is_array($modes)) {
            $modes = [];
        }

        $result = [
            'account_id' => $player['id'],
            'name' => $player['name'],
            'summary' => $this->aggregateStats($modes),
            'modes' => $modes,
        ];

        // Сохраняем в кэш
        $this->saveToCache($cacheKey, json_encode($result));

        return $result;
    }

    /**
     * Поиск игрока по никнейму
     * GET /players?filter[playerNames]=...
     * @param string $nickname
     * @return array|false|null ['id','name'] | false (не найден) | null (ошибка API)
     */
    private function findPlayer($nickname)
    {
        $resp = $this->apiGet(self::BASE_URL . '/players?' . http_build_query([
            'filter[playerNames]' => $nickname,
        ]));

        if ($resp === null) {
            return null;
        }
        if ($resp['status'] === 404) {
            return false;
        }
        if ($resp['status'] < 200 || $resp['status'] >= 300) {
            Yii::error('PUBG API request failed: ' . $resp['status']);
            return null;
        }

        $data = $resp['body']['data'][0] ?? null;
        if (!is_array($data) || empty($data['id'])) {
            return false;
        }

        return [
            'id' => $data['id'],
            'name' => $data['attributes']['name'] ?? $nickname,
        ];
    }

    /**
     * Lifetime-статистика игрока (все режимы одним запросом)
     * GET /players/{accountId}/seasons/lifetime
     * @param string $accountId
     * @return array|null Атрибуты playerSeason | null при ошибке API
     */
    private function getLifetimeStats($accountId)
    {
        $resp = $this->apiGet(self::BASE_URL . '/players/' . urlencode($accountId) . '/seasons/lifetime');

        if ($resp === null) {
            return null;
        }
        if ($resp['status'] === 404) {
            // Игрок есть, но статистики нет — считаем нулевой
            return ['gameModeStats' => []];
        }
        if ($resp['status'] < 200 || $resp['status'] >= 300) {
            Yii::error('PUBG API request failed: ' . $resp['status']);
            return null;
        }

        return $resp['body']['data']['attributes'] ?? null;
    }

    /**
     * Агрегация статистики по всем игровым режимам
     * @param array $modes gameModeStats из ответа API
     * @return array summary: rounds_played, wins, kills, top10s, win_rate, kills_per_round
     */
    private function aggregateStats(array $modes)
    {
        // Поля API в camelCase: roundsPlayed, wins, kills, top10s
        $totals = ['roundsPlayed' => 0, 'wins' => 0, 'kills' => 0, 'top10s' => 0];

        foreach ($modes as $stats) {
            if (!is_array($stats)) {
                continue;
            }
            foreach (array_keys($totals) as $key) {
                $totals[$key] += (int) ($stats[$key] ?? 0);
            }
        }

        $rounds = $totals['roundsPlayed'];

        return [
            'rounds_played' => $rounds,
            'wins' => $totals['wins'],
            'kills' => $totals['kills'],
            'top10s' => $totals['top10s'],
            'win_rate' => $rounds > 0 ? round($totals['wins'] / $rounds * 100, 1) : 0,
            'kills_per_round' => $rounds > 0 ? round($totals['kills'] / $rounds, 2) : 0,
        ];
    }

    /**
     * Выполнить GET-запрос к PUBG API через cURL
     * @param string $url Полный URL
     * @return array|null ['status' => int, 'body' => array|null] | null при ошибке транспорта
     */
    private function apiGet($url)
    {
        $apiKey = Yii::$app->params['pubgApiKey'] ?? null;
        if ($apiKey === null) {
            Yii::error('PUBG API key not configured');
            return null;
        }

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 15,
            CURLOPT_HTTPHEADER => [
                'Accept: application/vnd.api+json',
                'Authorization: Bearer ' . $apiKey,
            ],
        ]);
        $content = curl_exec($ch);
        $statusCode = curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($content === false || $curlError !== '') {
            Yii::error('PUBG API curl error: ' . $curlError);
            return null;
        }

        return [
            'status' => $statusCode,
            'body' => json_decode($content, true),
        ];
    }

    /**
     * Сохранить данные в кэш
     * @param string $key Ключ кэша
     * @param string $data Данные для сохранения
     */
    private function saveToCache($key, $data)
    {
        $cache = ExternalApiCache::findOne(['cache_key' => $key]);

        if ($cache === null) {
            $cache = new ExternalApiCache();
            $cache->cache_key = $key;
        }

        $cache->response_data = $data;
        $cache->expires_at = date('Y-m-d H:i:s', time() + self::CACHE_TTL);
        $cache->save();
    }

    /**
     * Рассчитать Elo на основе kills_per_round и win_rate
     * @param float $killsPerRound Убийства за раунд
     * @param float $winRate Win Rate в процентах
     * @return int Elo рейтинг (0-3000)
     */
    public function calculateElo($killsPerRound, $winRate)
    {
        // Базовый рейтинг 1000
        $elo = 1000;

        // kills_per_round contribution: max +1000 (при KPR = 5.0+)
        $kprContribution = min($killsPerRound * 200, 1000);

        // Win Rate contribution: max +1000 (при Win Rate = 50%+)
        $winRateContribution = min($winRate * 20, 1000);

        $elo += $kprContribution + $winRateContribution;

        // Ограничиваем диапазон 0-3000
        return max(0, min(3000, (int) round($elo)));
    }
}
