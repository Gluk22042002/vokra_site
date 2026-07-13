<?php
require __DIR__ . '/../config.php';
requireCustomerLogin();

$customerId = $_SESSION['customer_id'];
$designId = intval($_GET['id'] ?? 0);

$stmt = db()->prepare("SELECT * FROM designs WHERE id = ? AND customer_id = ?");
$stmt->execute([$designId, $customerId]);
$design = $stmt->fetch();

if (!$design) {
    redirect('/cabinet/workspace.php');
}

$data = [
    'order_type' => 'clothing',
    'product_name' => $design['product_type'],
    'print_size' => $design['print_size'],
    'quantity' => 1,
    'customer_name' => $_SESSION['customer_name'] ?? '',
];

redirect('/order.php?reorder_data=' . urlencode(json_encode($data)));
