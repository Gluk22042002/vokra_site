<?php
require __DIR__ . '/../config.php';
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

if (!isset($_FILES['file'])) {
    echo json_encode(['error' => 'Файл не загружен']);
    exit;
}

$file = $_FILES['file'];
$ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

if (!in_array($ext, ALLOWED_EXTENSIONS)) {
    echo json_encode(['error' => 'Недопустимый формат']);
    exit;
}

if ($file['size'] > MAX_FILE_SIZE) {
    echo json_encode(['error' => 'Файл слишком большой']);
    exit;
}

$uploadDir = UPLOAD_DIR . date('Y-m') . '/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

$newFilename = uniqid('design_') . '.' . $ext;
$filePath = $uploadDir . $newFilename;
move_uploaded_file($file['tmp_name'], $filePath);

echo json_encode([
    'success' => true,
    'path' => 'uploads/' . date('Y-m') . '/' . $newFilename,
    'name' => $file['name'],
]);
