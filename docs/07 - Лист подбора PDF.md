# Лист подбора PDF

> [!example] Скриншот PDF
> ![[assets/screenshots/gang-sheet-pdf.png]]

> [!example] Скриншот: Конструктор листа
> ![[assets/screenshots/gang-sheet-constructor.png]]

## Описание

PDF-документ с макетом изделия (перед/зад), информацией о клиенте и параметрах заказа.

## Генерация

### API endpoint

```
GET /api/generate_gang_sheet.php?order=ORDER_NUMBER&paper=A4
```

### Из админки

1. Открыть заказ
2. Нажать "Лист подбора" или "Сгенерировать PDF"
3. PDF открывается в новой вкладке / скачивается

## Содержимое PDF

### Шапка
```
┌─────────────────────────────────────┐
│  [VOKRA logo]     ЗАКАЗ #DTF-XXXX  │
│                   dd.mm.YYYY HH:mm  │
└─────────────────────────────────────┘
```

### Информация (2 колонки)

| КЛИЕНТ | ПАРАМЕТРЫ |
|--------|-----------|
| Имя | Изделие: Футболка |
| Тел: +7... | Цвет: Чёрный |
| Telegram: @... | Размер: L · Принт: A4 |
| | Кол-во: 1 шт. · Место: Перед |

### Макет изделия

```
┌──────────────────┬──────────────────┐
│ ПЕРЕД (ЛИЦЕВАЯ)  │ СПИНА (ОБРАТНАЯ) │
│                  │                  │
│  [mockup_front]  │  [mockup_back]   │
│                  │                  │
└──────────────────┴──────────────────┘
```

- Синяя полоса = перед
- Красная полоса = спина
- Изображения с сохранением пропорций (fitImage)

### Футер
```
VOKRA DTF Print Studio | dd.mm.YYYY | ORDER | Product | Color | Size
```

## Технические детали

| Параметр | Значение |
|----------|----------|
| Библиотека | tFPDF |
| Шрифт | Arial TTF (regular + bold) |
| Формат | A4 (по умолчанию) |
| Ориентация | Книжная |
| Кириллица | ✅ Полная поддержка |

### Код генерации

```php
// api/generate_gang_sheet.php
define('FPDF_FONTPATH', __DIR__ . '/../font/');
require __DIR__ . '/../vendor/tfpdf.php';

$pdf = new GangSheetPDF('P', 'mm', 'A4');
$pdf->AddFont('Arial', '', 'arial.ttf', true);
$pdf->AddFont('Arial', 'B', 'arialbd.ttf', true);

// fitImage() — вписывает с сохранением пропорций
function fitImage($pdf, $imgPath, $boxX, $boxY, $boxW, $boxH) {
    $size = getimagesize($imgPath);
    $ratio = $size[0] / $size[1];
    // ... calculation ...
    $pdf->Image($imgPath, $x, $y, $w, $h);
}
```

## Файлы

```
uploads/orders/ORDER_NUMBER/
├── gang_sheet_A4.pdf    — Сгенерированный PDF
├── mockup_front.png     — Макет переда
├── mockup_back.png      — Макет спины
├── mockup.json          — Данные макета
├── info.txt             — Информация о заказе
└── design.*             — Исходный файл дизайна (если есть)
```
