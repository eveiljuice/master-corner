# 🎨 Уголок Мастера

> Маркетплейс изделий ручной работы — платформа, объединяющая талантливых мастеров и ценителей уникальных handmade-товаров.

![PHP](https://img.shields.io/badge/PHP-8.1+-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0+-4479A1?logo=mysql&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-Only-1572B6?logo=css3&logoColor=white)
![No JS](https://img.shields.io/badge/JavaScript-Forbidden-red)

## ✨ Особенности

- **Zero JavaScript** — весь функционал реализован на чистом CSS3
- **MVC Architecture** — чистая архитектура без фреймворков
- **PSR-4 Autoloading** — современная организация кода
- **Security First** — CSRF protection, prepared statements, XSS protection
- **File Caching** — встроенная система кеширования
- **Role-based Access** — гибкая система прав (buyer, artisan, admin)

## 🛠 Технологии

- **Backend**: PHP 8.1+ (vanilla, no frameworks)
- **Database**: MySQL 8.0+ with PDO
- **Frontend**: HTML5, CSS3 only (JS forbidden by design)
- **Архитектура**: MVC with Front Controller pattern

## 🚀 Быстрый старт

### Требования

- PHP 8.1 или выше
- MySQL 8.0 или выше
- Apache/Nginx с mod_rewrite
- Расширения PHP: `pdo`, `pdo_mysql`, `fileinfo`, `mbstring`

### Установка

1. **Клонирование репозитория**
   ```bash
   git clone <repository-url>
   cd master-corner
   ```

2. **Создание базы данных**
   ```sql
   CREATE DATABASE master_corner CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

3. **Импорт схемы**
   ```bash
   mysql -u root -p master_corner < sql/schema.sql
   ```

4. **Настройка окружения**
   
   Создайте файл `.env` или установите переменные окружения:
   ```
   DB_HOST=localhost
   DB_NAME=master_corner
   DB_USER=your_user
   DB_PASSWORD=your_password
   ```

5. **Настройка прав доступа**
   ```bash
   chmod -R 755 public/assets/uploads
   chmod -R 755 cache
   chmod -R 755 logs
   ```

6. **Настройка веб-сервера**
   
   Направьте document root на папку `public/`.

### Учётные данные по умолчанию

После импорта схемы создаётся администратор:
- **Email**: admin@example.com
- **Пароль**: admin123

**Важно**: Смените пароль после первого входа!

## 📁 Структура проекта

```
master-corner/
├── public/             # Document root
│   ├── index.php       # Front controller
│   ├── .htaccess       # Apache rewrite rules
│   └── assets/         # CSS, images, uploads
├── src/
│   ├── Controllers/    # Контроллеры
│   ├── Models/         # Модели
│   ├── Views/          # Шаблоны
│   ├── Core/           # Ядро (Router, Database, Session, Auth, etc.)
│   └── Helpers/        # Вспомогательные функции
├── config/             # Конфигурация
├── sql/                # SQL схема
├── cache/              # Кеш (создаётся автоматически)
└── logs/               # Логи (создаётся автоматически)
```

## 👥 Роли пользователей

| Роль     | Возможности |
|----------|-------------|
| Покупатель | Просмотр каталога, корзина, заказы, отзывы |
| Мастер | Всё выше + управление товарами и заказами |
| Администратор | Полный доступ к админ-панели |

## 🗺️ Основные маршруты

### Публичные
- `/` — Главная
- `/catalog` — Каталог
- `/product/{id}` — Карточка товара
- `/artisans` — Мастера
- `/about`, `/contacts`, `/delivery`, `/faq` — Информационные

### Авторизация
- `/login`, `/register`, `/logout`

### Покупатель
- `/cart` — Корзина
- `/checkout` — Оформление заказа
- `/orders` — История заказов
- `/profile` — Профиль

### Мастер
- `/workshop` — Панель мастера
- `/workshop/products` — Управление товарами
- `/workshop/orders` — Заказы

### Администратор
- `/admin` — Дашборд
- `/admin/users` — Пользователи
- `/admin/categories` — Категории
- `/admin/products` — Модерация товаров
- `/admin/orders` — Все заказы
- `/admin/reviews` — Модерация отзывов

## 🔒 Безопасность

- Prepared statements для защиты от SQL-инъекций
- htmlspecialchars() для защиты от XSS
- CSRF-токены для форм
- Безопасное хеширование паролей (password_hash)
- Валидация загружаемых файлов (MIME-type, размер)
- HTTPOnly, Secure, SameSite cookies

## ⚡ Оптимизация

- Файловое кеширование (категории, популярные товары)
- Индексы на часто используемых полях
- GZIP-сжатие через .htaccess
- Кеширование статики в браузере

## 🚀 Деплой на продакшен

1. **Отключите отладку**
   
   В `config/app.php`:
   ```php
   'debug' => false,
   ```

2. **Настройте HTTPS**
   
   Раскомментируйте редирект в `public/.htaccess`:
   ```apache
   RewriteCond %{HTTPS} off
   RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
   ```

3. **Установите права**
   ```bash
   find . -type f -exec chmod 644 {} \;
   find . -type d -exec chmod 755 {} \;
   chmod -R 775 public/assets/uploads cache logs
   ```

4. **Настройте cron для очистки кеша** (опционально)
   ```
   0 */6 * * * php /path/to/project/scripts/clear-cache.php
   ```

## 🧑‍💻 Разработка

### Запуск dev-сервера

```bash
php -S localhost:8000 -t public
```

### Очистка кеша

```bash
rm -rf cache/*.cache
```

### Проверка синтаксиса

```bash
php -l public/index.php
```

## 📝 Стиль кода

- **PSR-4** autoloading под `App\` namespace
- **Type hints** для параметров и возвращаемых значений
- **PascalCase** для классов (`ProductController`)
- **camelCase** для методов и переменных (`getByArtisan`, `$productId`)
- **snake_case** для колонок БД (`created_at`)
- **kebab-case** для URL (`/workshop/products`)

Подробнее см. [AGENTS.md](AGENTS.md)

## 🤝 Контрибьюция

1. Форк проекта
2. Создай ветку (`git checkout -b feature/amazing-feature`)
3. Коммит изменений (`git commit -m 'feat: add amazing feature'`)
4. Пуш ветки (`git push origin feature/amazing-feature`)
5. Открой Pull Request

## 📄 Лицензия

MIT License

---

**Сделано с ❤️ для мастеров и ценителей handmade**
