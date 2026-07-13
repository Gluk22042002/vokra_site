<?php
require __DIR__ . '/../config.php';

$orderNumber = $_GET['order'] ?? '';
if (empty($orderNumber)) {
    http_response_code(400);
    echo json_encode(['error' => 'Order number required']);
    exit;
}

$orderFolder = UPLOAD_DIR . 'orders/' . $orderNumber . '/';
if (!is_dir($orderFolder)) {
    echo json_encode(['files' => []]);
    exit;
}

$files = [];
$items = scandir($orderFolder);
foreach ($items as $item) {
    if ($item === '.' || $item === '..') continue;
    $path = $orderFolder . $item;
    if (is_file($path)) {
        $files[] = [
            'name' => $item,
            'size' => filesize($path),
            'url' => '/uploads/orders/' . $orderNumber . '/' . $item,
        ];
    }
}

echo json_encode(['files' => $files]);
