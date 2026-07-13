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
    http_response_code(404);
    echo json_encode(['error' => 'Folder not found']);
    exit;
}

$stmt = db()->prepare("SELECT * FROM orders WHERE order_number = ?");
$stmt->execute([$orderNumber]);
$order = $stmt->fetch();

if (!$order) {
    http_response_code(404);
    echo json_encode(['error' => 'Order not found']);
    exit;
}

$zipFile = tempnam(sys_get_temp_dir(), 'dtf_') . '.zip';
$zip = new ZipArchive();
$zip->open($zipFile, ZipArchive::CREATE | ZipArchive::OVERWRITE);

$files = scandir($orderFolder);
foreach ($files as $file) {
    if ($file === '.' || $file === '..') continue;
    $filePath = $orderFolder . $file;
    if (is_file($filePath)) {
        $zip->addFile($filePath, $file);
    }
}

$zip->close();

header('Content-Type: application/zip');
header('Content-Disposition: attachment; filename="' . $orderNumber . '.zip"');
header('Content-Length: ' . filesize($zipFile));
readfile($zipFile);
unlink($zipFile);
exit;
