-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Хост: localhost:3306
-- Время создания: Дек 10 2026 г., 14:14
-- Версия сервера: 11.8.9-MariaDB-ubu2604
-- Версия PHP: 8.5.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `faerberg_yarfmeets`
--

-- --------------------------------------------------------

--
-- Структура таблицы `external_api_cache`
--

CREATE TABLE `external_api_cache` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cache_key` varchar(255) DEFAULT NULL,
  `response_data` text DEFAULT NULL,
  `expires_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Дамп данных таблицы `external_api_cache`
--

INSERT INTO `external_api_cache` (`id`, `cache_key`, `response_data`, `expires_at`, `created_at`) VALUES
(1, 'pubg_player_a186c03e6b378a3fa225a869fbf3eaa3', '{\"data\":[{\"type\":\"player\",\"id\":\"account.e53f7a15ea0d43d594e5a2ee20897785\",\"attributes\":{\"banType\":\"Innocent\",\"clanId\":\"\",\"name\":\"Yarfol\",\"stats\":null,\"titleId\":\"pubg\",\"shardId\":\"steam\",\"patchVersion\":\"\"},\"relationships\":{\"assets\":{\"data\":[]},\"matches\":{\"data\":[]}},\"links\":{\"self\":\"https://api.pubg.com/shards/steam/players/account.e53f7a15ea0d43d594e5a2ee20897785\",\"schema\":\"\"}}],\"links\":{\"self\":\"https://api.pubg.com/shards/steam/players?filter[playerNames]=Yarfol\"},\"meta\":{}}', '2026-11-18 07:51:24', '2026-11-12 19:04:58'),
(2, 'pubg_player_8d758806310d9544d0ca3dfcd8f3b1d9', '{\"data\":[{\"type\":\"player\",\"id\":\"account.db55caa881ec4056816696f12f2b676a\",\"attributes\":{\"titleId\":\"pubg\",\"shardId\":\"steam\",\"patchVersion\":\"\",\"banType\":\"Innocent\",\"clanId\":\"clan.81ada5a597b146618594dab63234d37f\",\"name\":\"xmpl\",\"stats\":null},\"relationships\":{\"matches\":{\"data\":[{\"type\":\"match\",\"id\":\"de5439f8-59c6-4c93-86e2-af77f793f837\"},{\"type\":\"match\",\"id\":\"04a1a4d4-809d-422b-9d8e-4f4f1e457901\"},{\"type\":\"match\",\"id\":\"cbad52aa-105a-4f94-b783-15ee4d4cbdb5\"},{\"type\":\"match\",\"id\":\"9b982f79-ed28-421f-8a65-f6617dea4a40\"},{\"type\":\"match\",\"id\":\"e48391bf-8eab-4561-ab2c-3b8d88709bb5\"},{\"type\":\"match\",\"id\":\"62176fc6-d460-4077-b549-df7648f7267b\"},{\"type\":\"match\",\"id\":\"a492eaa0-7f0e-4725-bb87-86847fe74b1b\"},{\"type\":\"match\",\"id\":\"b20d2fd5-d5b3-485b-8f1a-f737714b7b80\"},{\"type\":\"match\",\"id\":\"88401de6-e571-4eb8-82cb-c799c670e70b\"},{\"type\":\"match\",\"id\":\"a5d9c668-6743-4ba1-9b9a-44f591861be7\"},{\"type\":\"match\",\"id\":\"8e992adb-2f1b-4c5e-b2e4-0947060dd7fc\"},{\"type\":\"match\",\"id\":\"4c9f1ac2-75a8-4f4a-b8cd-3c5c4bc2719c\"},{\"type\":\"match\",\"id\":\"a3d7338e-9b8b-4cbd-9ea8-2ba71ab7de5e\"},{\"type\":\"match\",\"id\":\"4ffa4526-935c-47f1-953c-797c33c9e8cb\"},{\"type\":\"match\",\"id\":\"09345adb-8642-4235-833a-73fd0683121d\"},{\"type\":\"match\",\"id\":\"5a3e2ea2-2f85-45a1-9707-77a5e2b5c393\"},{\"type\":\"match\",\"id\":\"8d906d6b-bdf9-4d87-a653-b943e62991c5\"},{\"type\":\"match\",\"id\":\"9ceda2e2-24dc-44e0-aac2-49b9ecdd95d8\"},{\"type\":\"match\",\"id\":\"8c12c829-2483-4bdf-84e0-fb00519884c4\"},{\"type\":\"match\",\"id\":\"4535ecea-910a-4efd-96b6-ec798899bc33\"},{\"type\":\"match\",\"id\":\"a9a4bb40-7dd7-4594-a419-b8216d46795c\"},{\"type\":\"match\",\"id\":\"b68cf1a3-216a-4a3c-917c-5c47a915c1d0\"},{\"type\":\"match\",\"id\":\"3c50abe0-43a7-4d9e-b714-5fe428ce4f6b\"},{\"type\":\"match\",\"id\":\"b731dd9b-0397-4890-ab0e-b364ad759fdb\"},{\"type\":\"match\",\"id\":\"8541689a-e01b-422e-a5ab-2b82581e882f\"},{\"type\":\"match\",\"id\":\"1c26e594-b419-4f70-a077-a3c580fe11b7\"},{\"type\":\"match\",\"id\":\"41fa7213-ca94-4ca2-b6a2-f5528ba441f2\"},{\"type\":\"match\",\"id\":\"774a5945-f34c-4024-a29e-16199cca2b1e\"},{\"type\":\"match\",\"id\":\"8beb1b35-508e-40d9-829f-eca4a7a09f06\"},{\"type\":\"match\",\"id\":\"77361a14-c64a-4887-b7e0-45e36093e409\"},{\"type\":\"match\",\"id\":\"9bb6d391-6c31-4645-b925-48e9efd54b7e\"},{\"type\":\"match\",\"id\":\"eac3f2af-3bea-48ed-8094-c4f534c8376d\"},{\"type\":\"match\",\"id\":\"f6527726-b7fc-410c-ba45-11bfcb18b22e\"},{\"type\":\"match\",\"id\":\"a4be4070-8ef9-4173-bdea-b232d264471b\"},{\"type\":\"match\",\"id\":\"a575fc28-0c5e-4ea8-8a44-9d253efa49ba\"},{\"type\":\"match\",\"id\":\"0feee7c3-924a-4d71-bc02-d41dc698133d\"},{\"type\":\"match\",\"id\":\"51b4ddf7-714e-4534-9335-7b683a561631\"},{\"type\":\"match\",\"id\":\"62c54558-ab78-4490-85e3-61d6ef7be61d\"},{\"type\":\"match\",\"id\":\"d322980c-9102-4812-8445-b8bad9b4008b\"}]},\"assets\":{\"data\":[]}},\"links\":{\"self\":\"https://api.pubg.com/shards/steam/players/account.db55caa881ec4056816696f12f2b676a\",\"schema\":\"\"}}],\"links\":{\"self\":\"https://api.pubg.com/shards/steam/players?filter[playerNames]=xmpl\"},\"meta\":{}}', '2026-11-12 17:47:40', '2026-11-12 19:47:40'),
(4, 'pubg_stats_a186c03e6b378a3fa225a869fbf3eaa3', '{\"account_id\":\"account.e53f7a15ea0d43d594e5a2ee20897785\",\"name\":\"Yarfol\",\"summary\":{\"rounds_played\":54,\"wins\":2,\"kills\":56,\"top10s\":11,\"win_rate\":3.7,\"kills_per_round\":1.04},\"modes\":{\"duo\":{\"assists\":12,\"boosts\":69,\"dBNOs\":41,\"dailyKills\":1,\"dailyWins\":0,\"damageDealt\":7402.783,\"days\":10,\"headshotKills\":13,\"heals\":132,\"killPoints\":0,\"kills\":52,\"longestKill\":280.54446,\"longestTimeSurvived\":1904,\"losses\":45,\"maxKillStreaks\":2,\"mostSurvivalTime\":1904,\"rankPoints\":0,\"rankPointsTitle\":\"\",\"revives\":8,\"rideDistance\":62711.438,\"roadKills\":2,\"roundMostKills\":6,\"roundsPlayed\":47,\"suicides\":0,\"swimDistance\":331.34225,\"teamKills\":2,\"timeSurvived\":33048,\"top10s\":11,\"vehicleDestroys\":0,\"walkDistance\":43808.203,\"weaponsAcquired\":225,\"weeklyKills\":1,\"weeklyWins\":0,\"winPoints\":0,\"wins\":2},\"duo-fpp\":{\"assists\":0,\"boosts\":2,\"dBNOs\":0,\"dailyKills\":0,\"dailyWins\":0,\"damageDealt\":0,\"days\":1,\"headshotKills\":0,\"heals\":0,\"killPoints\":0,\"kills\":0,\"longestKill\":0,\"longestTimeSurvived\":941,\"losses\":1,\"maxKillStreaks\":0,\"mostSurvivalTime\":941,\"rankPoints\":0,\"rankPointsTitle\":\"\",\"revives\":0,\"rideDistance\":1484.0474,\"roadKills\":0,\"roundMostKills\":0,\"roundsPlayed\":1,\"suicides\":0,\"swimDistance\":0,\"teamKills\":0,\"timeSurvived\":941,\"top10s\":0,\"vehicleDestroys\":0,\"walkDistance\":1759.5334,\"weaponsAcquired\":4,\"weeklyKills\":0,\"weeklyWins\":0,\"winPoints\":0,\"wins\":0},\"solo\":{\"assists\":0,\"boosts\":6,\"dBNOs\":0,\"dailyKills\":0,\"dailyWins\":0,\"damageDealt\":702.3556,\"days\":5,\"headshotKills\":0,\"heals\":14,\"killPoints\":0,\"kills\":4,\"longestKill\":99.54876,\"longestTimeSurvived\":1281,\"losses\":6,\"maxKillStreaks\":1,\"mostSurvivalTime\":1281,\"rankPoints\":0,\"rankPointsTitle\":\"\",\"revives\":0,\"rideDistance\":7448.3843,\"roadKills\":0,\"roundMostKills\":2,\"roundsPlayed\":6,\"suicides\":0,\"swimDistance\":0,\"teamKills\":0,\"timeSurvived\":4114,\"top10s\":0,\"vehicleDestroys\":0,\"walkDistance\":6531.5083,\"weaponsAcquired\":30,\"weeklyKills\":0,\"weeklyWins\":0,\"winPoints\":0,\"wins\":0},\"solo-fpp\":{\"assists\":0,\"boosts\":0,\"dBNOs\":0,\"dailyKills\":0,\"dailyWins\":0,\"damageDealt\":0,\"days\":0,\"headshotKills\":0,\"heals\":0,\"killPoints\":0,\"kills\":0,\"longestKill\":0,\"longestTimeSurvived\":0,\"losses\":0,\"maxKillStreaks\":0,\"mostSurvivalTime\":0,\"rankPoints\":0,\"rankPointsTitle\":\"\",\"revives\":0,\"rideDistance\":0,\"roadKills\":0,\"roundMostKills\":0,\"roundsPlayed\":0,\"suicides\":0,\"swimDistance\":0,\"teamKills\":0,\"timeSurvived\":0,\"top10s\":0,\"vehicleDestroys\":0,\"walkDistance\":0,\"weaponsAcquired\":0,\"weeklyKills\":0,\"weeklyWins\":0,\"winPoints\":0,\"wins\":0},\"squad\":{\"assists\":0,\"boosts\":0,\"dBNOs\":0,\"dailyKills\":0,\"dailyWins\":0,\"damageDealt\":0,\"days\":0,\"headshotKills\":0,\"heals\":0,\"killPoints\":0,\"kills\":0,\"longestKill\":0,\"longestTimeSurvived\":0,\"losses\":0,\"maxKillStreaks\":0,\"mostSurvivalTime\":0,\"rankPoints\":0,\"rankPointsTitle\":\"\",\"revives\":0,\"rideDistance\":0,\"roadKills\":0,\"roundMostKills\":0,\"roundsPlayed\":0,\"suicides\":0,\"swimDistance\":0,\"teamKills\":0,\"timeSurvived\":0,\"top10s\":0,\"vehicleDestroys\":0,\"walkDistance\":0,\"weaponsAcquired\":0,\"weeklyKills\":0,\"weeklyWins\":0,\"winPoints\":0,\"wins\":0},\"squad-fpp\":{\"assists\":0,\"boosts\":0,\"dBNOs\":0,\"dailyKills\":0,\"dailyWins\":0,\"damageDealt\":0,\"days\":0,\"headshotKills\":0,\"heals\":0,\"killPoints\":0,\"kills\":0,\"longestKill\":0,\"longestTimeSurvived\":0,\"losses\":0,\"maxKillStreaks\":0,\"mostSurvivalTime\":0,\"rankPoints\":0,\"rankPointsTitle\":\"\",\"revives\":0,\"rideDistance\":0,\"roadKills\":0,\"roundMostKills\":0,\"roundsPlayed\":0,\"suicides\":0,\"swimDistance\":0,\"teamKills\":0,\"timeSurvived\":0,\"top10s\":0,\"vehicleDestroys\":0,\"walkDistance\":0,\"weaponsAcquired\":0,\"weeklyKills\":0,\"weeklyWins\":0,\"winPoints\":0,\"wins\":0}}}', '2026-11-30 11:40:54', '2026-11-18 10:04:50');

-- --------------------------------------------------------

--
-- Структура таблицы `games`
--

CREATE TABLE `games` (
  `id` bigint(20) UNSIGNED NOT NULL COMMENT 'ID игры',
  `name` varchar(100) NOT NULL COMMENT 'Название игры',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'Время создания'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Справочник игр';

--
-- Дамп данных таблицы `games`
--

INSERT INTO `games` (`id`, `name`, `created_at`) VALUES
(1, 'PUBG', '2026-11-05 14:07:10'),
(5, 'CS3', '2026-12-10 16:35:36');

-- --------------------------------------------------------

--
-- Структура таблицы `game_metrics`
--

CREATE TABLE `game_metrics` (
  `id` bigint(20) UNSIGNED NOT NULL COMMENT 'ID метрики',
  `game_id` bigint(20) UNSIGNED NOT NULL COMMENT 'ID игры',
  `metric_name` varchar(100) NOT NULL COMMENT 'Название метрики',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'Время создания'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Метрики игр';

--
-- Дамп данных таблицы `game_metrics`
--

INSERT INTO `game_metrics` (`id`, `game_id`, `metric_name`, `created_at`) VALUES
(1, 1, 'K/D Ratio', '2026-11-05 14:07:10'),
(2, 1, 'Win Rate', '2026-11-05 14:07:10'),
(3, 1, 'Average Damage', '2026-11-05 14:07:10'),
(4, 1, 'Survival Time', '2026-11-05 14:07:10');

-- --------------------------------------------------------

--
-- Структура таблицы `likes`
--

CREATE TABLE `likes` (
  `id` bigint(20) UNSIGNED NOT NULL COMMENT 'ID лайка',
  `user_id` bigint(20) UNSIGNED NOT NULL COMMENT 'ID пользователя, который поставил лайк',
  `target_user_id` bigint(20) UNSIGNED NOT NULL COMMENT 'ID пользователя, которому поставили лайк',
  `type` enum('like','dislike') NOT NULL COMMENT 'Тип: like или dislike',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'Время создания'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Лайки и дизлайки';

--
-- Дамп данных таблицы `likes`
--

INSERT INTO `likes` (`id`, `user_id`, `target_user_id`, `type`, `created_at`) VALUES
(1, 2, 3, 'like', '2026-11-11 21:30:53'),
(2, 3, 2, 'like', '2026-11-18 10:37:14'),
(3, 6, 2, 'like', '2026-12-10 16:22:01');

-- --------------------------------------------------------

--
-- Структура таблицы `matches`
--

CREATE TABLE `matches` (
  `id` bigint(20) UNSIGNED NOT NULL COMMENT 'ID мэтча',
  `user1_id` bigint(20) UNSIGNED NOT NULL COMMENT 'ID первого пользователя',
  `user2_id` bigint(20) UNSIGNED NOT NULL COMMENT 'ID второго пользователя',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'Время создания'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Мэтчи (взаимные лайки)';

--
-- Дамп данных таблицы `matches`
--

INSERT INTO `matches` (`id`, `user1_id`, `user2_id`, `created_at`) VALUES
(1, 2, 3, '2026-11-18 10:37:14');

-- --------------------------------------------------------

--
-- Структура таблицы `messages`
--

CREATE TABLE `messages` (
  `id` bigint(20) UNSIGNED NOT NULL COMMENT 'ID сообщения',
  `match_id` bigint(20) UNSIGNED NOT NULL COMMENT 'ID мэтча',
  `user_id` bigint(20) UNSIGNED NOT NULL COMMENT 'ID отправителя',
  `text` text NOT NULL COMMENT 'Текст сообщения',
  `read_at` datetime DEFAULT NULL COMMENT 'Время прочтения',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'Время отправки'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Сообщения в чате';

--
-- Дамп данных таблицы `messages`
--

INSERT INTO `messages` (`id`, `match_id`, `user_id`, `text`, `read_at`, `created_at`) VALUES
(1, 1, 2, 'Привет, может поиграем?', '2026-11-18 07:40:01', '2026-11-18 10:39:15'),
(2, 1, 3, 'Привет, давай', NULL, '2026-11-18 10:39:45'),
(3, 1, 3, 'Привет, может поиграем?', NULL, '2026-12-10 13:52:28');

-- --------------------------------------------------------

--
-- Структура таблицы `player_games`
--

CREATE TABLE `player_games` (
  `id` bigint(20) UNSIGNED NOT NULL COMMENT 'ID привязки',
  `user_id` bigint(20) UNSIGNED NOT NULL COMMENT 'ID пользователя',
  `game_id` bigint(20) UNSIGNED NOT NULL COMMENT 'ID игры',
  `platform` varchar(10) NOT NULL DEFAULT 'steam',
  `pubg_player_id` varchar(100) DEFAULT NULL,
  `rank` varchar(50) DEFAULT NULL COMMENT 'Ранг в игре',
  `elo` int(10) UNSIGNED DEFAULT 1000 COMMENT 'Игровой Elo (0-3000)',
  `stats_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`stats_data`)),
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'Время создания',
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp() COMMENT 'Время обновления'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Привязка игр к игрокам';

--
-- Дамп данных таблицы `player_games`
--

INSERT INTO `player_games` (`id`, `user_id`, `game_id`, `platform`, `pubg_player_id`, `rank`, `elo`, `stats_data`, `created_at`, `updated_at`) VALUES
(12, 2, 1, 'steam', 'account.e53f7a15ea0d43d594e5a2ee20897785', 'Master', 1282, '\"{\\\"summary\\\":{\\\"rounds_played\\\":54,\\\"wins\\\":2,\\\"kills\\\":56,\\\"top10s\\\":11,\\\"win_rate\\\":3.7,\\\"kills_per_round\\\":1.04},\\\"modes\\\":{\\\"duo\\\":{\\\"assists\\\":12,\\\"boosts\\\":69,\\\"dBNOs\\\":41,\\\"dailyKills\\\":1,\\\"dailyWins\\\":0,\\\"damageDealt\\\":7402.783,\\\"days\\\":10,\\\"headshotKills\\\":13,\\\"heals\\\":132,\\\"killPoints\\\":0,\\\"kills\\\":52,\\\"longestKill\\\":280.54446,\\\"longestTimeSurvived\\\":1904,\\\"losses\\\":45,\\\"maxKillStreaks\\\":2,\\\"mostSurvivalTime\\\":1904,\\\"rankPoints\\\":0,\\\"rankPointsTitle\\\":\\\"\\\",\\\"revives\\\":8,\\\"rideDistance\\\":62711.438,\\\"roadKills\\\":2,\\\"roundMostKills\\\":6,\\\"roundsPlayed\\\":47,\\\"suicides\\\":0,\\\"swimDistance\\\":331.34225,\\\"teamKills\\\":2,\\\"timeSurvived\\\":33048,\\\"top10s\\\":11,\\\"vehicleDestroys\\\":0,\\\"walkDistance\\\":43808.203,\\\"weaponsAcquired\\\":225,\\\"weeklyKills\\\":1,\\\"weeklyWins\\\":0,\\\"winPoints\\\":0,\\\"wins\\\":2},\\\"duo-fpp\\\":{\\\"assists\\\":0,\\\"boosts\\\":2,\\\"dBNOs\\\":0,\\\"dailyKills\\\":0,\\\"dailyWins\\\":0,\\\"damageDealt\\\":0,\\\"days\\\":1,\\\"headshotKills\\\":0,\\\"heals\\\":0,\\\"killPoints\\\":0,\\\"kills\\\":0,\\\"longestKill\\\":0,\\\"longestTimeSurvived\\\":941,\\\"losses\\\":1,\\\"maxKillStreaks\\\":0,\\\"mostSurvivalTime\\\":941,\\\"rankPoints\\\":0,\\\"rankPointsTitle\\\":\\\"\\\",\\\"revives\\\":0,\\\"rideDistance\\\":1484.0474,\\\"roadKills\\\":0,\\\"roundMostKills\\\":0,\\\"roundsPlayed\\\":1,\\\"suicides\\\":0,\\\"swimDistance\\\":0,\\\"teamKills\\\":0,\\\"timeSurvived\\\":941,\\\"top10s\\\":0,\\\"vehicleDestroys\\\":0,\\\"walkDistance\\\":1759.5334,\\\"weaponsAcquired\\\":4,\\\"weeklyKills\\\":0,\\\"weeklyWins\\\":0,\\\"winPoints\\\":0,\\\"wins\\\":0},\\\"solo\\\":{\\\"assists\\\":0,\\\"boosts\\\":6,\\\"dBNOs\\\":0,\\\"dailyKills\\\":0,\\\"dailyWins\\\":0,\\\"damageDealt\\\":702.3556,\\\"days\\\":5,\\\"headshotKills\\\":0,\\\"heals\\\":14,\\\"killPoints\\\":0,\\\"kills\\\":4,\\\"longestKill\\\":99.54876,\\\"longestTimeSurvived\\\":1281,\\\"losses\\\":6,\\\"maxKillStreaks\\\":1,\\\"mostSurvivalTime\\\":1281,\\\"rankPoints\\\":0,\\\"rankPointsTitle\\\":\\\"\\\",\\\"revives\\\":0,\\\"rideDistance\\\":7448.3843,\\\"roadKills\\\":0,\\\"roundMostKills\\\":2,\\\"roundsPlayed\\\":6,\\\"suicides\\\":0,\\\"swimDistance\\\":0,\\\"teamKills\\\":0,\\\"timeSurvived\\\":4114,\\\"top10s\\\":0,\\\"vehicleDestroys\\\":0,\\\"walkDistance\\\":6531.5083,\\\"weaponsAcquired\\\":30,\\\"weeklyKills\\\":0,\\\"weeklyWins\\\":0,\\\"winPoints\\\":0,\\\"wins\\\":0},\\\"solo-fpp\\\":{\\\"assists\\\":0,\\\"boosts\\\":0,\\\"dBNOs\\\":0,\\\"dailyKills\\\":0,\\\"dailyWins\\\":0,\\\"damageDealt\\\":0,\\\"days\\\":0,\\\"headshotKills\\\":0,\\\"heals\\\":0,\\\"killPoints\\\":0,\\\"kills\\\":0,\\\"longestKill\\\":0,\\\"longestTimeSurvived\\\":0,\\\"losses\\\":0,\\\"maxKillStreaks\\\":0,\\\"mostSurvivalTime\\\":0,\\\"rankPoints\\\":0,\\\"rankPointsTitle\\\":\\\"\\\",\\\"revives\\\":0,\\\"rideDistance\\\":0,\\\"roadKills\\\":0,\\\"roundMostKills\\\":0,\\\"roundsPlayed\\\":0,\\\"suicides\\\":0,\\\"swimDistance\\\":0,\\\"teamKills\\\":0,\\\"timeSurvived\\\":0,\\\"top10s\\\":0,\\\"vehicleDestroys\\\":0,\\\"walkDistance\\\":0,\\\"weaponsAcquired\\\":0,\\\"weeklyKills\\\":0,\\\"weeklyWins\\\":0,\\\"winPoints\\\":0,\\\"wins\\\":0},\\\"squad\\\":{\\\"assists\\\":0,\\\"boosts\\\":0,\\\"dBNOs\\\":0,\\\"dailyKills\\\":0,\\\"dailyWins\\\":0,\\\"damageDealt\\\":0,\\\"days\\\":0,\\\"headshotKills\\\":0,\\\"heals\\\":0,\\\"killPoints\\\":0,\\\"kills\\\":0,\\\"longestKill\\\":0,\\\"longestTimeSurvived\\\":0,\\\"losses\\\":0,\\\"maxKillStreaks\\\":0,\\\"mostSurvivalTime\\\":0,\\\"rankPoints\\\":0,\\\"rankPointsTitle\\\":\\\"\\\",\\\"revives\\\":0,\\\"rideDistance\\\":0,\\\"roadKills\\\":0,\\\"roundMostKills\\\":0,\\\"roundsPlayed\\\":0,\\\"suicides\\\":0,\\\"swimDistance\\\":0,\\\"teamKills\\\":0,\\\"timeSurvived\\\":0,\\\"top10s\\\":0,\\\"vehicleDestroys\\\":0,\\\"walkDistance\\\":0,\\\"weaponsAcquired\\\":0,\\\"weeklyKills\\\":0,\\\"weeklyWins\\\":0,\\\"winPoints\\\":0,\\\"wins\\\":0},\\\"squad-fpp\\\":{\\\"assists\\\":0,\\\"boosts\\\":0,\\\"dBNOs\\\":0,\\\"dailyKills\\\":0,\\\"dailyWins\\\":0,\\\"damageDealt\\\":0,\\\"days\\\":0,\\\"headshotKills\\\":0,\\\"heals\\\":0,\\\"killPoints\\\":0,\\\"kills\\\":0,\\\"longestKill\\\":0,\\\"longestTimeSurvived\\\":0,\\\"losses\\\":0,\\\"maxKillStreaks\\\":0,\\\"mostSurvivalTime\\\":0,\\\"rankPoints\\\":0,\\\"rankPointsTitle\\\":\\\"\\\",\\\"revives\\\":0,\\\"rideDistance\\\":0,\\\"roadKills\\\":0,\\\"roundMostKills\\\":0,\\\"roundsPlayed\\\":0,\\\"suicides\\\":0,\\\"swimDistance\\\":0,\\\"teamKills\\\":0,\\\"timeSurvived\\\":0,\\\"top10s\\\":0,\\\"vehicleDestroys\\\":0,\\\"walkDistance\\\":0,\\\"weaponsAcquired\\\":0,\\\"weeklyKills\\\":0,\\\"weeklyWins\\\":0,\\\"winPoints\\\":0,\\\"wins\\\":0}}}\"', '2026-11-18 10:26:35', '2026-11-18 10:26:44'),
(13, 3, 1, 'steam', 'account.e53f7a15ea0d43d594e5a2ee20897785', 'Calculated', 1282, '\"{\\\"summary\\\":{\\\"rounds_played\\\":54,\\\"wins\\\":2,\\\"kills\\\":56,\\\"top10s\\\":11,\\\"win_rate\\\":3.7,\\\"kills_per_round\\\":1.04},\\\"modes\\\":{\\\"duo\\\":{\\\"assists\\\":12,\\\"boosts\\\":69,\\\"dBNOs\\\":41,\\\"dailyKills\\\":1,\\\"dailyWins\\\":0,\\\"damageDealt\\\":7402.783,\\\"days\\\":10,\\\"headshotKills\\\":13,\\\"heals\\\":132,\\\"killPoints\\\":0,\\\"kills\\\":52,\\\"longestKill\\\":280.54446,\\\"longestTimeSurvived\\\":1904,\\\"losses\\\":45,\\\"maxKillStreaks\\\":2,\\\"mostSurvivalTime\\\":1904,\\\"rankPoints\\\":0,\\\"rankPointsTitle\\\":\\\"\\\",\\\"revives\\\":8,\\\"rideDistance\\\":62711.438,\\\"roadKills\\\":2,\\\"roundMostKills\\\":6,\\\"roundsPlayed\\\":47,\\\"suicides\\\":0,\\\"swimDistance\\\":331.34225,\\\"teamKills\\\":2,\\\"timeSurvived\\\":33048,\\\"top10s\\\":11,\\\"vehicleDestroys\\\":0,\\\"walkDistance\\\":43808.203,\\\"weaponsAcquired\\\":225,\\\"weeklyKills\\\":1,\\\"weeklyWins\\\":0,\\\"winPoints\\\":0,\\\"wins\\\":2},\\\"duo-fpp\\\":{\\\"assists\\\":0,\\\"boosts\\\":2,\\\"dBNOs\\\":0,\\\"dailyKills\\\":0,\\\"dailyWins\\\":0,\\\"damageDealt\\\":0,\\\"days\\\":1,\\\"headshotKills\\\":0,\\\"heals\\\":0,\\\"killPoints\\\":0,\\\"kills\\\":0,\\\"longestKill\\\":0,\\\"longestTimeSurvived\\\":941,\\\"losses\\\":1,\\\"maxKillStreaks\\\":0,\\\"mostSurvivalTime\\\":941,\\\"rankPoints\\\":0,\\\"rankPointsTitle\\\":\\\"\\\",\\\"revives\\\":0,\\\"rideDistance\\\":1484.0474,\\\"roadKills\\\":0,\\\"roundMostKills\\\":0,\\\"roundsPlayed\\\":1,\\\"suicides\\\":0,\\\"swimDistance\\\":0,\\\"teamKills\\\":0,\\\"timeSurvived\\\":941,\\\"top10s\\\":0,\\\"vehicleDestroys\\\":0,\\\"walkDistance\\\":1759.5334,\\\"weaponsAcquired\\\":4,\\\"weeklyKills\\\":0,\\\"weeklyWins\\\":0,\\\"winPoints\\\":0,\\\"wins\\\":0},\\\"solo\\\":{\\\"assists\\\":0,\\\"boosts\\\":6,\\\"dBNOs\\\":0,\\\"dailyKills\\\":0,\\\"dailyWins\\\":0,\\\"damageDealt\\\":702.3556,\\\"days\\\":5,\\\"headshotKills\\\":0,\\\"heals\\\":14,\\\"killPoints\\\":0,\\\"kills\\\":4,\\\"longestKill\\\":99.54876,\\\"longestTimeSurvived\\\":1281,\\\"losses\\\":6,\\\"maxKillStreaks\\\":1,\\\"mostSurvivalTime\\\":1281,\\\"rankPoints\\\":0,\\\"rankPointsTitle\\\":\\\"\\\",\\\"revives\\\":0,\\\"rideDistance\\\":7448.3843,\\\"roadKills\\\":0,\\\"roundMostKills\\\":2,\\\"roundsPlayed\\\":6,\\\"suicides\\\":0,\\\"swimDistance\\\":0,\\\"teamKills\\\":0,\\\"timeSurvived\\\":4114,\\\"top10s\\\":0,\\\"vehicleDestroys\\\":0,\\\"walkDistance\\\":6531.5083,\\\"weaponsAcquired\\\":30,\\\"weeklyKills\\\":0,\\\"weeklyWins\\\":0,\\\"winPoints\\\":0,\\\"wins\\\":0},\\\"solo-fpp\\\":{\\\"assists\\\":0,\\\"boosts\\\":0,\\\"dBNOs\\\":0,\\\"dailyKills\\\":0,\\\"dailyWins\\\":0,\\\"damageDealt\\\":0,\\\"days\\\":0,\\\"headshotKills\\\":0,\\\"heals\\\":0,\\\"killPoints\\\":0,\\\"kills\\\":0,\\\"longestKill\\\":0,\\\"longestTimeSurvived\\\":0,\\\"losses\\\":0,\\\"maxKillStreaks\\\":0,\\\"mostSurvivalTime\\\":0,\\\"rankPoints\\\":0,\\\"rankPointsTitle\\\":\\\"\\\",\\\"revives\\\":0,\\\"rideDistance\\\":0,\\\"roadKills\\\":0,\\\"roundMostKills\\\":0,\\\"roundsPlayed\\\":0,\\\"suicides\\\":0,\\\"swimDistance\\\":0,\\\"teamKills\\\":0,\\\"timeSurvived\\\":0,\\\"top10s\\\":0,\\\"vehicleDestroys\\\":0,\\\"walkDistance\\\":0,\\\"weaponsAcquired\\\":0,\\\"weeklyKills\\\":0,\\\"weeklyWins\\\":0,\\\"winPoints\\\":0,\\\"wins\\\":0},\\\"squad\\\":{\\\"assists\\\":0,\\\"boosts\\\":0,\\\"dBNOs\\\":0,\\\"dailyKills\\\":0,\\\"dailyWins\\\":0,\\\"damageDealt\\\":0,\\\"days\\\":0,\\\"headshotKills\\\":0,\\\"heals\\\":0,\\\"killPoints\\\":0,\\\"kills\\\":0,\\\"longestKill\\\":0,\\\"longestTimeSurvived\\\":0,\\\"losses\\\":0,\\\"maxKillStreaks\\\":0,\\\"mostSurvivalTime\\\":0,\\\"rankPoints\\\":0,\\\"rankPointsTitle\\\":\\\"\\\",\\\"revives\\\":0,\\\"rideDistance\\\":0,\\\"roadKills\\\":0,\\\"roundMostKills\\\":0,\\\"roundsPlayed\\\":0,\\\"suicides\\\":0,\\\"swimDistance\\\":0,\\\"teamKills\\\":0,\\\"timeSurvived\\\":0,\\\"top10s\\\":0,\\\"vehicleDestroys\\\":0,\\\"walkDistance\\\":0,\\\"weaponsAcquired\\\":0,\\\"weeklyKills\\\":0,\\\"weeklyWins\\\":0,\\\"winPoints\\\":0,\\\"wins\\\":0},\\\"squad-fpp\\\":{\\\"assists\\\":0,\\\"boosts\\\":0,\\\"dBNOs\\\":0,\\\"dailyKills\\\":0,\\\"dailyWins\\\":0,\\\"damageDealt\\\":0,\\\"days\\\":0,\\\"headshotKills\\\":0,\\\"heals\\\":0,\\\"killPoints\\\":0,\\\"kills\\\":0,\\\"longestKill\\\":0,\\\"longestTimeSurvived\\\":0,\\\"losses\\\":0,\\\"maxKillStreaks\\\":0,\\\"mostSurvivalTime\\\":0,\\\"rankPoints\\\":0,\\\"rankPointsTitle\\\":\\\"\\\",\\\"revives\\\":0,\\\"rideDistance\\\":0,\\\"roadKills\\\":0,\\\"roundMostKills\\\":0,\\\"roundsPlayed\\\":0,\\\"suicides\\\":0,\\\"swimDistance\\\":0,\\\"teamKills\\\":0,\\\"timeSurvived\\\":0,\\\"top10s\\\":0,\\\"vehicleDestroys\\\":0,\\\"walkDistance\\\":0,\\\"weaponsAcquired\\\":0,\\\"weeklyKills\\\":0,\\\"weeklyWins\\\":0,\\\"winPoints\\\":0,\\\"wins\\\":0}}}\"', '2026-11-30 13:40:54', '2026-11-30 13:40:54'),
(14, 6, 1, 'steam', NULL, 'Diamond1', 1000, NULL, '2026-12-10 16:23:34', '2026-12-10 16:23:34');

-- --------------------------------------------------------

--
-- Структура таблицы `profiles`
--

CREATE TABLE `profiles` (
  `id` bigint(20) UNSIGNED NOT NULL COMMENT 'ID профиля',
  `user_id` bigint(20) UNSIGNED NOT NULL COMMENT 'ID пользователя',
  `nickname` varchar(50) NOT NULL COMMENT 'Никнейм игрока',
  `birth_year` smallint(5) UNSIGNED DEFAULT NULL,
  `age` tinyint(3) UNSIGNED DEFAULT NULL COMMENT 'Возраст',
  `country` varchar(100) DEFAULT NULL COMMENT 'Страна',
  `timezone` varchar(50) DEFAULT NULL COMMENT 'Часовой пояс (Europe/Moscow)',
  `description` text DEFAULT NULL COMMENT 'Описание профиля',
  `is_looking_for_team` tinyint(1) DEFAULT 1 COMMENT 'Ищет команду (1 - да, 0 - нет)',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'Время создания',
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp() COMMENT 'Время обновления'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Профили игроков';

--
-- Дамп данных таблицы `profiles`
--

INSERT INTO `profiles` (`id`, `user_id`, `nickname`, `birth_year`, `age`, `country`, `timezone`, `description`, `is_looking_for_team`, `created_at`, `updated_at`) VALUES
(1, 1, 'Admin', NULL, NULL, NULL, 'Europe/Moscow', NULL, 0, '2026-11-05 14:07:10', '2026-11-05 14:07:10'),
(2, 2, 'Player1', 2001, 25, 'Russia', 'Europe/Moscow', 'Looking for team', 1, '2026-11-11 20:51:35', '2026-11-25 10:16:59'),
(3, 3, 'Player1', 2000, 26, 'Russia', 'Europe/Moscow', 'Looking for team', 1, '2026-11-11 21:29:06', '2026-11-25 10:36:15');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL COMMENT 'ID пользователя',
  `email` varchar(255) NOT NULL COMMENT 'Email (логин)',
  `password_hash` varchar(255) NOT NULL COMMENT 'Хеш пароля',
  `token` varchar(255) DEFAULT NULL COMMENT 'Токен авторизации',
  `role` enum('player','admin') DEFAULT 'player' COMMENT 'Роль пользователя',
  `avatar_path` varchar(255) DEFAULT NULL COMMENT 'Путь к аватару (относительный)',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'Время регистрации'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Пользователи системы';

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `email`, `password_hash`, `token`, `role`, `avatar_path`, `created_at`) VALUES
(1, 'admin@yarfmeets.com', '$2y$10$UpFpZ/y9Nc.qeKQVkH1VcOQJH.3edALEG/Hn4h1qkg0b5Yrk87qsS', 'NhPUxZ9vNJgbbFczZa3ZBXHSzvLrAZGy.1802093700', 'admin', NULL, '2026-11-05 14:07:10'),
(2, 'test@example.com', '$2y$13$HR1z4AXyjih8C/OWJ6vRwuOgzSZxBDgW2AUo.s0x0nK.Bz/I2bVuW', 'bNbnuk9Bgs9rPMUhtarJNHlssiv8f0vf.1800171440', 'player', '/assets/upload/0785882ecb6d9b11c73d1ddae912ea2a807546f89aeda03d11ea2c4fffb147cc.png', '2026-11-09 18:44:13'),
(3, 'test1@example.com', '$2y$13$aMnLJQoh.bghldxi64kyxud1NiYe.cAi2M6tf1yDWUK4c0rIUyNHm', '0qTCcKOdex2S0d5RdrduhVHQbwMZh4uy.1802095609', 'player', '/assets/upload/cb0d14ff0eea9ce37d1f6752dcb26a236d63d658da4e90c14a21e99ea39b2ecd.png', '2026-11-11 21:28:33'),
(4, 'test2@example.com', '$2y$13$wdd2mxHEzZ6uAyHH43BZAu6mT1boTHV3cUiT.aJMris/xMyqzp4im', NULL, 'player', NULL, '2026-11-11 21:28:38'),
(5, 'test3@example.com', '$2y$13$567x1Gy8wpiEOU8tIQJTUOklaVmjnuPM3si3HA436KY/lvglboiJa', NULL, 'player', NULL, '2026-12-10 13:24:16'),
(6, 'test23@example.com', '$2y$13$nI/Vom8fKktw0vPYIO91YOoAoslj6LYSji7Hs5xlT3xGX3gJxJQRa', '3UVSaqC7fGiVgAtHHP0BjICG0IV0pAJg.1802092779', 'player', NULL, '2026-12-10 16:08:18');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `external_api_cache`
--
ALTER TABLE `external_api_cache`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cache_key` (`cache_key`);

--
-- Индексы таблицы `games`
--
ALTER TABLE `games`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `game_metrics`
--
ALTER TABLE `game_metrics`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_game_id` (`game_id`);

--
-- Индексы таблицы `likes`
--
ALTER TABLE `likes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_user_target` (`user_id`,`target_user_id`),
  ADD KEY `idx_target_user_id` (`target_user_id`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Индексы таблицы `matches`
--
ALTER TABLE `matches`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_users` (`user1_id`,`user2_id`),
  ADD KEY `idx_user1_id` (`user1_id`),
  ADD KEY `idx_user2_id` (`user2_id`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Индексы таблицы `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_match_id` (`match_id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Индексы таблицы `player_games`
--
ALTER TABLE `player_games`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_user_game` (`user_id`,`game_id`),
  ADD KEY `idx_game_id` (`game_id`),
  ADD KEY `idx_rank` (`rank`),
  ADD KEY `idx_elo` (`elo`);

--
-- Индексы таблицы `profiles`
--
ALTER TABLE `profiles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_user_id` (`user_id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_email` (`email`),
  ADD UNIQUE KEY `uk_token` (`token`),
  ADD KEY `idx_role` (`role`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `external_api_cache`
--
ALTER TABLE `external_api_cache`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `games`
--
ALTER TABLE `games`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'ID игры', AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `game_metrics`
--
ALTER TABLE `game_metrics`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'ID метрики', AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `likes`
--
ALTER TABLE `likes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'ID лайка', AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `matches`
--
ALTER TABLE `matches`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'ID мэтча', AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблицы `messages`
--
ALTER TABLE `messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'ID сообщения', AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `player_games`
--
ALTER TABLE `player_games`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'ID привязки', AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT для таблицы `profiles`
--
ALTER TABLE `profiles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'ID профиля', AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'ID пользователя', AUTO_INCREMENT=7;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `game_metrics`
--
ALTER TABLE `game_metrics`
  ADD CONSTRAINT `fk_game_metrics_game` FOREIGN KEY (`game_id`) REFERENCES `games` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `likes`
--
ALTER TABLE `likes`
  ADD CONSTRAINT `fk_likes_target_user` FOREIGN KEY (`target_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_likes_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `matches`
--
ALTER TABLE `matches`
  ADD CONSTRAINT `fk_matches_user1` FOREIGN KEY (`user1_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_matches_user2` FOREIGN KEY (`user2_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `fk_messages_match` FOREIGN KEY (`match_id`) REFERENCES `matches` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_messages_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `player_games`
--
ALTER TABLE `player_games`
  ADD CONSTRAINT `fk_player_games_game` FOREIGN KEY (`game_id`) REFERENCES `games` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_player_games_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `profiles`
--
ALTER TABLE `profiles`
  ADD CONSTRAINT `fk_profiles_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
