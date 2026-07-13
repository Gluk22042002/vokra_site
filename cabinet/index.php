<?php
require __DIR__ . '/../config.php';
requireCustomerLogin();

$customer = currentCustomer();
$customerId = $_SESSION['customer_id'];

$stmt = db()->prepare("SELECT COUNT(*) FROM orders WHERE customer_id = ?");
$stmt->execute([$customerId]);
$total = $stmt->fetchColumn();

$stmt = db()->prepare("SELECT COUNT(*) FROM orders WHERE customer_id = ? AND status IN ('new','processing','printing')");
$stmt->execute([$customerId]);
$active = $stmt->fetchColumn();

$stmt = db()->prepare("SELECT COUNT(*) FROM orders WHERE customer_id = ? AND status IN ('ready','shipped')");
$stmt->execute([$customerId]);
$ready = $stmt->fetchColumn();

$stmt = db()->prepare("SELECT COUNT(*) FROM designs WHERE customer_id = ?");
$stmt->execute([$customerId]);
$designsCount = $stmt->fetchColumn();

$stats = ['total' => $total, 'active' => $active, 'ready' => $ready, 'designs' => $designsCount];

$recentOrders = db()->prepare("SELECT * FROM orders WHERE customer_id = ? ORDER BY created_at DESC LIMIT 5");
$recentOrders->execute([$customerId]);
$recentOrders = $recentOrders->fetchAll();

$recentDesigns = db()->prepare("SELECT * FROM designs WHERE customer_id = ? ORDER BY created_at DESC LIMIT 6");
$recentDesigns->execute([$customerId]);
$recentDesigns = $recentDesigns->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет — <?= SITE_NAME ?></title>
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
                <a href="/cabinet/" class="active"><i class="fa-solid fa-house"></i> Главная</a>
                <a href="/cabinet/orders.php"><i class="fa-solid fa-box-open"></i> Мои заказы</a>
                <a href="/cabinet/workspace.php"><i class="fa-solid fa-palette"></i> Мои принты</a>
                <a href="/cabinet/profile.php"><i class="fa-solid fa-user-gear"></i> Профиль</a>
                <a href="/cabinet/logout.php"><i class="fa-solid fa-right-from-bracket"></i> Выход</a>
            </nav>
            <div style="padding:16px 20px;border-top:1px solid var(--border);margin-top:auto;">
                <div style="display:flex;align-items:center;gap:10px;">
                    <div style="width:36px;height:36px;border-radius:50%;background:var(--accent-dim);display:flex;align-items:center;justify-content:center;color:var(--accent);font-weight:700;font-size:.9rem;">
                        <?= mb_strtoupper(mb_substr($customer['name'], 0, 1)) ?>
                    </div>
                    <div>
                        <div style="font-size:.88rem;font-weight:600;"><?= htmlspecialchars($customer['name']) ?></div>
                        <div style="font-size:.75rem;color:var(--text3);"><?= htmlspecialchars($customer['email']) ?></div>
                    </div>
                </div>
            </div>
        </aside>

        <main class="admin-content">
            <div class="admin-header">
                <div>
                    <h1 style="font-family:'Space Grotesk',sans-serif;"><i class="fa-solid fa-house" style="color:var(--accent)"></i> Добро пожаловать, <?= htmlspecialchars($customer['name']) ?>!</h1>
                    <p style="color:var(--text2);margin-top:4px;font-size:.92rem;">Управляйте заказами и принтами в одном месте</p>
                </div>
                <a href="/order.php" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Новый заказ</a>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fa-solid fa-box-open"></i></div>
                    <div class="stat-value"><?= $stats['total'] ?></div>
                    <div class="stat-label">Всего заказов</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background:rgba(230,126,34,.12);color:var(--accent)"><i class="fa-solid fa-gear"></i></div>
                    <div class="stat-value" style="color:var(--accent)"><?= $stats['active'] ?></div>
                    <div class="stat-label">В работе</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background:rgba(34,197,94,.12);color:var(--success)"><i class="fa-solid fa-check-circle"></i></div>
                    <div class="stat-value" style="color:var(--success)"><?= $stats['ready'] ?></div>
                    <div class="stat-label">Готовых</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background:rgba(168,85,247,.12);color:var(--purple)"><i class="fa-solid fa-palette"></i></div>
                    <div class="stat-value" style="color:var(--purple)"><?= $stats['designs'] ?></div>
                    <div class="stat-label">Моих принтов</div>
                </div>
            </div>

            <?php if (empty($recentOrders) && empty($recentDesigns)): ?>
            <div style="text-align:center;padding:60px 20px;background:var(--bg-card);border-radius:var(--radius-lg);border:1px solid var(--border);">
                <i class="fa-solid fa-rocket" style="font-size:3rem;color:var(--accent);opacity:.3;margin-bottom:16px;display:block;"></i>
                <h2 style="font-family:'Space Grotesk',sans-serif;margin-bottom:8px;">Начните с заказа</h2>
                <p style="color:var(--text2);margin-bottom:24px;">Загрузите дизайн и сделайте первый заказ DTF печати</p>
                <a href="/order.php" class="btn btn-primary btn-lg"><i class="fa-solid fa-arrow-right"></i> Сделать заказ</a>
            </div>
            <?php else: ?>

            <?php if (!empty($recentOrders)): ?>
            <div style="display:flex;justify-content:space-between;align-items:center;margin:28px 0 16px;">
                <h2 style="font-family:'Space Grotesk',sans-serif;font-size:1.2rem;"><i class="fa-solid fa-box-open" style="color:var(--accent);margin-right:8px;"></i> Последние заказы</h2>
                <a href="/cabinet/orders.php" class="btn btn-ghost btn-sm">Все заказы <i class="fa-solid fa-arrow-right" style="margin-left:4px;"></i></a>
            </div>
            <table class="orders-table">
                <thead>
                    <tr>
                        <th>Номер</th>
                        <th>Изделие</th>
                        <th>Кол-во</th>
                        <th>Статус</th>
                        <th>Дата</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentOrders as $order): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($order['order_number']) ?></strong></td>
                        <td>
                            <i class="fa-solid fa-<?= $order['order_type'] === 'clothing' ? 'shirt' : 'film' ?>" style="color:var(--accent);margin-right:4px;"></i>
                            <?= htmlspecialchars($order['product_name']) ?>
                        </td>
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

            <?php if (!empty($recentDesigns)): ?>
            <div style="display:flex;justify-content:space-between;align-items:center;margin:36px 0 16px;">
                <h2 style="font-family:'Space Grotesk',sans-serif;font-size:1.2rem;"><i class="fa-solid fa-palette" style="color:var(--accent);margin-right:8px;"></i> Мои принты</h2>
                <a href="/cabinet/workspace.php" class="btn btn-ghost btn-sm">Все принты <i class="fa-solid fa-arrow-right" style="margin-left:4px;"></i></a>
            </div>
            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:16px;">
                <?php foreach ($recentDesigns as $d): ?>
                <a href="/cabinet/workspace.php?id=<?= $d['id'] ?>" style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius);overflow:hidden;text-decoration:none;transition:all .3s;" onmouseover="this.style.borderColor='var(--accent)';this.style.transform='translateY(-3px)'" onmouseout="this.style.borderColor='var(--border)';this.style.transform='none'">
                    <div style="height:160px;background:var(--bg2);display:flex;align-items:center;justify-content:center;overflow:hidden;">
                        <?php if ($d['thumbnail_path']): ?>
                            <img src="/<?= htmlspecialchars($d['thumbnail_path']) ?>" alt="<?= htmlspecialchars($d['title']) ?>" style="width:100%;height:100%;object-fit:cover;">
                        <?php else: ?>
                            <i class="fa-solid fa-image" style="font-size:2rem;color:var(--text3);"></i>
                        <?php endif; ?>
                    </div>
                    <div style="padding:12px;">
                        <div style="font-size:.88rem;font-weight:600;color:var(--text);margin-bottom:4px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?= htmlspecialchars($d['title']) ?></div>
                        <div style="font-size:.78rem;color:var(--text3);"><?= htmlspecialchars($d['product_type']) ?> / <?= htmlspecialchars($d['print_size']) ?></div>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <?php endif; ?>
        </main>
    </div>
</body>
</html>
