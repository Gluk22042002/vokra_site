# VOKRA DTF Print

Сайт для заказа DTF печати на одежду и термопереносов. Полный цикл: клиент выбирает изделие → создаёт макет в конструкторе → оформляет заказ → админ получает уведомление и формирует PDF.

---

## Быстрый старт

### Требования

- **PHP 8.3+** с расширениями: `sqlite3`, `mbstring`, `fileinfo`
- Встроенный сервер PHP (или Apache/Nginx)
- Шрифт **Arial TTF** в `font/unifont/arial.ttf`

### Запуск

```bash
# Перейти в папку проекта
cd dtf-prints

# Запустить встроенный сервер
php -S localhost:8080 -t . router.php
```

Открыть в браузере: **http://localhost:8080**

### Первый запуск

База данных `db/dtf_prints.sqlite` создаётся автоматически. Таблицы и дефолтный админ генерируются при первом обращении.

---

## Логины и пароли

### Админ-панель

| Поле | Значение |
|------|----------|
| URL | `http://localhost:8080/admin/` |
| Логин | `admin` |
| Пароль | `password` |

### Личный кабинет клиента

| Поле | Значение |
|------|----------|
| URL | `http://localhost:8080/cabinet/` |
| Регистрация | `http://localhost:8080/cabinet/register.php` |

---

## Структура проекта

```
dtf-prints/
├── index.php                  # Главная страница (лендинг)
├── order.php                  # Форма заказа
├── constructor.php            # Конструктор макетов (SVG)
├── home.php                   # Редирект на index
├── router.php                 # Роутер для встроенного сервера
├── config.php                 # Конфигурация: БД, Telegram, helpers
├── .htaccess                  # URL-rewrites (Apache)
│
├── admin/                     # Админ-панель
│   ├── index.php              # Дашборд: статистика, последние заказы
│   ├── login.php              # Вход в админку
│   ├── logout.php             # Выход
│   ├── orders.php             # Управление заказами + быстрый PDF
│   ├── gang-sheet.php         # Конструктор листа подбора
│   ├── prices.php             # Управление ценами и категориями
│   └── settings.php           # Настройки (Telegram и пр.)
│
├── cabinet/                   # Личный кабинет клиента
│   ├── index.php              # Дашборд клиента
│   ├── register.php           # Регистрация
│   ├── login.php              # Вход
│   ├── logout.php             # Выход
│   ├── orders.php             # Список заказов
│   ├── order.php              # Детали заказа + прогресс
│   ├── workspace.php          # Рабочее пространство (дизайны)
│   ├── profile.php            # Профиль
│   ├── reorder.php            # Повторный заказ (одежда)
│   └── reorder_design.php     # Повторный заказ (DTF плёнка)
│
├── api/                       # API endpoints (JSON)
│   ├── create_order.php       # POST: создание заказа
│   ├── get_orders.php         # GET: список заказов
│   ├── update_order.php       # POST: обновление статуса
│   ├── order_files.php        # GET: файлы заказа
│   ├── download_order.php     # GET: скачать ZIP заказа
│   ├── upload.php             # POST: загрузка файлов
│   ├── generate_gang_sheet.php # GET: PDF лист подбора (tFPDF)
│   ├── generate_logo.php      # GET: генерация лого для PDF
│   ├── customer_designs.php   # GET: дизайн-файлы клиента
│   └── customer_delete_design.php # POST: удаление дизайна
│
├── assets/
│   ├── css/style.css          # Тёмная тема VOKRA (#08080a + #e67e22)
│   ├── js/order.js            # Логика формы заказа + mockup
│   └── img/
│       ├── logo.svg           # Лого сайта
│       ├── logo_for_pdf.png   # Лого для PDF
│       ├── tshirt.svg         # SVG макет футболки
│       ├── hoodie.svg         # SVG макет худи
│       └── film.svg           # SVG макет плёнки
│
├── font/
│   ├── unifont/
│   │   ├── arial.ttf          # Arial Regular (для PDF кириллицы)
│   │   ├── arialbd.ttf        # Arial Bold
│   │   └── ttfonts.php        # Таблицы глифов
│   └── *.php                  # Стандартные FPDF шрифты
│
├── vendor/
│   └── tfpdf.php              # tFPDF библиотека (Unicode + TTF)
│
├── db/
│   └── schema.sql             # Схема SQLite базы данных
│
├── uploads/
│   ├── orders/                # Заказы: uploads/orders/ORDER_NUMBER/
│   └── 2026-07/               # Загрузки по месяцам
│
└── .gitignore
```

---

## Функционал

### Клиентская часть

1. **Заказ** (`order.php`)
   - Тип: Одежда с принтом / DTF плёнка
   - Параметры: изделие, размер, цвет, формат принта, количество
   - Макет: через конструктор или загрузка файла
   - Контакты: имя, телефон, Telegram, email

2. **Конструктор макетов** (`constructor.php`)
   - 7 цветов футболки (чёрный, белый, серый, синий, красный, хаки, бежевый)
   - Отдельные принты для переда и зада
   - Drag & drop позиционирование
   - Масштаб (20–200%), поворот (-180°–180°)
   - Генерация PNG макетов для PDF

3. **Личный кабинет** (`cabinet/`)
   - Регистрация / вход по email + пароль
   - Список заказов с прогрессом (Новый → В обработке → В печати → Готов)
   - Детали заказа с трекингом
   - Повторный заказ (с сохранением параметров)
   - Рабочее пространство (загрузка/удаление дизайнов)
   - Профиль

### Админ-панель

1. **Дашборд** (`admin/index.php`)
   - Статистика за 7 дней
   - Последние заказы
   - Быстрые действия

2. **Заказы** (`admin/orders.php`)
   - Список всех заказов с фильтрацией
   - Модальное окно с деталями
   - Изменение статуса и заметок
   - Кнопки: лист подбора, PDF, скачать ZIP

3. **Лист подбора** (`admin/gang-sheet.php`)
   - Конструктор раскладки принтов на листе
   - Форматы: A4, A3, A2, A1
   - Ориентация: книжная/альбомная
   - Настройки размера принта, копий, зазора
   - Предпросмотр в реальном времени

4. **PDF генерация** (`api/generate_gang_sheet.php`)
   - tFPDF + Arial TTF (полная поддержка кириллицы)
   - Показ макета перед/зад с правильными пропорциями
   - Инфо: клиент, параметры заказа, комментарий

5. **Цены** (`admin/prices.php`)
   - CRUD для цен по категориям и размерам

### Telegram уведомления

В `config.php` укажите:

```php
define('TELEGRAM_BOT_TOKEN', 'ваш_токен');
define('TELEGRAM_CHAT_ID', 'ваш_chat_id');
```

При создании заказа админ получает сообщение с подробностями.

---

## База данных

SQLite файл: `db/dtf_prints.sqlite`

### Таблицы

| Таблица | Описание |
|---------|----------|
| `orders` | Заказы (номер, тип, изделие, параметры, клиент, статус) |
| `admin_users` | Админы (логин, пароль, хэш) |
| `customers` | Клиенты (имя, email, пароль, телефон, Telegram) |
| `designs` | Дизайн-файлы клиентов |
| `price_list` | Цены (категория, размер, цена) |

### Схема

См. `db/schema.sql`. Таблицы создаются автоматически при первом запуске.

---

## Настройка

### config.php

```php
define('DB_PATH', __DIR__ . '/db/dtf_prints.sqlite');
define('SITE_NAME', 'DTF Печать');
define('UPLOAD_DIR', __DIR__ . '/uploads/');
define('MAX_FILE_SIZE', 10 * 1024 * 1024); // 10 МБ

// Telegram (опционально)
define('TELEGRAM_BOT_TOKEN', '');
define('TELEGRAM_CHAT_ID', '');
```

### Шрифты для PDF

В `font/unifont/` должны быть:
- `arial.ttf` — Arial Regular
- `arialbd.ttf` — Arial Bold
- `ttfonts.php` — таблицы глифов

Шрифты копируются из `C:\Windows\Fonts\arial*.ttf` (Windows) или аналогичного пути.

### Админ по умолчанию

Логин: `admin`, пароль: `password`. Хэш хранится в таблице `admin_users`.

---

## API endpoints

| Endpoint | Метод | Описание |
|----------|-------|----------|
| `/api/create_order.php` | POST | Создание заказа |
| `/api/get_orders.php` | GET | Список заказов |
| `/api/update_order.php` | POST | Обновление статуса |
| `/api/order_files.php` | GET | Файлы заказа |
| `/api/download_order.php` | GET | ZIP архив заказа |
| `/api/upload.php` | POST | Загрузка файлов |
| `/api/generate_gang_sheet.php` | GET | PDF лист подбора |
| `/api/customer_designs.php` | GET | Дизайны клиента |
| `/api/customer_delete_design.php` | POST | Удаление дизайна |

---

## Деплой на хостинг

1. Залить файлы на хостинг
2. Убедиться что PHP 8.3+ с `sqlite3`, `mbstring`, `fileinfo`
3. Папка `db/` должна быть доступна для записи
4. Папка `uploads/` должна быть доступна для записи
5. Для Apache: `.htaccess` уже настроен
6. Для Nginx: прописать rewrite规则 на `router.php` или `index.php`

---

## Лицензия

Проект для внутреннего использования VOKRA DTF Print Studio.
