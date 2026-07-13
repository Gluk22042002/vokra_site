# API Reference

## Общая информация

- Базовый URL: `http://localhost:8080/api/`
- Формат ответа: JSON (`Content-Type: application/json; charset=utf-8`)
- Методы: GET, POST

## Endpoints

### Создание заказа

```
POST /api/create_order.php
Content-Type: multipart/form-data
```

| Параметр | Тип | Обязательно | Описание |
|----------|-----|-------------|----------|
| order_type | string | ✅ | `clothing` или `film` |
| product_name | string | ✅ | Футболка, Худи, Майка, Поло |
| print_size | string | ✅ | A4, A3, A2 |
| quantity | int | ✅ | Количество |
| garment_size | string | для clothing | XS–3XL |
| garment_color | string | для clothing | Белый, Чёрный и т.д. |
| customer_name | string | ✅ | Имя клиента |
| customer_phone | string | ✅ | Телефон |
| customer_telegram | string | — | Telegram @username |
| customer_email | string | — | Email |
| comment | string | — | Комментарий |
| design_file | file | — | Файл дизайна |
| mockup_data | string | — | JSON из конструктора |
| mockup_front | file | — | PNG макет переда |
| mockup_back | file | — | PNG макет спины |

**Ответ (успех):**
```json
{ "success": true, "order_number": "DTF-260713-9458" }
```

**Ответ (ошибка):**
```json
{ "error": "Заполните имя и телефон" }
```

---

### Получение заказов

```
GET /api/get_orders.php
```

**Ответ:**
```json
[
    {
        "id": 1,
        "order_number": "DTF-260713-9458",
        "order_type": "clothing",
        "product_name": "Футболка",
        "print_size": "A4",
        "quantity": 1,
        "garment_size": "L",
        "garment_color": "Чёрный",
        "customer_name": "TopIFaI",
        "status": "new",
        "created_at": "2026-07-13 20:57:00"
    }
]
```

---

### Обновление заказа

```
POST /api/update_order.php
Content-Type: application/json
```

| Параметр | Тип | Описание |
|----------|-----|----------|
| order_number | string | Номер заказа |
| status | string | Новый статус |
| note | string | Заметка админа |

---

### Файлы заказа

```
GET /api/order_files.php?order=ORDER_NUMBER
```

**Ответ:**
```json
[
    { "name": "gang_sheet_A4.pdf", "size": 286554 },
    { "name": "mockup_front.png", "size": 171979 },
    { "name": "mockup_back.png", "size": 173221 }
]
```

---

### Скачивание заказа (ZIP)

```
GET /api/download_order.php?order=ORDER_NUMBER
```

Возвращает ZIP-архив со всеми файлами заказа.

---

### Генерация PDF

```
GET /api/generate_gang_sheet.php?order=ORDER_NUMBER&paper=A4
```

| Параметр | По умолчанию | Описание |
|----------|-------------|----------|
| order | — | Номер заказа (обязательно) |
| paper | A4 | Формат: A4, A3, A2, A1 |
| orientation | portrait | orientation: portrait, landscape |
| design_width | 150 | Ширина принта (мм) |
| design_height | 200 | Высота принта (мм) |
| copies | 4 | Количество копий |
| spacing | 5 | Зазор (мм) |

Возвращает PDF файл.

---

### Загрузка файлов

```
POST /api/upload.php
Content-Type: multipart/form-data
```

| Параметр | Тип | Описание |
|----------|-----|----------|
| file | file | Файл для загрузки |
| folder | string | Папка назначения |

---

### Дизайны клиента

```
GET /api/customer_designs.php
```

Возвращает список дизайн-файлов авторизованного клиента.

---

### Удаление дизайна

```
POST /api/customer_delete_design.php
Content-Type: application/json
```

| Параметр | Тип | Описание |
|----------|-----|----------|
| id | int | ID дизайна |
