# Bono Dono

Bono Dono — интернет-магазин подарочных сертификатов на Laravel. В проекте есть каталог, поиск и фильтрация, карточки товаров, корзина, промокоды, бонусы, оформление заказов, отзывы, избранное, выбор города и панель администратора.

## Требования

- PHP 8.3 или новее;
- Composer 2;
- MySQL 8+ или совместимый MariaDB;
- Apache/Nginx с включённым PHP;
- расширения PHP: `mbstring`, `openssl`, `pdo`, `pdo_mysql`, `fileinfo`, `tokenizer`, `xml`, `ctype`, `json`;
- Node.js и npm — только если нужно пересобрать frontend-ресурсы.

## Установка на обычный сервер

### 1. Загрузить проект

Склонируйте репозиторий или загрузите архив проекта на сервер. Рабочая директория Laravel должна находиться отдельно от публичной директории сервера.

```bash
cd /var/www
git clone https://github.com/Qu1styy/Bono-Dono.git bono-dono
cd bono-dono
git checkout laravel-version
```

### 2. Установить PHP-зависимости

```bash
composer install --no-dev --optimize-autoloader
```

### 3. Создать файл окружения

```bash
cp .env.example .env
php artisan key:generate
```

На Windows вместо `cp` скопируйте `.env.example` в `.env` вручную.

### 4. Создать базу MySQL

Создайте пустую базу данных и пользователя с правами на неё:

```sql
CREATE DATABASE bono_dono CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Заполните `.env`:

```env
APP_NAME="Bono Dono"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://example.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bono_dono
DB_USERNAME=bono_dono_user
DB_PASSWORD=сильный_пароль

SESSION_DRIVER=database
FILESYSTEM_DISK=local
```

Не добавляйте `.env` в Git: в нём находятся пароли и ключ приложения.

### 5. Выполнить миграции

Для чистой базы с демонстрационными данными:

```bash
php artisan migrate --seed --force
```

Если база уже содержит данные, используйте только:

```bash
php artisan migrate --force
```

### 6. Настроить публичную директорию

Document Root домена должен указывать именно на:

```text
/var/www/bono-dono/public
```

Нельзя указывать Document Root на корень проекта: тогда могут стать доступны `.env`, `app`, `config` и другие служебные файлы.

Для Apache нужен файл `public/.htaccess` и разрешение переопределений:

```apache
<Directory /var/www/bono-dono/public>
    AllowOverride All
    Require all granted
</Directory>
```

После изменения конфигурации перезапустите Apache:

```bash
sudo systemctl reload apache2
```

### 7. Права на папки

Laravel должен иметь право записи в `storage`, `bootstrap/cache` и `public/uploads`:

```bash
sudo chown -R www-data:www-data storage bootstrap/cache public/uploads
sudo chmod -R 775 storage bootstrap/cache public/uploads
```

Папка `public/uploads/products` создаётся автоматически при первой загрузке картинки товара.

### 8. Очистить кэш и оптимизировать приложение

```bash
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## Локальный запуск в XAMPP

1. Поместите проект в `C:\xampp\htdocs`.
2. Запустите Apache и MySQL.
3. Создайте базу `bono_dono` в phpMyAdmin.
4. Настройте `.env` на MySQL.
5. Выполните:

```powershell
cd C:\xampp\htdocs
& C:\xampp\php\php.exe artisan migrate --seed
& C:\xampp\php\php.exe artisan optimize:clear
```

Для Apache желательно настроить Document Root на `C:\xampp\htdocs\public`.

## Демо-доступ после `migrate --seed`

Администратор:

```text
Email: admin@bonodono.ru
Пароль: admin123
```

Тестовый пользователь:

```text
Email: artem@example.ru
Пароль: password123
```

После установки на реальном сервере обязательно смените демонстрационные пароли.

## Возможности администратора

- просмотр заказов;
- изменение статуса заказа;
- добавление товаров и загрузка изображений;
- удаление товаров;
- добавление и удаление новостей.

## Полезные команды

```bash
php artisan migrate:status
php artisan migrate
php artisan optimize:clear
php artisan test
```

Если появляется ошибка `Unknown database`, проверьте, что MySQL запущен, база существует, а значения `DB_*` в `.env` совпадают с настройками сервера.

Если появляется ошибка `No application encryption key has been specified`, выполните:

```bash
php artisan key:generate
```
