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

$statusLabels = [
    'new' => 'Новый',
    'processing' => 'В работе',
    'printing' => 'Печать',
    'ready' => 'Готов',
    'shipped' => 'Отправлен',
    'cancelled' => 'Отменён',
];

$statusIcons = [
    'new' => 'sparkles',
    'processing' => 'gear',
    'printing' => 'print',
    'ready' => 'check-circle',
    'shipped' => 'truck',
    'cancelled' => 'xmark',
];

$statusSteps = ['new', 'processing', 'printing', 'ready', 'shipped'];
$currentStep = array_search($order['status'], $statusSteps);
if ($currentStep === false) $currentStep = -1;

$files = [];
$orderFolder = UPLOAD_DIR . 'orders/' . $order['order_number'] . '/';
if (is_dir($orderFolder)) {
    foreach (scandir($orderFolder) as $f) {
        if ($f === '.' || $f === '..') continue;
        $files[] = [
            'name' => $f,
            'url' => '/uploads/orders/' . $order['order_number'] . '/' . $f,
            'size' => filesize($orderFolder . $f),
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Заказ #<?= htmlspecialchars($order['order_number']) ?> — <?= SITE_NAME ?></title>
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
                <div>
                    <a href="/cabinet/orders.php" style="color:var(--text2);text-decoration:none;font-size:.88rem;display:inline-flex;align-items:center;gap:6px;margin-bottom:8px;"><i class="fa-solid fa-arrow-left"></i> Ко всем заказам</a>
                    <h1 style="font-family:'Space Grotesk',sans-serif;"><i class="fa-solid fa-box-open" style="color:var(--accent)"></i> Заказ #<?= htmlspecialchars($order['order_number']) ?></h1>
                </div>
                <?php if ($order['design_file']): ?>
                <a href="/cabinet/reorder.php?id=<?= $order['id'] ?>" class="btn btn-primary"><i class="fa-solid fa-rotate-right"></i> Перезаказать</a>
                <?php endif; ?>
            </div>

            <!-- Progress tracker -->
            <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius-lg);padding:28px 32px;margin-bottom:24px;">
                <h3 style="font-family:'Space Grotesk',sans-serif;margin-bottom:20px;font-size:1rem;"><i class="fa-solid fa-route" style="color:var(--accent);margin-right:8px;"></i> Статус заказа</h3>
                <div style="display:flex;align-items:center;justify-content:space-between;position:relative;">
                    <div style="position:absolute;top:18px;left:40px;right:40px;height:3px;background:var(--border);z-index:0;"></div>
                    <div style="position:absolute;top:18px;left:40px;width:<?= $currentStep >= 0 ? round($currentStep / (count($statusSteps)-1) * 100) : 0 ?>%;height:3px;background:linear-gradient(90deg,var(--accent),var(--accent2));z-index:1;transition:width .5s;"></div>
                    <?php foreach ($statusSteps as $i => $step): ?>
                    <div style="text-align:center;z-index:2;flex:1;">
                        <div style="width:38px;height:38px;border-radius:50%;margin:0 auto 8px;display:flex;align-items:center;justify-content:center;font-size:.9rem;
                            background:<?= $i <= $currentStep ? 'linear-gradient(135deg,var(--accent),var(--accent2))' : 'var(--bg2)' ?>;
                            border:2px solid <?= $i <= $currentStep ? 'var(--accent)' : 'var(--border)' ?>;
                            color:<?= $i <= $currentStep ? '#fff' : 'var(--text3)' ?>;
                            <?= $i === $currentStep ? 'box-shadow:0 0 20px rgba(230,126,34,.3);' : '' ?>">
                            <i class="fa-solid fa-<?= $statusIcons[$step] ?>"></i>
                        </div>
                        <div style="font-size:.75rem;font-weight:600;color:<?= $i <= $currentStep ? 'var(--text)' : 'var(--text3)' ?>"><?= $statusLabels[$step] ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div style="display:grid;grid-template-columns:2fr 1fr;gap:24px;">
                <!-- Order details -->
                <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius-lg);padding:28px 32px;">
                    <h3 style="font-family:'Space Grotesk',sans-serif;margin-bottom:20px;font-size:1rem;"><i class="fa-solid fa-circle-info" style="color:var(--accent);margin-right:8px;"></i> Детали заказа</h3>

                    <div class="detail-row"><span class="detail-label"><i class="fa-solid fa-layer-group" style="margin-right:6px;"></i>Тип:</span><span class="detail-value"><?= $order['order_type'] === 'clothing' ? 'Одежда с принтом' : 'DTF плёнка' ?></span></div>
                    <div class="detail-row"><span class="detail-label"><i class="fa-solid fa-tag" style="margin-right:6px;"></i>Изделие:</span><span class="detail-value"><?= htmlspecialchars($order['product_name']) ?></span></div>
                    <?php if ($order['order_type'] === 'clothing'): ?>
                    <div class="detail-row"><span class="detail-label"><i class="fa-solid fa-ruler" style="margin-right:6px;"></i>Размер:</span><span class="detail-value"><?= htmlspecialchars($order['garment_size']) ?></span></div>
                    <div class="detail-row"><span class="detail-label"><i class="fa-solid fa-palette" style="margin-right:6px;"></i>Цвет:</span><span class="detail-value"><?= htmlspecialchars($order['garment_color']) ?></span></div>
                    <div class="detail-row"><span class="detail-label"><i class="fa-solid fa-crosshairs" style="margin-right:6px;"></i>Место печати:</span><span class="detail-value"><?= htmlspecialchars($order['print_location']) ?></span></div>
                    <?php endif; ?>
                    <div class="detail-row"><span class="detail-label"><i class="fa-solid fa-expand" style="margin-right:6px;"></i>Размер принта:</span><span class="detail-value"><?= htmlspecialchars($order['print_size']) ?></span></div>
                    <div class="detail-row"><span class="detail-label"><i class="fa-solid fa-hashtag" style="margin-right:6px;"></i>Количество:</span><span class="detail-value"><?= $order['quantity'] ?> шт.</span></div>
                    <?php if ($order['comment']): ?>
                    <div class="detail-row"><span class="detail-label"><i class="fa-solid fa-comment" style="margin-right:6px;"></i>Комментарий:</span><span class="detail-value"><?= htmlspecialchars($order['comment']) ?></span></div>
                    <?php endif; ?>
                    <div class="detail-row"><span class="detail-label"><i class="fa-solid fa-calendar" style="margin-right:6px;"></i>Дата:</span><span class="detail-value"><?= date('d.m.Y H:i', strtotime($order['created_at'])) ?></span></div>
                </div>

                <!-- Files -->
                <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius-lg);padding:28px 32px;">
                    <h3 style="font-family:'Space Grotesk',sans-serif;margin-bottom:20px;font-size:1rem;"><i class="fa-solid fa-folder-open" style="color:var(--accent);margin-right:8px;"></i> Файлы</h3>
                    <?php if (empty($files)): ?>
                        <p style="color:var(--text3);font-size:.88rem;">Нет файлов</p>
                    <?php else: ?>
                        <?php foreach ($files as $f): ?>
                        <div class="file-list-item">
                            <a href="<?= $f['url'] ?>" target="_blank"><i class="fa-solid fa-<?= $f['name'] === 'info.txt' ? 'file-lines' : (preg_match('/\.(png|jpg|jpeg|gif|svg)$/i', $f['name']) ? 'file-image' : 'file') ?>" style="margin-right:6px;"></i> <?= htmlspecialchars($f['name']) ?></a>
                            <span class="file-size"><?= $f['size'] > 1048576 ? round($f['size']/1048576,1).' МБ' : round($f['size']/1024).' КБ' ?></span>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <?php if ($order['design_file'] && preg_match('/\.(png|jpg|jpeg|gif|svg)$/i', $order['design_file'])): ?>
            <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius-lg);padding:28px 32px;margin-top:24px;">
                <h3 style="font-family:'Space Grotesk',sans-serif;margin-bottom:20px;font-size:1rem;"><i class="fa-solid fa-image" style="color:var(--accent);margin-right:8px;"></i> Макет</h3>
                <div style="text-align:center;">
                    <img src="/<?= htmlspecialchars($order['design_file']) ?>" alt="Макет" style="max-width:100%;max-height:400px;border-radius:var(--radius);border:1px solid var(--border);">
                </div>
            </div>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>
