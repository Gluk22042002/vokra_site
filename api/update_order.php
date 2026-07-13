<?php
require __DIR__ . '/../config.php';
requireLogin();
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$id = intval($input['id'] ?? 0);
$status = $input['status'] ?? '';

$validStatuses = ['new', 'processing', 'printing', 'ready', 'shipped', 'cancelled'];

if (!$id || !in_array($status, $validStatuses)) {
    echo json_encode(['error' => 'Неверные параметры']);
    exit;
}

$stmt = db()->prepare("UPDATE orders SET status = ? WHERE id = ?");
$stmt->execute([$status, $id]);

echo json_encode(['success' => true]);
