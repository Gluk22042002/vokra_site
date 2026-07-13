<?php
require __DIR__ . '/../config.php';
header('Content-Type: application/json; charset=utf-8');

if (!isCustomerLoggedIn()) {
    http_response_code(401);
    echo json_encode(['error' => 'Не авторизован']);
    exit;
}

$customerId = $_SESSION['customer_id'];

$stmt = db()->prepare("SELECT * FROM designs WHERE customer_id = ? ORDER BY created_at DESC");
$stmt->execute([$customerId]);
$designs = $stmt->fetchAll();

echo json_encode(['success' => true, 'designs' => $designs]);
