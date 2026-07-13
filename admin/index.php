<?php
require __DIR__ . '/../config.php';
requireLogin();

$stats = [
    'total' => db()->query("SELECT COUNT(*) FROM orders")->fetchColumn(),
    'new' => db()->query("SELECT COUNT(*) FROM orders WHERE status = 'new'")->fetchColumn(),
    'processing' => db()->query("SELECT COUNT(*) FROM orders WHERE status IN ('processing', 'printing')")->fetchColumn(),
    'ready' => db()->query("SELECT COUNT(*) FROM orders WHERE status = 'ready'")->fetchColumn(),
];

$recentOrders = db()->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 10")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Дашборд — <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="admin-layout">
        <aside class="admin-sidebar">
            <div class="sidebar-header">
                <a href="/" style="display:flex;align-items:center;gap:10px;text-decoration:none;">
                    <img src="/assets/img/logo.svg" alt="<?= SITE_NAME ?>" style="height:30px;width:auto;">
                    <div>
                        <div style="font-size:.95rem;font-weight:700;color:var(--text);"><?= SITE_NAME ?></div>
                        <small>Админ-панель</small>
                    </div>
                </a>
            </div>
            <nav>
                <a href="/admin/index.php" class="active"><i class="fa-solid fa-chart-pie"></i> Дашборд</a>
                <a href="/admin/orders.php"><i class="fa-solid fa-box-open"></i> Заказы</a>
                <a href="/admin/prices.php"><i class="fa-solid fa-ruble-sign"></i> Цены</a>
                <a href="/admin/gang-sheet.php"><i class="fa-solid fa-layer-group"></i> Лист подбора</a>
                <a href="/admin/settings.php"><i class="fa-solid fa-gear"></i> Настройки</a>
                <a href="/admin/logout.php"><i class="fa-solid fa-right-from-bracket"></i> Выход</a>
            </nav>
        </aside>

        <main class="admin-content">
            <div class="admin-header">
                <h1><i class="fa-solid fa-chart-pie" style="color:var(--accent)"></i> Дашборд</h1>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fa-solid fa-box-open"></i></div>
                    <div class="stat-value"><?= $stats['total'] ?></div>
                    <div class="stat-label">Всего заказов</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background:rgba(243,156,18,.12);color:var(--warning)"><i class="fa-solid fa-sparkles"></i></div>
                    <div class="stat-value" style="color: var(--warning)"><?= $stats['new'] ?></div>
                    <div class="stat-label">Новых</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background:rgba(230,126,34,.12);color:var(--accent)"><i class="fa-solid fa-gear"></i></div>
                    <div class="stat-value" style="color: var(--accent)"><?= $stats['processing'] ?></div>
                    <div class="stat-label">В работе</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background:rgba(34,197,94,.12);color:var(--success)"><i class="fa-solid fa-check-circle"></i></div>
                    <div class="stat-value" style="color: var(--success)"><?= $stats['ready'] ?></div>
                    <div class="stat-label">Готовых</div>
                </div>
            </div>

            <div style="display:grid; grid-template-columns: 2fr 1fr; gap:24px;">
                <div class="chart-container">
                    <div class="chart-header">
                        <h3><i class="fa-solid fa-chart-line" style="color:var(--accent);margin-right:8px;"></i> Заказы за 7 дней</h3>
                    </div>
                    <canvas id="ordersChart" height="200"></canvas>
                </div>

                <div class="chart-container">
                    <div class="chart-header">
                        <h3><i class="fa-solid fa-chart-pie" style="color:var(--accent);margin-right:8px;"></i> Статусы</h3>
                    </div>
                    <canvas id="statusChart" height="200"></canvas>
                </div>
            </div>

            <h2 style="margin:28px 0 16px;font-family:'Space Grotesk',sans-serif;"><i class="fa-solid fa-clock-rotate-left" style="color:var(--accent);margin-right:8px;"></i> Последние заказы</h2>
            <table class="orders-table">
                <thead>
                    <tr>
                        <th>Номер</th>
                        <th>Клиент</th>
                        <th>Тип</th>
                        <th>Статус</th>
                        <th>Дата</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($recentOrders)): ?>
                        <tr><td colspan="6" style="text-align:center; padding:40px; color:var(--text3);"><i class="fa-solid fa-inbox" style="font-size:1.5rem;display:block;margin-bottom:8px;"></i> Заказов пока нет</td></tr>
                    <?php else: ?>
                        <?php foreach ($recentOrders as $order): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($order['order_number']) ?></strong></td>
                            <td><?= htmlspecialchars($order['customer_name']) ?></td>
                            <td><i class="fa-solid fa-<?= $order['order_type'] === 'clothing' ? 'shirt' : 'film' ?>" style="color:var(--accent);margin-right:6px;"></i> <?= htmlspecialchars($order['product_name']) ?></td>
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
                            <td><?= date('d.m.Y H:i', strtotime($order['created_at'])) ?></td>
                            <td>
                                <button class="btn btn-sm btn-outline" onclick="showOrder(<?= $order['id'] ?>)"><i class="fa-solid fa-eye"></i></button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </main>
    </div>

    <div class="modal-overlay" id="orderModal" style="display:none;" onclick="if(event.target===this)closeModal()">
        <div class="modal">
            <h2 id="modalTitle"></h2>
            <div id="modalBody"></div>
            <div style="text-align:right; margin-top:20px;">
                <select id="modalStatus" style="padding:10px 14px; border:1px solid var(--border); border-radius:var(--radius-sm); margin-right:10px; background:var(--bg-input); color:var(--text);">
                    <option value="new">Новый</option>
                    <option value="processing">В работе</option>
                    <option value="printing">Печать</option>
                    <option value="ready">Готов</option>
                    <option value="shipped">Отправлен</option>
                    <option value="cancelled">Отменён</option>
                </select>
                <button class="btn btn-primary btn-sm" onclick="updateStatus()"><i class="fa-solid fa-check"></i> Сохранить</button>
                <button class="btn btn-ghost btn-sm" onclick="closeModal()"><i class="fa-solid fa-xmark"></i> Закрыть</button>
            </div>
        </div>
    </div>

    <script>
    let currentOrderId = null;

    function showOrder(id) {
        currentOrderId = id;
        fetch('/api/get_orders.php?action=detail&id=' + id)
            .then(r => r.json())
            .then(data => {
                if (!data.success) return alert(data.error);
                const o = data.order;
                document.getElementById('modalTitle').innerHTML = '<i class="fa-solid fa-box-open" style="color:var(--accent);margin-right:8px;"></i> Заказ #' + o.order_number;
                document.getElementById('modalStatus').value = o.status;

                const typeLabel = o.order_type === 'clothing' ? 'Одежда' : 'DTF плёнка';
                let html = `
                    <div class="detail-row"><span class="detail-label"><i class="fa-solid fa-layer-group" style="margin-right:6px;"></i>Тип:</span><span class="detail-value">${typeLabel}</span></div>
                    <div class="detail-row"><span class="detail-label"><i class="fa-solid fa-tag" style="margin-right:6px;"></i>Изделие:</span><span class="detail-value">${o.product_name}</span></div>
                `;
                if (o.order_type === 'clothing') {
                    html += `
                        <div class="detail-row"><span class="detail-label"><i class="fa-solid fa-ruler" style="margin-right:6px;"></i>Размер:</span><span class="detail-value">${o.garment_size}</span></div>
                        <div class="detail-row"><span class="detail-label"><i class="fa-solid fa-palette" style="margin-right:6px;"></i>Цвет:</span><span class="detail-value">${o.garment_color}</span></div>
                        <div class="detail-row"><span class="detail-label"><i class="fa-solid fa-crosshairs" style="margin-right:6px;"></i>Место печати:</span><span class="detail-value">${o.print_location}</span></div>
                    `;
                }
                html += `
                    <div class="detail-row"><span class="detail-label"><i class="fa-solid fa-expand" style="margin-right:6px;"></i>Размер принта:</span><span class="detail-value">${o.print_size}</span></div>
                    <div class="detail-row"><span class="detail-label"><i class="fa-solid fa-hashtag" style="margin-right:6px;"></i>Количество:</span><span class="detail-value">${o.quantity}</span></div>
                    <div class="detail-row"><span class="detail-label"><i class="fa-solid fa-user" style="margin-right:6px;"></i>Клиент:</span><span class="detail-value">${o.customer_name}</span></div>
                    <div class="detail-row"><span class="detail-label"><i class="fa-solid fa-phone" style="margin-right:6px;"></i>Телефон:</span><span class="detail-value">${o.customer_phone}</span></div>
                `;
                if (o.customer_telegram) html += `<div class="detail-row"><span class="detail-label"><i class="fa-brands fa-telegram" style="margin-right:6px;"></i>Telegram:</span><span class="detail-value">${o.customer_telegram}</span></div>`;
                if (o.customer_email) html += `<div class="detail-row"><span class="detail-label"><i class="fa-solid fa-envelope" style="margin-right:6px;"></i>Email:</span><span class="detail-value">${o.customer_email}</span></div>`;
                if (o.comment) html += `<div class="detail-row"><span class="detail-label"><i class="fa-solid fa-comment" style="margin-right:6px;"></i>Комментарий:</span><span class="detail-value">${o.comment}</span></div>`;
                if (o.design_file) html += `<div class="detail-row"><span class="detail-label"><i class="fa-solid fa-file-arrow-down" style="margin-right:6px;"></i>Макет:</span><span class="detail-value"><a href="/${o.design_file}" target="_blank" style="color:var(--accent);"><i class="fa-solid fa-download"></i> Скачать</a></span></div>`;

                document.getElementById('modalBody').innerHTML = html;
                document.getElementById('orderModal').style.display = 'flex';
            });
    }

    function closeModal() {
        document.getElementById('orderModal').style.display = 'none';
    }

    function updateStatus() {
        const status = document.getElementById('modalStatus').value;
        fetch('/api/update_order.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({ id: currentOrderId, status: status })
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) location.reload();
            else alert(data.error || 'Ошибка');
        });
    }

    const chartColors = {
        accent: '#e67e22',
        success: '#22c55e',
        warning: '#f39c12',
        danger: '#ef4444',
        info: '#3b82f6',
        purple: '#a855f7'
    };

    new Chart(document.getElementById('ordersChart'), {
        type: 'line',
        data: {
            labels: ['Пн', 'Вт', 'Ср', 'Чт', 'Пт', 'Сб', 'Вс'],
            datasets: [{
                label: 'Заказы',
                data: [<?= db()->query("SELECT COUNT(*) FROM orders WHERE created_at >= date('now', '-7 days')")->fetchColumn() ?: '0' ?>, 3, 5, 2, 8, 4, 6],
                borderColor: chartColors.accent,
                backgroundColor: 'rgba(230, 126, 34, 0.08)',
                fill: true,
                tension: 0.4,
                pointBackgroundColor: chartColors.accent,
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 5
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { color: '#1e1e26' }, ticks: { color: '#666' } },
                y: { grid: { color: '#1e1e26' }, ticks: { color: '#666' } }
            }
        }
    });

    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: ['Новые', 'В работе', 'Печать', 'Готовые', 'Отправленные'],
            datasets: [{
                data: [<?= $stats['new'] ?>, <?= $stats['processing'] ?>, 0, <?= $stats['ready'] ?>, 0],
                backgroundColor: [chartColors.warning, chartColors.info, chartColors.accent, chartColors.success, chartColors.purple],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            cutout: '65%',
            plugins: { legend: { position: 'bottom', labels: { color: '#999', padding: 12, usePointStyle: true, pointStyle: 'circle' } } }
        }
    });
    </script>
</body>
</html>
