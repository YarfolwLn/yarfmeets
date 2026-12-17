# YarfMeets

Мультиигровая платформа поиска союзников — серверное приложение, реализованное как REST API.

Пользователь создаёт игровую анкету (никнейм, год рождения, часовой пояс, привязанные игры и ранги), просматривает карточки других игроков, ставит лайки/дизлайки. При взаимном лайке автоматически создаётся **совпадение (матч)**, в рамках которого участники могут общаться в чате. Для игры PUBG поддерживается автоматическая привязка аккаунта и расчёт рейтинга Elo по данным официального PUBG API.

## Возможности

- **Аутентификация** — регистрация, вход по email/паролю, токены доступа (срок жизни 60 дней, отзыв при logout)
- **Профиль** — анкета игрока, загрузка аватара (jpg/jpeg/png до 2 МБ)
- **Игры** — привязка игр из справочника с указанием ранга и платформы
- **Поиск союзников** — карточки игроков с фильтрами по игре и рангу, лайки/дизлайки, автоматическое создание матчей
- **Чат** — сообщения внутри совпадения, отметки о прочтении
- **PUBG API** — привязка аккаунта, получение статистики, расчёт Elo, кэширование ответов на 1 час
- **Администрирование** — Admin API (`/admin-api/*`): статистика, CRUD справочников игр/метрик, просмотр пользователей и управление ролями

## Технологии

| Компонент | Технология |
|---|---|
| Backend | PHP 8.2+, Yii2 (Basic) |
| БД | MariaDB / MySQL (utf8mb4, InnoDB) |
| Аутентификация | Bearer-токены (`Authorization: Bearer {token}`) |
| Веб-сервер | Apache + mod_rewrite (панель HestiaCP на проде) |
| Формат API | JSON (UTF-8), REST |
| Внешние API | PUBG API (developer.pubg.com) |

## Требования

- PHP 8.2+ с расширениями `pdo_mysql`, `mbstring`, `gd` (для аватаров)
- MariaDB 10.4+ / MySQL 8+
- Composer
- Apache с `mod_rewrite` и `AllowOverride All` (для `.htaccess`)

## Установка

```bash
# 1. Зависимости
git clone https://github.com/YarfolwLn/yarfmeets.git
cd yarfmeets
composer install

# 2. Переменные окружения
cp .env.example .env
# заполнить .env:
#   PUBG_API_KEY=...                  (https://developer.pubg.com)
#   APP_COOKIE_VALIDATION_KEY=...     (любая длинная случайная строка)

# 3. База данных
# создать БД и пользователя, затем импортировать дамп:
mysql -u root -p faerberg_yarfmeets < docs/faerberg_yarfmeets-4.sql

# 4. Настроить подключение к БД в config/db.php
# (dsn, username, password)

# 5. Точка входа API — каталог api/
# DocumentRoot должен указывать на api/ либо настраивается .htaccess
```

## Использование API

Базовый URL — `https://<host>/` (точка входа `api/index.php`, pretty URLs включены).

Все ответы — JSON. Успешные: `{"data": ...}`. Ошибки: `{"error": {"code", "message", "errors"}}`.

Аутентификация: получить токен через `POST /login` и передавать его в заголовке:

```
Authorization: Bearer <token>
```

### Основные эндпоинты

| Метод | Путь | Доступ | Описание |
|---|---|---|---|
| POST | `/register` | guest | Регистрация |
| POST | `/login` | guest | Вход, выдача токена |
| POST | `/logout` | player | Выход, отзыв токена |
| GET | `/profile` | player | Просмотр профиля |
| POST | `/profile/update` | player | Обновление профиля + аватар (multipart) |
| DELETE | `/profile` | player | Удаление профиля |
| GET/POST | `/profile/games` | player | Список / привязка игр |
| PUT/DELETE | `/profile/games/{id}` | player | Изменение / отвязка игры |
| GET | `/games`, `/games/{id}/metrics` | guest+ | Справочники |
| GET | `/cards?game_id=&rank=` | player | Карточки игроков |
| POST | `/cards/{id}/like`, `/dislike` | player | Оценка карточки |
| GET | `/matches` | player | Мои совпадения |
| GET/POST | `/matches/{id}/messages` | player | Чат совпадения |
| POST | `/matches/{id}/messages/read` | player | Отметка прочтения |
| POST | `/pubg/link` | player | Привязка PUBG-аккаунта |
| GET | `/admin-api/dashboard` | admin | Статистика приложения |
| GET/POST | `/admin-api/games`, `/admin-api/metrics` | admin | CRUD справочников |
| GET | `/admin-api/users`, `/admin-api/users/{id}` | admin | Пользователи |
| PUT | `/admin-api/users/{id}/role` | admin | Смена роли |

Полная спецификация запросов, ответов и кодов ошибок — в `docs/tech-spec.md` (не входит в публичный репозиторий; при необходимости запросите у автора).

### Примеры

```bash
# Регистрация
curl -X POST https://<host>/register \
  -H 'Content-Type: application/json' \
  -d '{"email":"player@example.com","password":"password123"}'

# Вход → токен
curl -X POST https://<host>/login \
  -H 'Content-Type: application/json' \
  -d '{"email":"player@example.com","password":"password123"}'

# Профиль (с токеном)
curl https://<host>/profile -H 'Authorization: Bearer <token>'
```

## Администрирование

Первый администратор назначается консольной командой:

```bash
php yii admin/promote user@example.com   # назначить роль admin
php yii admin/demote user@example.com    # снять роль (отладка)
```

Далее роли и справочники управляются через `/admin-api/*` (требуется токен пользователя с `role = admin`).

## Структура проекта

```
api/            точка входа REST API (index.php), .htaccess, раздача статики
assets/         AssetBundle'ы Yii2
commands/       консольные команды (yii admin/promote и др.)
components/     PubgApiClient — клиент PUBG API с кэшированием
config/         конфигурация приложения (web.php, db.php, params.php)
controllers/    контроллеры API (User, Profile, Card, Match, Message, ...)
models/         модели ActiveRecord (User, Profile, Game, Like, Match, ...)
runtime/        логи, кэш, сессии (не коммитится)
tests/          Codeception-тесты
docs/faerberg_yarfmeets-4.sql  дамп базы данных
```

## Тестирование

Ручное и автоматизированное тестирование API выполняется через [Bruno](https://www.usebruno.com/) — коллекция запросов покрывает регистрацию, авторизацию, профиль, карточки, чат и Admin API.

```bash
# Проверка синтаксиса
php -l controllers/*.php

# Codeception (unit/functional)
vendor/bin/codecept run --env php-builtin
```

## Безопасность

- Пароли хешируются bcrypt
- Токены: `<random>.<expires_at>`, срок жизни 60 дней, отзыв через `users.token = NULL`
- Ответы 401 унифицированы — не раскрывают существование email
- SQL-инъекции исключены за счёт ActiveRecord и валидации `rules()`
- Загрузка аватаров: только jpg/jpeg/png, до 2 МБ, имя `sha256(baseName).ext`
- Admin API дополнительно проверяет `users.role = admin` (403 для остальных)
- Секреты (`PUBG_API_KEY`, `APP_COOKIE_VALIDATION_KEY`) — только через `.env`, не в репозитории

> **Важно:** `config/db.php` в публичном репозитории содержит тестовые/локальные креды. Для production замените их на переменные окружения и смените пароль БД.

## Лицензия

BSD-3-Clause (см. `LICENSE.md`).
