# Переезд админки с Voyager на Filament 3

## Цель

Поднять Filament 3 рядом с Voyager и перенести в него все разделы админки. Устройство панели как в `CveteyaBackend`: ресурсы, страницы List / Create / Edit, группы меню. Публичный API и React-фронт не меняются. Данные остаются в текущих таблицах.

Voyager на этом этапе не удаляется. Снятие пакета, маршрутов и таблиц — отдельная задача: [voyager-removal.md](voyager-removal.md).

Ориентир по коду: `CveteyaBackend/app/Providers/Filament/AdminPanelProvider.php` и `CveteyaBackend/app/Filament/Resources/`.

Стек проекта уже подходит: Laravel 10, PHP 8.2. Обновление до Laravel 11/12 и Filament 4 в эту задачу не входит. Пакет: `filament/filament: ^3.2`.

## Текущее состояние

- Админка подключена одной строкой в `routes/web.php`: `Voyager::routes()` на префиксе `/admin`.
- Своих контроллеров, вьюх и хуков Voyager в репозитории нет. Состав форм живёт в таблицах `data_types` и `data_rows`, а не в git.
- `App\Models\User` наследует `TCG\Voyager\Models\User`.
- Публичный API зависит от Voyager только через колонку `users.role_id`. В `SmokingRoom::getSmokingRoomData()` прокурщики выбираются так: `User::where('role_id', 1)`.
- Меню, settings и media manager Voyager кодом приложения не читаются.
- В конце `routes/web.php` стоит catch-all `/{path?}` для React.

## Ограничения

- Колонку `role_id` и таблицу `roles` сохраняем. Идентификаторы ролей не переназначаем: от `role_id = 1` зависит выдача прокурщиков.
- Поля картинок (`photo`, `preview_img`, `images` и аналоги) пишем в том же виде, в каком их сейчас хранит Voyager. Перед первым `FileUpload` снять несколько реальных значений из базы и повторить этот формат. Иначе запись, сохранённая в Filament, перестанет открываться в Voyager и на сайте.
- HTML в `content` и `description` сохраняем как HTML. Для длинных текстов используем `RichEditor`.
- Две админки на время переезда работают параллельно и пишут в одни таблицы. Пока раздела нет в Filament, его правят в Voyager.

## Этап 1. Панель рядом с Voyager

Voyager остаётся на `/admin`. Filament поднимается на `/panel`.

1. Поставить `filament/filament: ^3.2`.
2. Добавить `app/Providers/Filament/AdminPanelProvider.php` и зарегистрировать его в `config/app.php` (Laravel 10, не `bootstrap/providers.php`).
3. Панель: `->id('admin')`, `->path('panel')`, `->login()`, русские подписи, `discoverResources` по `app/Filament/Resources`.
4. `User` на этом этапе всё ещё наследует модель Voyager и дополнительно реализует `Filament\Models\Contracts\FilamentUser`. Доступ в `/panel` задаёт `canAccessPanel()` по роли администратора. Соцлогин сайта (VK, Facebook, Google) в панель не пускает.
5. В catch-all React исключить префиксы `panel` и `livewire`, иначе панель не откроется и формы не сохранятся.
6. В `composer.json` в `post-autoload-dump` добавить `php artisan filament:upgrade`, как в Cveteya.
7. Проверить: `/admin` открывает Voyager, `/panel` открывает пустой Filament, логин админа работает в обеих, главная и каталог сайта отвечают как раньше.

## Этап 2. Ресурсы

Каждый ресурс — класс с `form()` и `table()`, страницы List, Create, Edit, группа и порядок в меню, русские `modelLabel` / `pluralModelLabel`. Образец простого ресурса: `CveteyaBackend/app/Filament/Resources/CategoryResource.php`.

Политики на каждый ресурс не делаем: в панель входит только администратор. Виджеты дашборда не переносим.

Перед вёрсткой форм сверить поля с живой BREAD-конфигурацией (`data_types`, `data_rows`) и со схемой миграций. В git этой конфигурации нет.

### Контент

| Ресурс | Модель | Таблица | Заметки |
|---|---|---|---|
| Статьи | `articles` | `articles` | заголовок, превью, `preview_img`, `content`, тип, slug, SEO, `show_main`, `visible`, категория `CategorMain`, автор |
| Категории контента | `CategorMain` | `categor_mains` | родитель, slug, видимость |
| Команда | `team` | `teams` | фото, описание |
| Партнёры | `partners` | `partners` | фото, slug, `show_main`, `brand_id` |

### Магазин

| Ресурс | Модель | Таблица | Заметки |
|---|---|---|---|
| Товары | `products` | `products` | описание, `content`, `attributes`, `images`, цена, slug, категория |
| Категории товаров | `product_categories` | `product_categories` | фото, slug |

### Кальянная

Один шаблон на справочники: название, slug, фото, описание, `content`, видео, ручной рейтинг, бренд там, где колонка уже есть.

| Ресурс | Модель | Таблица |
|---|---|---|
| Бренды | `Brand` | `brands` |
| Табаки | `Tobacco` | `tobaccos` |
| Чаши | `Bowls` | `bowls` |
| Кальяны | `Hookah` | `hookahs` |
| Колпаки | `HookahBlock` | `hookah_blocks` |
| Угли | `Coals` | `coals` |
| Расстановки углей | `CoalsPlacement` | `coals_placements` |
| Миксы | `Mixes` | `mixes` |

`TobaccoFiller` (`tobacco_fillers`) делаем отдельно. Это самая тяжёлая форма: бренды, табак, чаша, колпак, угли, расстановка, кальян, прокурщик, линейка, аромат, граммы, оценки, описание, `content`, фото, `video_url`, `alternative_video_url`. Связи выбираются через `Select` по существующим справочникам.

### Прочее

| Ресурс | Модель | Таблица | Заметки |
|---|---|---|---|
| Пользователи | `User` | `users` | имя, email, ник, роль, аватар. Пароль и соцполя не выкладывать в список. `role_id` редактируется явно, не через массовое заполнение |
| Таплинк | `TaplinkCategory`, `Taplink` | `taplink_categories`, `taplinks` | категория и ссылки с картинкой. Связь можно отдать Relation Manager |
| Комментарии | `comments` | `comments` | просмотр и удаление. Создание из админки не нужно |

В админку не переносим служебные и пользовательские таблицы без сценария редактирования: `likes`, `tobacco_fillers_rates`, `date_clicks`, `urls`, `buttons`, модель `categor` (создание таблицы в миграции закомментировано), демо-таблицы Voyager `posts`, `pages`, `categories`.

Группы меню: «Контент», «Магазин», «Кальянная», «Сайт».

Порядок сдачи раздела: справочники кальянной, затем забивки, контент, магазин, таплинк, пользователи и комментарии. После каждого раздела запись, открытая в Filament, должна так же открываться в Voyager и отдаваться текущим API.

## Критерии готовности

- `/admin` открывает Voyager, `/panel` открывает Filament.
- Администратор входит в обе панели. Пользователь с соцлогином Filament не открывает.
- Все ресурсы из этапа 2 создают, правят и удаляют записи. Обязательные поля и связи совпадают с тем, чем пользовались в Voyager.
- Существующие картинки открываются в обеих админках и на сайте. Новая картинка сохраняется в том же формате пути и открывается в Voyager.
- `GET /api/v1/main`, категории, товар, статья, забивка и список прокурщиков (`role_id = 1`) отвечают как до переезда.
- Catch-all React по-прежнему отдаёт фронт на остальных путях и не перехватывает `/admin`, `/panel` и `/livewire`.
- Пакет `tcg/voyager` и маршрут `Voyager::routes()` на месте.

## Вне задачи

- Удаление Voyager: пакет, маршруты, конфиг, сидеры и таблицы. Это [voyager-removal.md](voyager-removal.md).
- Смена контракта API и переименования моделей (`articles`, `products` и остальные остаются как есть).
- Перенос media manager, конструктора меню, settings, Database Manager и BREAD-конструктора Voyager.
- Матрица прав как в Cveteya, виджеты метрик, парсер товаров.
- Обновление Laravel и переход на Filament 4.
