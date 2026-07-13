<?php
require __DIR__ . '/../config.php';
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$orderType = $_POST['order_type'] ?? '';
$productName = $_POST['product_name'] ?? '';
$printLocation = $_POST['print_location'] ?? '';

if (empty($printLocation) && $orderType === 'clothing') {
    if (!empty($mockupData)) {
        $md = json_decode($mockupData, true);
        $hasFront = !empty($md['front']);
        $hasBack = !empty($md['back']);
        if ($hasFront && $hasBack) {
            $printLocation = 'Перед + Спина';
        } elseif ($hasFront) {
            $printLocation = 'Перед';
        } elseif ($hasBack) {
            $printLocation = 'Спина';
        }
    }
    if (empty($printLocation)) {
        $printLocation = 'Перед';
    }
}
$printSize = $_POST['print_size'] ?? '';
$quantity = max(1, intval($_POST['quantity'] ?? 1));
$garmentSize = $_POST['garment_size'] ?? '';
$garmentColor = $_POST['garment_color'] ?? '';
$customerName = trim($_POST['customer_name'] ?? '');
$customerPhone = trim($_POST['customer_phone'] ?? '');
$customerTelegram = trim($_POST['customer_telegram'] ?? '');
$customerEmail = trim($_POST['customer_email'] ?? '');
$comment = trim($_POST['comment'] ?? '');
$mockupData = $_POST['mockup_data'] ?? '';

if (empty($customerName) || empty($customerPhone)) {
    echo json_encode(['error' => 'Заполните имя и телефон']);
    exit;
}

if (!in_array($orderType, ['clothing', 'film'])) {
    echo json_encode(['error' => 'Неверный тип заказа']);
    exit;
}

$orderNumber = generateOrderNumber();

$orderFolder = UPLOAD_DIR . 'orders/' . $orderNumber . '/';
if (!is_dir($orderFolder)) {
    mkdir($orderFolder, 0755, true);
}

$designFile = null;
$originalFilename = null;
if (isset($_FILES['design_file']) && $_FILES['design_file']['error'] === UPLOAD_ERR_OK) {
    $file = $_FILES['design_file'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($ext, ALLOWED_EXTENSIONS)) {
        echo json_encode(['error' => 'Недопустимый формат файла. Разрешены: ' . implode(', ', ALLOWED_EXTENSIONS)]);
        exit;
    }

    if ($file['size'] > MAX_FILE_SIZE) {
        echo json_encode(['error' => 'Файл слишком большой (максимум 10 МБ)']);
        exit;
    }

    $originalFilename = $file['name'];
    $savedFilename = 'design.' . $ext;
    $designFile = 'uploads/orders/' . $orderNumber . '/' . $savedFilename;
    move_uploaded_file($file['tmp_name'], $orderFolder . $savedFilename);
}

$customerId = $_SESSION['customer_id'] ?? null;

$stmt = db()->prepare("
    INSERT INTO orders (order_number, order_type, product_name, print_location, print_size, quantity, garment_size, garment_color, customer_name, customer_phone, customer_telegram, customer_email, design_file, comment, customer_id)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");
$stmt->execute([
    $orderNumber,
    $orderType,
    $productName,
    $printLocation,
    $printSize,
    $quantity,
    $garmentSize,
    $garmentColor,
    $customerName,
    $customerPhone,
    $customerTelegram,
    $customerEmail,
    $designFile,
    $comment,
    $customerId
]);

if ($customerId && $designFile) {
    $title = $productName . ' — ' . $printSize;
    $stmt = db()->prepare("INSERT INTO designs (customer_id, title, file_path, print_size, product_type) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$customerId, $title, $designFile, $printSize, $productName]);
}

$orderTypeLabel = $orderType === 'clothing' ? 'Одежда' : 'DTF плёнка';

$info = "=== ЗАКАЗ #{$orderNumber} ===\n";
$info .= "Дата: " . date('d.m.Y H:i:s') . "\n\n";
$info .= "--- ПАРАМЕТРЫ ---\n";
$info .= "Тип: {$orderTypeLabel}\n";
$info .= "Изделие: {$productName}\n";

if ($orderType === 'clothing') {
    $info .= "Размер одежды: {$garmentSize}\n";
    $info .= "Цвет: {$garmentColor}\n";
    $info .= "Место печати: {$printLocation}\n";
}

$info .= "Размер принта: {$printSize}\n";
$info .= "Количество: {$quantity}\n\n";
$info .= "--- КЛИЕНТ ---\n";
$info .= "Имя: {$customerName}\n";
$info .= "Телефон: {$customerPhone}\n";
if ($customerTelegram) $info .= "Telegram: {$customerTelegram}\n";
if ($customerEmail) $info .= "Email: {$customerEmail}\n";
if ($comment) $info .= "\n--- КОММЕНТАРИЙ ---\n{$comment}\n";
if ($originalFilename) $info .= "\n--- ФАЙЛ ---\nОригинальное имя: {$originalFilename}\n";
if ($mockupData) $info .= "\n--- МАКЕТ ---\n{$mockupData}\n";

file_put_contents($orderFolder . 'info.txt', $info);

if ($mockupData) {
    file_put_contents($orderFolder . 'mockup.json', $mockupData);
    // Save mockup PNGs uploaded from constructor
    foreach (['front', 'back'] as $side) {
        $key = 'mockup_' . $side;
        if (isset($_FILES[$key]) && $_FILES[$key]['error'] === UPLOAD_ERR_OK) {
            move_uploaded_file($_FILES[$key]['tmp_name'], $orderFolder . 'mockup_' . $side . '.png');
        }
    }
}

$telegramMsg = "🆕 <b>Новый заказ #{$orderNumber}</b>\n\n";
$telegramMsg .= "📋 Тип: {$orderTypeLabel}\n";
$telegramMsg .= "👕 Изделие: {$productName}\n";

if ($orderType === 'clothing') {
    $telegramMsg .= "📏 Размер: {$garmentSize}\n";
    $telegramMsg .= "🎨 Цвет: {$garmentColor}\n";
    $telegramMsg .= "📍 Место печати: {$printLocation}\n";
}

$telegramMsg .= "📐 Размер принта: {$printSize}\n";
$telegramMsg .= "🔢 Количество: {$quantity}\n";
$telegramMsg .= "\n👤 Клиент: {$customerName}\n";
$telegramMsg .= "📞 Телефон: {$customerPhone}\n";

if ($customerTelegram) {
    $telegramMsg .= "💬 Telegram: {$customerTelegram}\n";
}
if ($customerEmail) {
    $telegramMsg .= "📧 Email: {$customerEmail}\n";
}
if ($comment) {
    $telegramMsg .= "\n💬 Комментарий: {$comment}\n";
}

sendTelegramNotification($telegramMsg);

echo json_encode([
    'success' => true,
    'order_number' => $orderNumber,
]);
