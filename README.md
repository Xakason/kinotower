# Kinotower — админ-панель онлайн-кинотеатра

Учебный проект на Laravel 12, PHP 8.2+ и MySQL 8.4. Реализованы первоначальные задания 1–6, продолжение админки 1–7 и второй этап REST API: каталог, профили, токены, отзывы и оценки.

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

Схема первоначального этапа основана на заготовках миграций проекта. На этапе REST API поле users.name переименовано в fio по PDF; gender_id обязателен, birthday хранится как дата. Стандартные служебные поля Laravel сохранены. Текст Hello Admin из промежуточного шага заменён итоговой защищённой главной страницей.

## Продолжение: задания 1–7

Все разделы доступны через боковое меню после входа администратора. Из карточки фильма можно перейти к его жанрам, отзывам и оценкам.

| Задание | Реализация | Контроллер |
| --- | --- | --- |
| 1. Страны | Список, добавление, изменение, удаление | CountryController, resource без show |
| 2. Жанры | Список, добавление, изменение, мягкое удаление; родительский жанр | CategoryController, resource без show |
| 3. Фильмы | Список с фильтрами по стране и жанру, пагинация, карточка, создание, изменение, мягкое удаление | FilmController, полный resource |
| 4. Жанры фильма | Отдельные список и форма назначения; удаление связи | CategoryFilmController, вложенный resource index/create/store/destroy |
| 5. Пользователи | Активные, удалённые и все; мягкое удаление и восстановление | UserController, index/destroy/restore |
| 6. Отзывы | Все или выбранного фильма; одобрение и мягкое удаление | ReviewFilmController, index/approved/destroy |
| 7. Оценки | Все или выбранного фильма; удаление оценки | RatingFilmController, index/destroy |

Списки выводят по 15 записей на страницу. Фильтры сохраняются при переходе между страницами. Добавлены общие Blade-компоненты полей и удаления, сообщения об успешных операциях, русские ошибки валидации и подтверждение удаления.

Правила работы с данными:

- Страну нельзя удалить, пока существуют связанные фильмы, включая мягко удалённые: это сохраняет целостность внешнего ключа.
- Для жанров запрещены циклы в иерархии и удаление родителя с активными дочерними жанрами. Названия удалённых жанров остаются зарезервированными из-за уникального индекса БД.
- Один жанр нельзя назначить одному фильму дважды. Удаление связи не удаляет сам жанр и не затрагивает другие фильмы.
- Фильм требует названия, страны, длительности, года выпуска, возрастного рейтинга и HTTP/HTTPS-ссылки на видео. Ссылки на постер и Кинопоиск необязательны. Год ограничен диапазоном MySQL YEAR: 1901–2155; длительность — 1–65535 минут; возраст — 0, 6, 12, 16 или 18.
- Удаление фильма сохраняет отзывы и оценки. В модерации они доступны с пометкой удалённого фильма; автор удалённого пользователя также отображается.
- Восстановление доступно только для мягко удалённых пользователей. Удаление оценки физическое, остальных сущностей с SoftDeletes — мягкое.
- Все изменения выполняются POST/PUT/PATCH/DELETE с CSRF и auth:admin. Обычный пользователь не получает доступ к админке.

Продолжение админки не меняет схему БД. После обновления до этапа REST API выполните `php artisan migrate`: добавлена сохраняющая данные миграция профиля fio. Исходные миграции и сиды сохранены.

## REST API v1

Реализованы все 18 эндпоинтов PDF на `/api/v1`: поиск и пагинация фильмов, сортировка по названию/году/средней оценке, справочники, одобренные отзывы, регистрация/вход/выход, личный профиль, отзывы и оценки. Закрытые операции требуют Bearer-токен Sanctum; личные маршруты проверяют владельца. API всегда отвечает JSON, кроме пустых ответов 204.

- [Контракт API, примеры и правила](docs/rest-api.md)
- [Коллекция Postman](docs/kinotower.postman_collection.json)

API-пользователь регистрируется через `/api/v1/auth/signup`; учётная запись администратора для этого не используется. Токен из signup/signin передаётся как `Authorization: Bearer <token>`.

## Маршруты

| Метод | Адрес | Назначение |
| --- | --- | --- |
| GET | /admin/login | Форма входа, только для гостей |
| POST | /admin/login | Аутентификация, до 5 запросов в минуту с IP |
| GET | /admin | Обзор, только auth:admin |
| POST | /admin/logout | Выход, только auth:admin |
| resource без show | /admin/countries | CRUD стран |
| resource без show | /admin/categories | CRUD жанров |
| resource | /admin/films | Полный CRUD фильмов |
| GET, POST, DELETE | /admin/films/{film}/categories | Жанры выбранного фильма; DELETE с /{category} |
| GET | /admin/users?status=active\|deleted\|all | Пользователи по статусу |
| DELETE | /admin/users/{user} | Мягкое удаление пользователя |
| PATCH | /admin/users/{user}/restore | Восстановление пользователя |
| GET | /admin/reviews?film_id={id} | Все отзывы или отзывы фильма |
| PATCH | /admin/reviews/{review}/approved | Одобрение отзыва |
| DELETE | /admin/reviews/{review} | Мягкое удаление отзыва |
| GET | /admin/ratings?film_id={id} | Все оценки или оценки фильма |
| DELETE | /admin/ratings/{rating} | Удаление оценки |
| GET | /up | Проверка доступности приложения |

## Проверки

```bash
php artisan test
vendor/bin/pint --test
php artisan migrate:status
php artisan route:list --path=admin
php artisan route:list --path=api/v1
```

Тесты используют SQLite в памяти, не затрагивая локальную MySQL. Проверяются вход/выход, валидация, разделение guard, ограничения запросов, повторяемость сидов, связи, SoftDeletes, миграции, CRUD, фильтры, иерархия жанров, восстановление пользователей и модерация. Контракты REST API проверяют реальные Bearer-токены, права владельца, структуру JSON, сортировку по среднему рейтингу, лимиты полей, повторные оценки, отзыв токенов и перенос существующих профилей в fio. GitHub Actions запускает весь набор тестов и проверку стиля.

## Документация

[Установка](https://laravel.com/docs/12.x/installation) · [Миграции](https://laravel.com/docs/12.x/migrations) · [Сиды](https://laravel.com/docs/12.x/seeding) · [Отношения](https://laravel.com/docs/12.x/eloquent-relationships) · [Аутентификация](https://laravel.com/docs/12.x/authentication)
