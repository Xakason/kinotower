# Правила проекта

- Валидация входящих данных должна находиться в отдельных Form Request-классах в `app/Http/Requests`, включая query-параметры и проверки связанных данных через `after()`.
- Не добавлять `$request->validate()`, `Validator::make()`, массивы правил или `ValidationException` в контроллеры. Контроллер получает типизированный Form Request и использует `validated()` / `safe()`.
- Сохранять контракты `/api/v1`: JSON, статусы HTTP, Bearer-токены и проверку владельца личных данных.
- Демо-данные хранить отдельно в `database/fixtures/demo` и загружать через `DemoSeeder`, не включая их в обычный `DatabaseSeeder`.
- После изменений выполнять подходящие feature-тесты и `vendor/bin/pint --test`. Коллекция Bruno находится в `docs/bruno/kinotower`.
