# TestTask

Итоговое задание:

Делаете git репозиторий и присылаете с решением:

Реализовать поиск по товарам с фильтрами
Реализовать HTTP-endpoint (например, GET /api/products), который возвращает список товаров с возможностью фильтрации и сортировки.

У товара должны быть поля:

- `id`
- `name` (string, индекс по LIKE или FULLTEXT если захочешь)
- `price` (decimal)
- `category_id` (foreign key на таблицу categories)
- `in_stock` (boolean)
- `rating` (float, 0–5)
- `created_at`
- `updated_at`

Фильтры (через query-параметры):

- `q` — поиск по подстроке в `name`
- `price_from`, `price_to`
- `category_id`
- `in_stock` (`true`/`false`)
- `rating_from`

Сортировка:

параметр `sort` с допустимыми значениями: `price_asc`, `price_desc`, `rating_desc`, `newest`.

Обязательна пагинация.

## Запуск проекта

Перед запуском нужно создать `.env` на основе примера:

```bash
cp .env.example .env
```

Сборка контейнеров:

```bash
docker compose build
```

Запуск контейнеров:

```bash
docker compose up -d
```

После запуска контейнеров нужно установить PHP-зависимости и сгенерировать ключ приложения:

```bash
docker compose exec php-fpm composer install
docker compose exec php-fpm php artisan key:generate
docker compose exec php-fpm php artisan migrate
docker compose exec php-fpm php artisan storage:link
```

Приложение после запуска доступно по адресу:

```text
http://127.0.0.1:8080
```

## API маршруты

Базовый префикс API:

```text
/api/v1
```

Маршруты продуктов:

- `GET /api/v1/products` — список продуктов
- `POST /api/v1/products` — создать продукт
- `PATCH /api/v1/products/{product}` — обновить продукт
- `DELETE /api/v1/products/{product}` — удалить продукт

Маршруты категорий:

- `GET /api/v1/categories` — список категорий
- `POST /api/v1/categories` — создать категорию
- `PATCH /api/v1/categories/{category}` — обновить категорию
- `DELETE /api/v1/categories/{category}` — удалить категорию

## Postman

В проекте есть коллекция Postman с примерами запросов:

- [TestTask.postman_collection.json](/Users/andrew/Projects/TestTask/TestTask.postman_collection.json)
