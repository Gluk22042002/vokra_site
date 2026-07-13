<?php
require __DIR__ . '/../config.php';
requireCustomerLogin();

$customerId = $_SESSION['customer_id'];
$status = $_GET['status'] ?? '';

$sql = "SELECT * FROM orders WHERE customer_id = ?";
$params = [$customerId];

if ($status) {
    $sql .= " AND status = ?";
    $params[] = $status;
}
$sql .= " ORDER BY created_at DESC";

$stmt = db()->prepare($sql);
$stmt->execute($params);
$orders = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мои заказы — <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
    <div class="admin-layout">
        <aside class="admin-sidebar">
            <div class="sidebar-header">
                <a href="/" style="display:flex;align-items:center;gap:10px;text-decoration:none;">
                    <img src="/assets/img/logo.svg" alt="<?= SITE_NAME ?>" style="height:30px;width:auto;">
                    <div>
                        <div style="font-size:.95rem;font-weight:700;color:var(--text);"><?= SITE_NAME ?></div>
                        <small>Личный кабинет</small>
                    </div>
                </a>
            </div>
            <nav>
                <a href="/cabinet/"><i class="fa-solid fa-house"></i> Главная</a>
                <a href="/cabinet/orders.php" class="active"><i class="fa-solid fa-box-open"></i> Мои заказы</a>
                <a href="/cabinet/workspace.php"><i class="fa-solid fa-palette"></i> Мои принты</a>
                <a href="/cabinet/profile.php"><i class="fa-solid fa-user-gear"></i> Профиль</a>
                <a href="/cabinet/logout.php"><i class="fa-solid fa-right-from-bracket"></i> Выход</a>
            </nav>
        </aside>

        <main class="admin-content">
            <div class="admin-header">
                <h1 style="font-family:'Space Grotesk',sans-serif;"><i class="fa-solid fa-box-open" style="color:var(--accent)"></i> Мои заказы (<?= count($orders) ?>)</h1>
                <a href="/order.php" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Новый заказ</a>
            </div>

            <div style="margin-bottom:24px;display:flex;gap:10px;flex-wrap:wrap;">
                <a href="/cabinet/orders.php" class="btn <?= !$status ? 'btn-primary' : 'btn-outline' ?> btn-sm">Все</a>
                <a href="/cabinet/orders.php?status=new" class="btn <?= $status === 'new' ? 'btn-primary' : 'btn-outline' ?> btn-sm">Новые</a>
                <a href="/cabinet/orders.php?status=processing" class="btn <?= $status === 'processing' ? 'btn-primary' : 'btn-outline' ?> btn-sm">В работе</a>
                <a href="/cabinet/orders.php?status=printing" class="btn <?= $status === 'printing' ? 'btn-primary' : 'btn-outline' ?> btn-sm">Печать</a>
                <a href="/cabinet/orders.php?status=ready" class="btn <?= $status === 'ready' ? 'btn-primary' : 'btn-outline' ?> btn-sm">Готовые</a>
                <a href="/cabinet/orders.php?status=shipped" class="btn <?= $status === 'shipped' ? 'btn-primary' : 'btn-outline' ?> btn-sm">Отправленные</a>
            </div>

            <?php if (empty($orders)): ?>
            <div style="text-align:center;padding:60px 20px;background:var(--bg-card);border-radius:var(--radius-lg);border:1px solid var(--border);">
                <i class="fa-solid fa-inbox" style="font-size:2.5rem;color:var(--text3);margin-bottom:16px;display:block;"></i>
                <p style="color:var(--text2);margin-bottom:20px;">Заказов пока нет</p>
                <a href="/order.php" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Сделать первый заказ</a>
            </div>
            <?php else: ?>
            <table class="orders-table">
                <thead>
                    <tr>
                        <th>Номер</th>
                        <th>Изделие</th>
                        <th>Печать</th>
                        <th>Кол-во</th>
                        <th>Статус</th>
                        <th>Дата</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($order['order_number']) ?></strong></td>
                        <td>
                            <i class="fa-solid fa-<?= $order['order_type'] === 'clothing' ? 'shirt' : 'film' ?>" style="color:var(--accent);margin-right:4px;"></i>
                            <?= htmlspecialchars($order['product_name']) ?>
                            <?php if ($order['order_type'] === 'clothing'): ?>
                                <br><small style="color:var(--text3);"><?= htmlspecialchars($order['garment_size']) ?> / <?= htmlspecialchars($order['garment_color']) ?></small>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($order['print_size']) ?></td>
                        <td><?= $order['quantity'] ?> шт.</td>
                        <td>
                            <span class="badge badge-<?= $order['status'] ?>">
                                <i class="fa-solid fa-<?= match($order['status']) {
                                    'new' => 'sparkles',
                                    'processing' => 'gear',
                                    'printing' => 'print',
                                    'ready' => 'check-circle',
                                    'shipped' => 'truck',
                                    default => 'xmark'
                                } ?>"></i>
                                <?= match($order['status']) {
                                    'new' => 'Новый',
                                    'processing' => 'В работе',
                                    'printing' => 'Печать',
                                    'ready' => 'Готов',
                                    'shipped' => 'Отправлен',
                                    default => 'Отменён'
                                } ?>
                            </span>
                        </td>
                        <td><?= date('d.m.Y', strtotime($order['created_at'])) ?></td>
                        <td><a href="/cabinet/order.php?id=<?= $order['id'] ?>" class="btn btn-sm btn-ghost"><i class="fa-solid fa-eye"></i></a></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>
