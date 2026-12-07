# Kinotower — админ-панель онлайн-кинотеатра

Учебный проект на Laravel 12, PHP 8.2+ и MySQL 8.4. Реализованы задания 1–6: миграции, справочники, модели и отношения, Blade-шаблоны и аутентификация администратора.

## Запуск в OSPanel

1. Включите PHP 8.4 и MySQL 8.4 в OSPanel. Выполняйте команды в консоли OSPanel, где доступны `php` и `composer`.
2. Установите зависимости и подготовьте окружение:

```bash
composer install
cp .env.example .env
php artisan key:generate
```

В PowerShell вместо `cp` можно использовать `Copy-Item .env.example .env`.

3. Создайте базу:

```sql
CREATE DATABASE IF NOT EXISTS kinotower CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

4. Настройте `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=mysql-8.4
DB_PORT=3306
DB_DATABASE=kinotower
DB_USERNAME=root
DB_PASSWORD=

ADMIN_NAME=Администратор
ADMIN_EMAIL=admin@kinotower.test
ADMIN_PASSWORD=укажите-свой-пароль
```

5. Выполните миграции и сиды, запустите приложение:

```bash
php artisan migrate --seed
php artisan serve --host=127.0.0.1 --port=8000
```

Откройте [админку](http://127.0.0.1:8000/admin). Неавторизованный посетитель перенаправляется на `/admin/login`. Вход — по ADMIN_EMAIL и ADMIN_PASSWORD из локального .env.

В подготовленном локальном окружении случайный пароль сохранён в `storage/app/private/admin-login.txt`. Файл исключён из Git. В новом клоне задайте свой пароль перед запуском сидов. Повторный запуск сидов не дублирует записи и не меняет пароль существующего администратора.

Интерфейс использует локальные CSS и JavaScript: для запуска админки не нужны npm, Vite или CDN. При использовании OSPanel-домена корневой каталог сайта должен указывать на `public`.

## Что реализовано

- Все таблицы приложения: genders, countries, categories, users, films, category_films, reviews, ratings, admins.
- Стандартные служебные таблицы: password_reset_tokens, sessions, cache, cache_locks, jobs, job_batches, failed_jobs; сохранена миграция Sanctum.
- Внешние ключи, уникальность пары категории и фильма, уникальная оценка пользователя на фильм.
- Фабрики и повторяемые сиды genders, categories, countries; фабрика и сид администратора.
- Модели с fillable, типизированными отношениями, хешированием паролей и скрытыми полями пароля.
- SoftDeletes у User, Category, Film и Review.
- Category: parent/children; Film: country/categories/reviews/ratings; User: gender/reviews/ratings. Промежуточная модель CategoryFilm.
- Отдельные guard admin и provider admins; обычный User не имеет доступа к панели.
- RouteServiceProvider, зарегистрированный в bootstrap/providers.php; отдельные routes/admin.php и группа middleware admin.
- AuthController: index, login, logout. Проверка формы, CSRF, ограничение попыток входа, remember me, обновление ID сессии при входе и её аннулирование при выходе.
- Адаптивные Blade-шаблоны входа, общего layout и главной панели. Статистика и списки загружаются из БД; для пустого каталога предусмотрено отдельное состояние.

Полное отдельное описание таблиц в запросе отсутствовало; схема основана на заготовках миграций проекта. Для users добавлены стандартные поля Laravel, gender_id и birthday. Текст Hello Admin из промежуточного шага заменён итоговой защищённой главной страницей. CRUD фильмов и справочников не входит в задания 1–6: панель показывает обзор и списки.

## Маршруты

| Метод | Адрес | Назначение |
| --- | --- | --- |
| GET | /admin/login | Форма входа, только для гостей |
| POST | /admin/login | Аутентификация, до 5 запросов в минуту с IP |
| GET | /admin | Обзор, только auth:admin |
| POST | /admin/logout | Выход, только auth:admin |
| GET | /up | Проверка доступности приложения |

## Проверки

```bash
php artisan test
vendor/bin/pint --test
php artisan migrate:status
php artisan route:list --path=admin
```

Тесты используют SQLite в памяти, не затрагивая локальную MySQL. Проверяются вход/выход, валидация, неверный пароль, разделение guard, ограничение запросов, повторяемость сидов, связи, SoftDeletes и откат миграций. GitHub Actions запускает тесты и проверку стиля.

## Документация

[Установка](https://laravel.com/docs/12.x/installation) · [Миграции](https://laravel.com/docs/12.x/migrations) · [Сиды](https://laravel.com/docs/12.x/seeding) · [Отношения](https://laravel.com/docs/12.x/eloquent-relationships) · [Аутентификация](https://laravel.com/docs/12.x/authentication)
