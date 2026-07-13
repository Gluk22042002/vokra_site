<?php
require __DIR__ . '/../config.php';
header('Content-Type: application/json; charset=utf-8');

if (!isCustomerLoggedIn()) {
    http_response_code(401);
    echo json_encode(['error' => 'Не авторизован']);
    exit;
}

$customerId = $_SESSION['customer_id'];
$designId = intval($_POST['design_id'] ?? 0);

if (!$designId) {
    echo json_encode(['error' => 'Неверный ID']);
    exit;
}

$stmt = db()->prepare("SELECT * FROM designs WHERE id = ? AND customer_id = ?");
$stmt->execute([$designId, $customerId]);
$design = $stmt->fetch();

if (!$design) {
    echo json_encode(['error' => 'Принт не найден']);
    exit;
}

if ($design['file_path'] && file_exists(__DIR__ . '/../' . $design['file_path'])) {
    unlink(__DIR__ . '/../' . $design['file_path']);
}

$stmt = db()->prepare("DELETE FROM designs WHERE id = ?");
$stmt->execute([$designId]);

echo json_encode(['success' => true]);
