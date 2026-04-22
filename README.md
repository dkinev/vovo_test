# 📦 Test API (Laravel 12, DDD)

Тестовое задание: REST API для фильтрации товаров.

---

# 🚀 Особенности реализации

## 🧠 Архитектура (DDD)

Проект реализован с использованием Domain-Driven Design:

```
Domains/
├── Catalog/
    ├── Services
    ├── Repositories

└── Product/ 
    ├── Services
    ├── Repositories (с интерфейсами)
    └── DTO
```

- Контроллеры — тонкие
- Бизнес-логика — в Services
- Доступ к данным — через Repository + Interface
- DTO используется для возврата данных из домена

---

## 🌐 REST API

Базовый путь:


/api/{имя ендпоинта}

Можно добавить **версионирование** и в контроллере разделение на **CQRS**


### Основные endpoints:

- `GET /products`

Swagger в папке /swagger под версией **OpenAPI v.2**

---

## ⚡ Rate limiting

Запрос товаров ограничен:


не более 10 запросов в минуту на IP


---

## ❗ Единая обработка ошибок (Laravel 12)

Реализована через:


bootstrap/app.php → withExceptions()


Формат ответа:

```json
{
  "error": "validation_error",
  "message": "Validation failed",
  "details": {}
}
```

Обрабатываются:

ValidationException → 422
DomainException → 400
HttpException → корректный код
fallback → 500

---

## 🧾 Валидация

Используются **FormRequest**:

`ProductIndexRequest`

---

## 📚 Swagger (OpenAPI v2)

**Документация**:

`./swagger/swagger.yaml`

**Содержит:**

- все endpoints
- request/response схемы
- примеры
- коды ошибок

Коллекция **Postman** для проверки:

`./swagger/postman_collection.json` - набор для PostMan

---

## 🐳 Docker

Проект полностью разворачивается через Docker:

* app (PHP)
* db (основная БД)
* db_test (тестовая БД)
* redis

## ⚙️ Установка и запуск

1. Клонирование
```
   git clone git@github.com:dkinev/vovo_test.git
   cd vovo_test
```   
2. Запуск Docker
```
    docker-compose up -d --build
```
3. Установка зависимостей
```
   docker-compose exec -it app composer install
```
4. Настройка окружения
```
   cp .env.example .env
```
5. Генерация ключа
```
    docker-compose exec app php artisan key:generate
```    
6. Миграции
```
   docker-compose exec app php artisan migrate
``` 
или
```
    make migrate
```
7. Сидирование
```
   docker-compose exec app php artisan db:seed
```
или
```
    make seed
```
--

##   🧪 Запуск тестов

**Stan**:
```
    composer stan
```

**Code style**:
```
    composer cs
```

---

##  Пример запроса

   Получение товаров по фильтру/сортировке/пагинации

```
curl -X GET "http://localhost:8080/api/products \
?q=iphone \
&price_from=100 \
&price_to=2000 \
&category_id=3 \
&in_stock=true \
&rating_from=4 \
&sort=price_desc \
&page=1 \
&per_page=20" \
-H "Accept: application/json"
```
