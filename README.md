***

# Effective Mobile Task API

Проект представляет собой REST API для управления задачами, реализованный на Laravel.

## Требования

- PHP 8.x
- Composer
- База данных: SQLite или MySQL
- Web-сервер (например, Apache или встроенный сервер Laravel)


## Установка и разворачивание

### Клонирование репозитория

```bash
git clone https://gitlab.com/vova.redko/effective-mobile-task.git
cd effective-mobile-task
```


### Установка зависимостей

```bash
composer install
```


### Настройка окружения

- Создайте копию файла `.env.example` и переименуйте в `.env`:

```bash
cp .env.example .env
```

- Отредактируйте `.env`, указав параметры подключения к базе данных. Для SQLite настройте как:

```env
DB_CONNECTION=sqlite
```

### Создание базы данных (для SQLite)

Если используете SQLite, создайте файл базы данных:

```bash
touch database/database.sqlite
```


### Запуск миграций и сидеров

```bash
php artisan migrate --seed
```


### Генерация ключа приложения

```bash
php artisan key:generate
```


### Запуск сервера разработки

```bash
php artisan serve
```

API будет доступно по адресу http://127.0.0.1:8000

## Тестирование API

Для удобного тестирования API используйте коллекцию Postman:

[Коллекция Postman — Effective Mobile Task](https://www.postman.com/vladimir-4485484/effective-mobile-task/collection/rkahd50/to-do-list?action=share&source=copy-link&creator=45327731)

![Результаты работы коллекции Postman](docs/postman-results.jpg)


