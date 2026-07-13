<?php
require __DIR__ . '/../config.php';
requireCustomerLogin();

$customerId = $_SESSION['customer_id'];
$orderId = intval($_GET['id'] ?? 0);

$stmt = db()->prepare("SELECT * FROM orders WHERE id = ? AND customer_id = ?");
$stmt->execute([$orderId, $customerId]);
$order = $stmt->fetch();

if (!$order) {
    redirect('/cabinet/orders.php');
}

$data = [
    'order_type' => $order['order_type'],
    'product_name' => $order['product_name'],
    'garment_size' => $order['garment_size'],
    'garment_color' => $order['garment_color'],
    'print_size' => $order['print_size'],
    'print_location' => $order['print_location'],
    'quantity' => $order['quantity'],
    'customer_name' => $order['customer_name'],
    'customer_phone' => $order['customer_phone'],
    'customer_telegram' => $order['customer_telegram'],
    'customer_email' => $order['customer_email'],
];

redirect('/order.php?reorder_data=' . urlencode(json_encode($data)));
