# Перенос Kinotower на другой ноутбук

Инструкция для Windows с OSPanel. Приложение запускается на самом ноутбуке, поэтому адрес 127.0.0.1 будет обращаться к её экземпляру сервера.

## 1. Что должно быть установлено

- PHP 8.4 с pdo_mysql, pdo_sqlite, mbstring, openssl, fileinfo, dom и другими стандартными расширениями Laravel.
- MySQL 8.4. В OSPanel включите PHP 8.4 и MySQL 8.4.
- Git для отправки проекта в её GitHub.
- Bruno для проверки API.

В архиве переноса уже есть vendor с PHP-зависимостями, включая тесты. Composer и npm для первого запуска из этого архива не нужны. Если проект скачан из GitHub без vendor, сначала выполните `composer install`.

## 2. Распаковка и окружение

Распакуйте папку kinotower, например в `C:/OSPanel/home/kinotower/kinotower`. Откройте консоль OSPanel в этой папке — там, где лежит artisan. Проверьте `php -v`: должна использоваться PHP 8.4.

Создайте свой файл окружения:

```powershell
Copy-Item .env.example .env
```

В .env укажите:

```dotenv
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=mysql-8.4
DB_PORT=3306
DB_DATABASE=kinotower
DB_USERNAME=root
DB_PASSWORD=

ADMIN_EMAIL=admin@kinotower.test
ADMIN_PASSWORD=укажите-свой-пароль
```

ADMIN_PASSWORD нужно заменить своим паролем. Если у локального MySQL другие логин или пароль, укажите их в DB_USERNAME/DB_PASSWORD. Хост mysql-8.4 подходит для включённого модуля OSPanel; в другой конфигурации MySQL укажите её фактический адрес и порт.

Файла .env из исходного компьютера, сохранённых паролей, токенов и истории .git в архиве нет.

## 3. Создание базы и запуск

В phpMyAdmin, консоли MySQL или другом клиенте выполните:

```sql
CREATE DATABASE IF NOT EXISTS kinotower CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Затем в папке проекта:

```powershell
php artisan key:generate
php artisan migrate --seed
php artisan db:seed --class=DemoSeeder
php artisan serve --host=127.0.0.1 --port=8000
```

Консоль с сервером оставьте открытой. Админка: http://127.0.0.1:8000/admin. Логин — ADMIN_EMAIL, пароль — заданный ADMIN_PASSWORD.

Вторая консоль для проверок:

```powershell
php artisan test
php artisan route:list --path=api/v1
```

Миграции создадут все таблицы. DemoSeeder добавит вымышленные фильмы, пользователей, отзывы и оценки. Рабочая база исходного компьютера в архив не включается; данные воспроизводятся сидами. Фильмы используют локальные MP4 и SVG, интернет для просмотра демо-медиа не требуется.

## 4. Проверка в Bruno

Откройте в Bruno коллекцию из папки `docs/bruno/kinotower` (в ней есть bruno.json). Запускайте запросы по порядку или Run Collection.

Адрес API по умолчанию уже задан в коллекции: `http://127.0.0.1:8000/api/v1`. Выбор Local необязателен. Для другого адреса выберите Local и измените его baseUrl.

Ошибка `getaddrinfo ENOTFOUND {{baseurl}}` означает, что переменная адреса не подставилась. В обновлённой коллекции предусмотрены значения по умолчанию.

Для ручного входа пользователя API: `viewer1@demo.kinotower.test` / `DemoPass123!`. При полном прогоне коллекция создаёт отдельного временного пользователя.

## 5. Загрузка в её GitHub

Пусть она войдёт в свой GitHub и создаст **новый пустой** публичный репозиторий kinotower, без автоматически создаваемых README/.gitignore/license.

В папке проекта, в отдельной консоли:

```powershell
git init -b main
git config user.name "Её имя"
git config user.email "её-email-из-GitHub"
git add .
git commit -m "Initial Kinotower application"
git remote add origin https://github.com/HER_LOGIN/kinotower.git
git push -u origin main
```

Замените имя, email и HER_LOGIN на её данные. При запросе авторизации Git войти нужно в её аккаунт. Эти настройки user.name/user.email задаются только для этой копии проекта.

.gitignore исключает .env, vendor, node_modules, runtime-файлы и личные данные из storage. GitHub получит исходный код, composer.lock, демо-фикстуры, медиа и коллекции; PHP-зависимости из vendor загружать не требуется.

## Если что-то не запускается

- `php не распознано`: используйте консоль OSPanel с включённой PHP 8.4.
- `Unknown MySQL server host mysql-8.4`: проверьте запуск MySQL 8.4 и адрес модуля OSPanel.
- `Access denied`: исправьте DB_USERNAME/DB_PASSWORD.
- `Unknown database kinotower`: сначала создайте базу.
- `Укажите ADMIN_PASSWORD`: задайте пароль администратора в .env и повторите `php artisan db:seed`.
- `No application encryption key`: выполните `php artisan key:generate`.
- Порт 8000 занят: остановите другой сервер или запустите на другом порту, изменив APP_URL и baseUrl в Bruno.

