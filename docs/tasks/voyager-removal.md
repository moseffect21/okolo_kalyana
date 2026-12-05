# Удаление Voyager

Отдельная задача после [переезда на Filament 3](filament-migration.md). Браться за неё, когда все ресурсы из того плана есть в Filament и проверены на существующих записях.

До этого момента Voyager остаётся на `/admin`, Filament на `/panel`. Публичный API и React-фронт не меняются.

## Что сохраняем

Колонка `users.role_id` и таблица `roles` остаются. Идентификаторы ролей не переназначаем: `SmokingRoom::getSmokingRoomData()` выбирает прокурщиков через `User::where('role_id', 1)`.

Колонки `avatar` и `settings` у пользователей тоже остаются: их читает API, когда скрывает поля в ответе.

## Шаг 1. Filament становится единственной админкой

1. В `AdminPanelProvider` переключить панель на `->path('admin')`.
2. В catch-all React в `routes/web.php` исключить префиксы `admin` и `livewire`. Префикс `panel` больше не нужен.
3. `/panel` убрать. На один релиз допустим редирект `/panel` → `/admin`.
4. Удалить `Voyager::routes()` из `routes/web.php`.
5. Отвязать `App\Models\User` от `TCG\Voyager\Models\User`. Базовый класс — `Illuminate\Foundation\Auth\User`, интерфейс — `Filament\Models\Contracts\FilamentUser`. `canAccessPanel()` по-прежнему пускает только администратора и не пускает пользователей с соцлогином.
6. Проверить вход в `/admin`, правку записи с картинкой и ответы API: `GET /api/v1/main`, статья, товар, забивка, список прокурщиков.

## Шаг 2. Пакет и код Voyager

1. Удалить `tcg/voyager` из `composer.json` и выполнить обновление зависимостей.
2. Удалить репозиторий `hooks` (`https://larapack.io`). Он был нужен только Voyager.
3. Вернуть `minimum-stability` на `stable`. Значение `dev` стояло из-за `tcg/voyager: 1.8.x-dev`.
4. Удалить `config/voyager.php` и `config/voyager-hooks.php`.
5. Удалить сидеры Voyager. `DatabaseSeeder` их не вызывает.

   `database/seeders/`:

   - `VoyagerDatabaseSeeder.php`
   - `VoyagerDummyDatabaseSeeder.php`
   - `DataTypesTableSeeder.php`
   - `DataRowsTableSeeder.php`
   - `MenusTableSeeder.php`
   - `MenuItemsTableSeeder.php`
   - `PermissionsTableSeeder.php`
   - `PermissionRoleTableSeeder.php`
   - `SettingsTableSeeder.php`
   - `TranslationsTableSeeder.php`
   - `RolesTableSeeder.php`

   `RolesTableSeeder` пишет в `roles` через модель Voyager, поэтому уходит вместе с пакетом. Саму таблицу `roles` не дропать. Если понадобится сид ролей для пустой базы, написать отдельный сидер на `App\Models` без классов `TCG\Voyager`.

   Старые копии в `database/seeds/` тоже удалить: `VoyagerDatabaseSeeder`, `VoyagerDummyDatabaseSeeder`, `DataTypesTableSeeder`, `DataRowsTableSeeder`, `MenusTableSeeder`, `MenuItemsTableSeeder`, `PermissionsTableSeeder`, `PermissionRoleTableSeeder`, `SettingsTableSeeder`, `TranslationsTableSeeder`, `RolesTableSeeder`, `UsersTableSeeder`, `CategoriesTableSeeder`, `PagesTableSeeder`, `PostsTableSeeder`.

6. По проекту не должно остаться импортов `TCG\Voyager` и вызовов `Voyager::`.

## Шаг 3. Таблицы Voyager

Делать отдельной поставкой, после того как шаг 1 и шаг 2 поработали на продакшене.

Удалить таблицы, которые обслуживали только Voyager:

- `data_types`
- `data_rows`
- `menus`
- `menu_items`
- `settings`
- `permissions`
- `permission_role`
- `translations`

Демо-таблицы Voyager `posts`, `pages`, `categories` удалять только после проверки, что приложение их не читает. В текущих контроллерах API их нет.

Не удалять `roles` и `users.role_id`.

## Критерии готовности

- `/admin` открывает Filament. Маршрута Voyager нет, пакет `tcg/voyager` не установлен.
- В коде нет импортов `TCG\Voyager`.
- Администратор входит в панель. Пользователь с соцлогином панель не открывает.
- Картинки существующих записей открываются в админке и на сайте.
- `GET /api/v1/main`, категории, товар, статья, забивка и список прокурщиков (`role_id = 1`) отвечают как до удаления.
- Catch-all React отдаёт фронт на остальных путях и не перехватывает `/admin` и `/livewire`.
- Таблица `roles` и колонка `users.role_id` на месте.
