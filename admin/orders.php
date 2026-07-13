<?php
require __DIR__ . '/../config.php';
requireLogin();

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

$statusLabels = [
    'new' => 'Новый',
    'processing' => 'В работе',
    'printing' => 'Печать',
    'ready' => 'Готов',
    'shipped' => 'Отправлен',
    'cancelled' => 'Отменён',
];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Заказы — <?= SITE_NAME ?></title>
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
                        <small>Админ-панель</small>
                    </div>
                </a>
            </div>
            <nav>
                <a href="/admin/index.php"><i class="fa-solid fa-chart-pie"></i> Дашборд</a>
                <a href="/admin/orders.php" class="active"><i class="fa-solid fa-box-open"></i> Заказы</a>
                <a href="/admin/prices.php"><i class="fa-solid fa-ruble-sign"></i> Цены</a>
                <a href="/admin/gang-sheet.php"><i class="fa-solid fa-layer-group"></i> Лист подбора</a>
                <a href="/admin/settings.php"><i class="fa-solid fa-gear"></i> Настройки</a>
                <a href="/admin/logout.php"><i class="fa-solid fa-right-from-bracket"></i> Выход</a>
            </nav>
        </aside>

        <main class="admin-content">
            <div class="admin-header">
                <h1><i class="fa-solid fa-box-open" style="color:var(--accent)"></i> Заказы (<?= count($orders) ?>)</h1>
            </div>

            <div style="margin-bottom:24px; display:flex; gap:12px;">
                <form method="GET" style="display:flex; gap:10px; flex:1;">
                    <input type="text" name="search" placeholder="Поиск по номеру, имени, телефону..." value="<?= htmlspecialchars($search) ?>" style="flex:1; padding:12px 16px; border:1px solid var(--border); border-radius:var(--radius-sm); background:var(--bg-input); color:var(--text); font-size:.92rem;">
                    <select name="status" style="padding:12px 16px; border:1px solid var(--border); border-radius:var(--radius-sm); background:var(--bg-input); color:var(--text); font-size:.92rem;">
                        <option value="">Все статусы</option>
                        <?php foreach ($statusLabels as $key => $label): ?>
                            <option value="<?= $key ?>" <?= $status === $key ? 'selected' : '' ?>><?= $label ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-magnifying-glass"></i> Найти</button>
                </form>
                <a href="/admin/orders.php" class="btn btn-outline"><i class="fa-solid fa-rotate-left"></i> Сбросить</a>
            </div>

            <table class="orders-table">
                <thead>
                    <tr>
                        <th>№ Заказа</th>
                        <th>Клиент</th>
                        <th>Изделие</th>
                        <th>Печать</th>
                        <th>Кол-во</th>
                        <th>Статус</th>
                        <th>Дата</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($orders)): ?>
                        <tr><td colspan="8" style="text-align:center; padding:40px; color:var(--text3);"><i class="fa-solid fa-inbox" style="font-size:1.5rem;display:block;margin-bottom:8px;"></i> Заказов не найдено</td></tr>
                    <?php else: ?>
                        <?php foreach ($orders as $order): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($order['order_number']) ?></strong></td>
                            <td><?= htmlspecialchars($order['customer_name']) ?></td>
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
                                    <?= $statusLabels[$order['status']] ?? $order['status'] ?>
                                </span>
                            </td>
                            <td><?= date('d.m.Y', strtotime($order['created_at'])) ?></td>
                            <td>
                                <div style="display:flex; gap:4px;">
                                    <button class="btn btn-sm btn-ghost" onclick="showOrder(<?= htmlspecialchars(json_encode($order)) ?>)"><i class="fa-solid fa-eye"></i></button>
                                    <a href="/admin/gang-sheet.php?order=<?= htmlspecialchars($order['order_number']) ?>" class="btn btn-sm btn-ghost" target="_blank" title="Лист подбора"><i class="fa-solid fa-layer-group"></i></a>
                                    <a href="/api/download_order.php?order=<?= htmlspecialchars($order['order_number']) ?>" class="btn btn-sm btn-ghost" download title="Скачать ZIP"><i class="fa-solid fa-download"></i></a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </main>
    </div>

    <div class="modal-overlay" id="orderModal" style="display:none;" onclick="if(event.target===this)closeModal()">
        <div class="modal" style="max-width:800px;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
                <h2 id="modalTitle" style="margin:0;"></h2>
                <div style="display:flex; gap:8px;">
                    <a id="downloadZip" href="#" class="btn btn-sm btn-primary" download><i class="fa-solid fa-download"></i> ZIP</a>
                    <button class="btn btn-sm btn-ghost" onclick="closeModal()"><i class="fa-solid fa-xmark"></i></button>
                </div>
            </div>
            <div id="modalBody"></div>

            <div style="margin-top:24px;">
                <h3 style="margin-bottom:12px; font-size:.92rem; color:var(--text2);"><i class="fa-solid fa-folder-open" style="margin-right:6px;"></i> Файлы заказа</h3>
                <div id="orderFiles" style="border-radius:var(--radius-sm); overflow:hidden;">
                    <span style="color:var(--text3); padding:12px; display:block;"><i class="fa-solid fa-spinner fa-spin"></i> Загрузка...</span>
                </div>
            </div>

            <div style="text-align:right; margin-top:24px; display:flex; gap:8px; justify-content:flex-end;">
                <a id="gangSheetLink" href="/admin/gang-sheet.php" class="btn btn-sm btn-outline" target="_blank"><i class="fa-solid fa-layer-group"></i> Лист подбора</a>
                <button id="generatePdfBtn" class="btn btn-sm btn-primary" onclick="generatePdf()"><i class="fa-solid fa-file-pdf"></i> Сгенерировать PDF</button>
                <a id="downloadZip" href="#" class="btn btn-sm btn-primary" download><i class="fa-solid fa-download"></i> ZIP</a>
                <select id="modalStatus" style="padding:10px 14px; border:1px solid var(--border); border-radius:var(--radius-sm); background:var(--bg-input); color:var(--text);">
                    <?php foreach ($statusLabels as $key => $label): ?>
                        <option value="<?= $key ?>"><?= $label ?></option>
                    <?php endforeach; ?>
                </select>
                <button class="btn btn-primary btn-sm" onclick="updateStatus()"><i class="fa-solid fa-check"></i> Сохранить</button>
            </div>
        </div>
    </div>

    <script>
    let currentOrderId = null;
    let currentOrderNumber = null;

    function showOrder(order) {
        currentOrderId = order.id;
        currentOrderNumber = order.order_number;
        document.getElementById('modalTitle').innerHTML = '<i class="fa-solid fa-box-open" style="color:var(--accent);margin-right:8px;"></i> Заказ #' + order.order_number;
        document.getElementById('modalStatus').value = order.status;
        document.getElementById('downloadZip').href = '/api/download_order.php?order=' + order.order_number;
        document.getElementById('gangSheetLink').href = '/admin/gang-sheet.php?order=' + order.order_number;

        const typeLabel = order.order_type === 'clothing' ? 'Одежда' : 'DTF плёнка';
        let html = `
            <div class="detail-row"><span class="detail-label"><i class="fa-solid fa-layer-group" style="margin-right:6px;"></i>Тип:</span><span class="detail-value">${typeLabel}</span></div>
            <div class="detail-row"><span class="detail-label"><i class="fa-solid fa-tag" style="margin-right:6px;"></i>Изделие:</span><span class="detail-value">${order.product_name}</span></div>
        `;
        if (order.order_type === 'clothing') {
            html += `
                <div class="detail-row"><span class="detail-label"><i class="fa-solid fa-ruler" style="margin-right:6px;"></i>Размер:</span><span class="detail-value">${order.garment_size}</span></div>
                <div class="detail-row"><span class="detail-label"><i class="fa-solid fa-palette" style="margin-right:6px;"></i>Цвет:</span><span class="detail-value">${order.garment_color}</span></div>
                <div class="detail-row"><span class="detail-label"><i class="fa-solid fa-crosshairs" style="margin-right:6px;"></i>Место печати:</span><span class="detail-value">${order.print_location}</span></div>
            `;
        }
        html += `
            <div class="detail-row"><span class="detail-label"><i class="fa-solid fa-expand" style="margin-right:6px;"></i>Размер принта:</span><span class="detail-value">${order.print_size}</span></div>
            <div class="detail-row"><span class="detail-label"><i class="fa-solid fa-hashtag" style="margin-right:6px;"></i>Количество:</span><span class="detail-value">${order.quantity}</span></div>
            <div class="detail-row"><span class="detail-label"><i class="fa-solid fa-user" style="margin-right:6px;"></i>Клиент:</span><span class="detail-value">${order.customer_name}</span></div>
            <div class="detail-row"><span class="detail-label"><i class="fa-solid fa-phone" style="margin-right:6px;"></i>Телефон:</span><span class="detail-value">${order.customer_phone}</span></div>
        `;
        if (order.customer_telegram) html += `<div class="detail-row"><span class="detail-label"><i class="fa-brands fa-telegram" style="margin-right:6px;"></i>Telegram:</span><span class="detail-value">${order.customer_telegram}</span></div>`;
        if (order.customer_email) html += `<div class="detail-row"><span class="detail-label"><i class="fa-solid fa-envelope" style="margin-right:6px;"></i>Email:</span><span class="detail-value">${order.customer_email}</span></div>`;
        if (order.comment) html += `<div class="detail-row"><span class="detail-label"><i class="fa-solid fa-comment" style="margin-right:6px;"></i>Комментарий:</span><span class="detail-value">${order.comment}</span></div>`;

        document.getElementById('modalBody').innerHTML = html;
        document.getElementById('orderModal').style.display = 'flex';

        loadOrderFiles(order.order_number);
    }

    function loadOrderFiles(orderNumber) {
        const container = document.getElementById('orderFiles');
        container.innerHTML = '<span style="color:var(--text3); padding:12px; display:block;"><i class="fa-solid fa-spinner fa-spin"></i> Загрузка...</span>';

        fetch('/api/order_files.php?order=' + orderNumber)
            .then(r => r.json())
            .then(data => {
                if (!data.files || data.files.length === 0) {
                    container.innerHTML = '<span style="color:var(--text3); padding:12px; display:block;"><i class="fa-solid fa-folder-open"></i> Нет файлов</span>';
                    return;
                }
                let html = '';
                data.files.forEach(f => {
                    const icon = f.name.endsWith('.txt') ? 'fa-file-lines' :
                                 /\.(png|jpg|jpeg|gif|svg)$/i.test(f.name) ? 'fa-file-image' :
                                 /\.(pdf|ai|psd|tiff)$/i.test(f.name) ? 'fa-file-pdf' : 'fa-file';
                    const size = f.size > 1024*1024 ? (f.size/1024/1024).toFixed(1) + ' МБ' :
                                 f.size > 1024 ? (f.size/1024).toFixed(0) + ' КБ' : f.size + ' Б';
                    html += `<div class="file-list-item">
                        <span><i class="fa-solid ${icon}" style="color:var(--accent);margin-right:8px;"></i><a href="${f.url}" target="_blank">${f.name}</a></span>
                        <span class="file-size">${size}</span>
                    </div>`;
                });
                container.innerHTML = html;
            });
    }

    function generatePdf() {
        if (!currentOrderNumber) return;
        const btn = document.getElementById('generatePdfBtn');
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Генерация...';
        btn.disabled = true;

        fetch('/api/generate_gang_sheet.php?order=' + currentOrderNumber + '&paper=A4&orientation=portrait&design_width=150&design_height=200&copies=4&spacing=5')
            .then(r => {
                if (!r.ok) throw new Error('PDF generation failed');
                return r.blob();
            })
            .then(blob => {
                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = 'gang_sheet_' + currentOrderNumber + '_A4.pdf';
                a.click();
                URL.revokeObjectURL(url);
                btn.innerHTML = '<i class="fa-solid fa-file-pdf"></i> Сгенерировать PDF';
                btn.disabled = false;
            })
            .catch(err => {
                alert('Ошибка генерации PDF: ' + err.message);
                btn.innerHTML = '<i class="fa-solid fa-file-pdf"></i> Сгенерировать PDF';
                btn.disabled = false;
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
    </script>
</body>
</html>
