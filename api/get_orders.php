<?php
require __DIR__ . '/../config.php';
header('Content-Type: application/json; charset=utf-8');

$action = $_GET['action'] ?? '';

if ($action === 'list') {
    $status = $_GET['status'] ?? '';
    $search = $_GET['search'] ?? '';

    $sql = "SELECT * FROM orders WHERE 1=1";
    $params = [];

    if ($status) {
        $sql .= " AND status = ?";
        $params[] = $status;
    }

    if ($search) {
        $sql .= " AND (order_number LIKE ? OR customer_name LIKE ? OR customer_phone LIKE ?)";
        $params[] = "%{$search}%";
        $params[] = "%{$search}%";
        $params[] = "%{$search}%";
    }

    $sql .= " ORDER BY created_at DESC";

    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    $orders = $stmt->fetchAll();

    echo json_encode(['success' => true, 'orders' => $orders]);

} elseif ($action === 'stats') {
    $total = db()->query("SELECT COUNT(*) FROM orders")->fetchColumn();
    $new = db()->query("SELECT COUNT(*) FROM orders WHERE status = 'new'")->fetchColumn();
    $processing = db()->query("SELECT COUNT(*) FROM orders WHERE status IN ('processing', 'printing')")->fetchColumn();
    $ready = db()->query("SELECT COUNT(*) FROM orders WHERE status = 'ready'")->fetchColumn();

    echo json_encode([
        'success' => true,
        'total' => (int)$total,
        'new' => (int)$new,
        'processing' => (int)$processing,
        'ready' => (int)$ready,
    ]);

} elseif ($action === 'detail') {
    $id = intval($_GET['id'] ?? 0);
    $stmt = db()->prepare("SELECT * FROM orders WHERE id = ?");
    $stmt->execute([$id]);
    $order = $stmt->fetch();

    if (!$order) {
        echo json_encode(['error' => 'Заказ не найден']);
        exit;
    }

    echo json_encode(['success' => true, 'order' => $order]);

} else {
    echo json_encode(['error' => 'Unknown action']);
}
