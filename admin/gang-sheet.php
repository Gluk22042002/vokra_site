<?php
require __DIR__ . '/../config.php';
requireLogin();

$orderNumber = $_GET['order'] ?? '';
$order = null;
if ($orderNumber) {
    $stmt = db()->prepare("SELECT * FROM orders WHERE order_number = ?");
    $stmt->execute([$orderNumber]);
    $order = $stmt->fetch();
}

$orders = db()->query("SELECT order_number, customer_name, design_file, print_size, quantity, order_type, garment_size, garment_color, product_name,
    (SELECT COUNT(*) FROM (SELECT 'front' UNION SELECT 'back') WHERE 1=1) as mockup_check
    FROM orders WHERE design_file IS NOT NULL
    OR order_number IN (SELECT DISTINCT substr(order_number, 1, length(order_number)) FROM orders WHERE 1=0)
    ORDER BY created_at DESC")->fetchAll();

// Simpler: get all orders that have either design_file or mockup files
$allOrders = db()->query("SELECT order_number, customer_name, design_file, print_size, quantity, order_type, garment_size, garment_color, product_name FROM orders ORDER BY created_at DESC")->fetchAll();
$orders = array_filter($allOrders, function($o) {
    if ($o['design_file']) return true;
    $folder = UPLOAD_DIR . 'orders/' . $o['order_number'] . '/';
    return file_exists($folder . 'mockup_front.png') || file_exists($folder . 'mockup_back.png');
});
$orders = array_values($orders);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Лист подбора — <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        .gs-layout{display:grid;grid-template-columns:380px 1fr;gap:0;height:calc(100vh - 73px);overflow:hidden}
        .gs-sidebar{background:var(--bg2);border-right:1px solid var(--border);overflow-y:auto;padding:0;display:flex;flex-direction:column}
        .gs-sidebar-header{padding:20px 24px;border-bottom:1px solid var(--border);position:sticky;top:0;background:var(--bg2);z-index:2}
        .gs-sidebar-body{padding:20px 24px;flex:1;overflow-y:auto}
        .gs-section{margin-bottom:24px}
        .gs-section-title{font-family:'Space Grotesk',sans-serif;font-size:.82rem;font-weight:700;text-transform:uppercase;letter-spacing:.8px;color:var(--text3);margin-bottom:12px;display:flex;align-items:center;gap:8px}
        .gs-section-title i{color:var(--accent);font-size:.75rem}
        .gs-field{margin-bottom:14px}
        .gs-field label{display:flex;align-items:center;gap:6px;font-size:.82rem;font-weight:500;color:var(--text2);margin-bottom:6px}
        .gs-field label i{color:var(--accent);font-size:.7rem;width:14px;text-align:center}
        .gs-field select,.gs-field input{width:100%;padding:10px 14px;border:1px solid var(--border);border-radius:var(--radius-sm);font-size:.88rem;background:var(--bg-input);color:var(--text);font-family:inherit;transition:all .2s}
        .gs-field select:focus,.gs-field input:focus{outline:none;border-color:var(--accent);box-shadow:0 0 0 3px var(--accent-dim)}
        .gs-field small{color:var(--text3);font-size:.75rem;margin-top:4px;display:block}
        .gs-row{display:grid;grid-template-columns:1fr 1fr;gap:10px}
        .gs-design-card{background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius);overflow:hidden;transition:all .2s}
        .gs-design-card:hover{border-color:var(--accent)}
        .gs-design-img{height:140px;background:var(--bg);display:flex;align-items:center;justify-content:center;overflow:hidden;border-bottom:1px solid var(--border)}
        .gs-design-img img{max-width:100%;max-height:100%;object-fit:contain}
        .gs-design-img i{font-size:2rem;color:var(--text3)}
        .gs-design-info{padding:12px 14px}
        .gs-design-info .name{font-weight:600;font-size:.88rem;margin-bottom:2px}
        .gs-design-info .meta{font-size:.75rem;color:var(--text3)}
        .gs-stats{background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius);padding:16px;display:grid;grid-template-columns:1fr 1fr;gap:12px}
        .gs-stat{text-align:center}
        .gs-stat .val{font-family:'Space Grotesk',sans-serif;font-size:1.3rem;font-weight:700;color:var(--accent)}
        .gs-stat .lbl{font-size:.72rem;color:var(--text3);text-transform:uppercase;letter-spacing:.5px}
        .gs-actions{display:flex;gap:10px;margin-top:8px}
        .gs-actions .btn{flex:1}
        .gs-canvas-wrap{background:var(--bg);display:flex;align-items:center;justify-content:center;overflow:auto;position:relative;padding:32px}
        .gs-canvas-info{position:absolute;top:16px;right:16px;background:rgba(0,0,0,.7);backdrop-filter:blur(12px);border:1px solid var(--border);border-radius:var(--radius-sm);padding:10px 16px;font-size:.78rem;color:var(--text2);display:flex;gap:16px;z-index:2}
        .gs-canvas-info span{display:flex;align-items:center;gap:5px}
        .gs-canvas-info i{color:var(--accent)}
        .gs-canvas{background:#fff;position:relative;box-shadow:0 8px 40px rgba(0,0,0,.6);border-radius:2px;overflow:hidden}
        .gs-canvas .design-cell{position:absolute;border:1.5px dashed rgba(230,126,34,.45);display:flex;align-items:center;justify-content:center;overflow:hidden;transition:all .15s}
        .gs-canvas .design-cell:hover{border-color:var(--accent);box-shadow:0 0 12px rgba(230,126,34,.2)}
        .gs-canvas .design-cell img{width:100%;height:100%;object-fit:contain}
        .gs-canvas .design-cell .cell-num{position:absolute;bottom:2px;right:4px;font-size:9px;color:rgba(0,0,0,.3);font-weight:600;font-family:'Space Grotesk',sans-serif}
        .gs-canvas .grid-line{position:absolute;background:rgba(230,126,34,.06)}
        .gs-canvas .grid-line.h{left:0;right:0;height:1px}
        .gs-canvas .grid-line.v{top:0;bottom:0;width:1px}
        .gs-empty{color:var(--text3);text-align:center;display:flex;flex-direction:column;align-items:center;justify-content:center;height:100%;gap:12px}
        .gs-empty i{font-size:4rem;opacity:.15;color:var(--accent)}
        .gs-empty p{font-size:.92rem}
        .gs-order-select{width:100%;padding:10px 14px;border:1px solid var(--border);border-radius:var(--radius-sm);font-size:.88rem;background:var(--bg-input);color:var(--text);font-family:inherit;cursor:pointer;transition:all .2s}
        .gs-order-select:focus{outline:none;border-color:var(--accent)}
        .gs-quick-sizes{display:flex;gap:6px;flex-wrap:wrap}
        .gs-quick-sizes button{padding:5px 10px;border:1px solid var(--border);border-radius:6px;background:var(--bg-input);color:var(--text2);font-size:.75rem;cursor:pointer;transition:all .2s;font-family:inherit}
        .gs-quick-sizes button:hover,.gs-quick-sizes button.active{border-color:var(--accent);color:var(--accent);background:var(--accent-dim)}
        @media(max-width:1024px){.gs-layout{grid-template-columns:1fr;height:auto}.gs-sidebar{max-height:50vh}.gs-canvas-wrap{min-height:400px}}
    </style>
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
                <a href="/admin/orders.php"><i class="fa-solid fa-box-open"></i> Заказы</a>
                <a href="/admin/prices.php"><i class="fa-solid fa-ruble-sign"></i> Цены</a>
                <a href="/admin/gang-sheet.php" class="active"><i class="fa-solid fa-layer-group"></i> Лист подбора</a>
                <a href="/admin/settings.php"><i class="fa-solid fa-gear"></i> Настройки</a>
                <a href="/admin/logout.php"><i class="fa-solid fa-right-from-bracket"></i> Выход</a>
            </nav>
        </aside>

        <main class="admin-content" style="padding:0;margin-left:260px;">
            <div class="gs-layout">
                <!-- Left panel -->
                <div class="gs-sidebar">
                    <div class="gs-sidebar-header">
                        <h2 style="font-family:'Space Grotesk',sans-serif;font-size:1.1rem;margin-bottom:4px;"><i class="fa-solid fa-layer-group" style="color:var(--accent);margin-right:8px;"></i> Конструктор</h2>
                        <p style="font-size:.8rem;color:var(--text3);">Соберите лист подбора макетов</p>
                    </div>
                    <div class="gs-sidebar-body">
                        <!-- Order selection -->
                        <div class="gs-section">
                            <div class="gs-section-title"><i class="fa-solid fa-box-open"></i> Заказ</div>
                            <select class="gs-order-select" id="orderSelect">
                                <option value="">— Выберите заказ —</option>
                                <?php foreach ($orders as $o): ?>
                                <?php
                                    $folder = UPLOAD_DIR . 'orders/' . $o['order_number'] . '/';
                                    $mf = file_exists($folder . 'mockup_front.png') ? '/uploads/orders/' . $o['order_number'] . '/mockup_front.png' : '';
                                    $mb = file_exists($folder . 'mockup_back.png') ? '/uploads/orders/' . $o['order_number'] . '/mockup_back.png' : '';
                                ?>
                                <option value="<?= htmlspecialchars($o['order_number']) ?>"
                                    <?= $orderNumber === $o['order_number'] ? 'selected' : '' ?>
                                    data-design="<?= htmlspecialchars($o['design_file'] ?? '') ?>"
                                    data-mockup-front="<?= htmlspecialchars($mf) ?>"
                                    data-mockup-back="<?= htmlspecialchars($mb) ?>"
                                    data-size="<?= htmlspecialchars($o['print_size']) ?>"
                                    data-qty="<?= $o['quantity'] ?>"
                                    data-type="<?= $o['order_type'] ?>"
                                    data-name="<?= htmlspecialchars($o['product_name']) ?>"
                                    data-garment="<?= htmlspecialchars($o['garment_size'] ?? '') ?>"
                                    data-color="<?= htmlspecialchars($o['garment_color'] ?? '') ?>">
                                    #<?= htmlspecialchars(substr($o['order_number'], -6)) ?> — <?= htmlspecialchars($o['customer_name']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Design preview -->
                        <div class="gs-section" id="designSection" style="display:none;">
                            <div class="gs-section-title"><i class="fa-solid fa-image"></i> Макет</div>
                            <div class="gs-design-card">
                                <div class="gs-design-img" id="designPreviewImg"><i class="fa-solid fa-image"></i></div>
                                <div class="gs-design-info">
                                    <div class="name" id="designName">—</div>
                                    <div class="meta" id="designMeta">—</div>
                                </div>
                            </div>
                        </div>

                        <!-- Paper settings -->
                        <div class="gs-section">
                            <div class="gs-section-title"><i class="fa-solid fa-expand"></i> Лист</div>
                            <div class="gs-field">
                                <label><i class="fa-solid fa-file"></i> Формат</label>
                                <select id="paperSize">
                                    <option value="A4">A4 — 210 × 297 мм</option>
                                    <option value="A3">A3 — 297 × 420 мм</option>
                                    <option value="A2">A2 — 420 × 594 мм</option>
                                    <option value="A1">A1 — 594 × 841 мм</option>
                                </select>
                            </div>
                            <div class="gs-field">
                                <label><i class="fa-solid fa-rotate"></i> Ориентация</label>
                                <div class="gs-quick-sizes" id="orientationBtns">
                                    <button class="active" data-val="portrait"><i class="fa-solid fa-cell-large"></i> Книжная</button>
                                    <button data-val="landscape"><i class="fa-solid fa-table-cells-large"></i> Альбомная</button>
                                </div>
                                <input type="hidden" id="orientation" value="portrait">
                            </div>
                        </div>

                        <!-- Design dimensions -->
                        <div class="gs-section">
                            <div class="gs-section-title"><i class="fa-solid fa-ruler-combined"></i> Размер принта</div>
                            <div class="gs-row">
                                <div class="gs-field">
                                    <label><i class="fa-solid fa-arrows-left-right"></i> Ширина</label>
                                    <input type="number" id="designWidth" value="150" min="10" max="800" step="1">
                                    <small>мм</small>
                                </div>
                                <div class="gs-field">
                                    <label><i class="fa-solid fa-arrows-up-down"></i> Высота</label>
                                    <input type="number" id="designHeight" value="200" min="10" max="1100" step="1">
                                    <small>мм</small>
                                </div>
                            </div>
                            <div class="gs-field">
                                <label>Быстрые размеры</label>
                                <div class="gs-quick-sizes" id="quickSizes">
                                    <button data-w="100" data-h="140">S</button>
                                    <button data-w="150" data-h="200" class="active">M</button>
                                    <button data-w="200" data-h="280">L</button>
                                    <button data-w="300" data-h="400">XL</button>
                                    <button data-w="210" data-h="297">A4</button>
                                    <button data-w="297" data-h="420">A3</button>
                                </div>
                            </div>
                        </div>

                        <!-- Quantity & spacing -->
                        <div class="gs-section">
                            <div class="gs-section-title"><i class="fa-solid fa-sliders"></i> Размещение</div>
                            <div class="gs-row">
                                <div class="gs-field">
                                    <label><i class="fa-solid fa-copy"></i> Копий</label>
                                    <input type="number" id="copies" value="4" min="1" max="200">
                                </div>
                                <div class="gs-field">
                                    <label><i class="fa-solid fa-arrows-to-dot"></i> Отступ</label>
                                    <input type="number" id="spacing" value="5" min="0" max="50" step="0.5">
                                    <small>мм</small>
                                </div>
                            </div>
                        </div>

                        <!-- Stats -->
                        <div class="gs-section">
                            <div class="gs-stats">
                                <div class="gs-stat"><div class="val" id="statSheet">—</div><div class="lbl">Лист</div></div>
                                <div class="gs-stat"><div class="val" id="statMax">—</div><div class="lbl">Макс.</div></div>
                                <div class="gs-stat"><div class="val" id="statCopies">—</div><div class="lbl">Копий</div></div>
                                <div class="gs-stat"><div class="val" id="statGrid">—</div><div class="lbl">Сетка</div></div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="gs-actions">
                            <button class="btn btn-outline" onclick="previewSheet()"><i class="fa-solid fa-eye"></i> Превью</button>
                            <button class="btn btn-primary" onclick="generatePDF()"><i class="fa-solid fa-file-pdf"></i> Скачать PDF</button>
                        </div>
                    </div>
                </div>

                <!-- Canvas -->
                <div class="gs-canvas-wrap" id="canvasWrap">
                    <div class="gs-canvas-info" id="canvasInfo" style="display:none;">
                        <span><i class="fa-solid fa-expand"></i> <span id="ciSize">—</span></span>
                        <span><i class="fa-solid fa-copy"></i> <span id="ciPlaced">—</span></span>
                        <span><i class="fa-solid fa-ruler"></i> <span id="ciDesign">—</span></span>
                    </div>
                    <div id="canvasArea">
                        <div class="gs-empty">
                            <i class="fa-solid fa-layer-group"></i>
                            <p>Выберите заказ для начала работы</p>
                            <small style="color:var(--text3);font-size:.8rem;">Макет автоматически разместится на листе</small>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
    const orderSelect = document.getElementById('orderSelect');
    const designSection = document.getElementById('designSection');
    const designPreviewImg = document.getElementById('designPreviewImg');
    const designName = document.getElementById('designName');
    const designMeta = document.getElementById('designMeta');
    const paperSize = document.getElementById('paperSize');
    const orientation = document.getElementById('orientation');
    const designWidth = document.getElementById('designWidth');
    const designHeight = document.getElementById('designHeight');
    const copies = document.getElementById('copies');
    const spacing = document.getElementById('spacing');
    const canvasArea = document.getElementById('canvasArea');
    const canvasInfo = document.getElementById('canvasInfo');

    const paperSizes = {
        'A4': { w: 210, h: 297 }, 'A3': { w: 297, h: 420 },
        'A2': { w: 420, h: 594 }, 'A1': { w: 594, h: 841 }
    };

    // Orientation buttons
    document.getElementById('orientationBtns').addEventListener('click', function(e) {
        const btn = e.target.closest('button');
        if (!btn) return;
        this.querySelectorAll('button').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        orientation.value = btn.dataset.val;
        updateInfo();
        previewSheet();
    });

    // Quick sizes
    document.getElementById('quickSizes').addEventListener('click', function(e) {
        const btn = e.target.closest('button');
        if (!btn) return;
        this.querySelectorAll('button').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        designWidth.value = btn.dataset.w;
        designHeight.value = btn.dataset.h;
        updateInfo();
        previewSheet();
    });

    // Order select
    orderSelect.addEventListener('change', function() {
        const opt = this.options[this.selectedIndex];
        const designFile = opt.dataset.design;
        const mockupFront = opt.dataset.mockupFront;
        const mockupBack = opt.dataset.mockupBack;
        const hasMockup = mockupFront || mockupBack;

        if (designFile || hasMockup) {
            let previewHtml = '';
            if (hasMockup) {
                if (mockupFront) previewHtml += `<img src="${mockupFront}" alt="Front" style="max-height:60px;margin-right:6px;">`;
                if (mockupBack) previewHtml += `<img src="${mockupBack}" alt="Back" style="max-height:60px;">`;
            } else {
                const ext = designFile.split('.').pop().toLowerCase();
                const isImage = ['png','jpg','jpeg','gif','svg'].includes(ext);
                previewHtml = isImage
                    ? `<img src="/${designFile}" alt="Design">`
                    : `<i class="fa-solid fa-file" style="font-size:1.5rem;color:var(--accent)"></i>`;
            }
            designPreviewImg.innerHTML = previewHtml;
            designName.textContent = opt.dataset.name || opt.textContent.split('—')[1]?.trim() || '—';
            designMeta.textContent = `${opt.dataset.size} • ${opt.dataset.garment || ''} ${opt.dataset.color || ''}`.trim();
            designSection.style.display = '';
        } else {
            designSection.style.display = 'none';
        }

        updateInfo();
        previewSheet();
    });

    // Auto-update on input change
    [paperSize, designWidth, designHeight, copies, spacing].forEach(el => {
        el.addEventListener('input', () => { updateInfo(); previewSheet(); });
        el.addEventListener('change', () => { updateInfo(); previewSheet(); });
    });

    function getSheet() {
        const s = paperSizes[paperSize.value];
        let w = s.w, h = s.h;
        if (orientation.value === 'landscape') [w, h] = [h, w];
        return { w, h };
    }

    function calcLayout() {
        const sheet = getSheet();
        const dw = parseFloat(designWidth.value) || 150;
        const dh = parseFloat(designHeight.value) || 200;
        const sp = parseFloat(spacing.value) || 0;
        const margin = 5;
        const usableW = sheet.w - margin * 2;
        const usableH = sheet.h - margin * 2;
        const cols = Math.max(1, Math.floor((usableW + sp) / (dw + sp)));
        const rows = Math.max(1, Math.floor((usableH + sp) / (dh + sp)));
        return { sheet, dw, dh, sp, cols, rows, max: cols * rows, margin };
    }

    function updateInfo() {
        const { sheet, dw, dh, cols, rows, max } = calcLayout();
        const numCopies = Math.min(parseInt(copies.value) || 1, max);
        document.getElementById('statSheet').textContent = `${sheet.w}×${sheet.h}`;
        document.getElementById('statMax').textContent = max;
        document.getElementById('statCopies').textContent = numCopies;
        document.getElementById('statGrid').textContent = `${cols}×${rows}`;
    }

    function previewSheet() {
        const orderNum = orderSelect.value;
        if (!orderNum) {
            canvasArea.innerHTML = '<div class="gs-empty"><i class="fa-solid fa-layer-group"></i><p>Выберите заказ для начала работы</p></div>';
            canvasInfo.style.display = 'none';
            return;
        }

        const opt = orderSelect.options[orderSelect.selectedIndex];
        const designFile = opt.dataset.design;
        if (!designFile) {
            canvasArea.innerHTML = '<div class="gs-empty"><i class="fa-solid fa-image-slash"></i><p>У заказа нет макета</p></div>';
            return;
        }

        const { sheet, dw, dh, sp, cols, rows, max, margin } = calcLayout();
        const numCopies = Math.min(parseInt(copies.value) || 1, max);

        // Scale to fit the viewport
        const wrap = document.getElementById('canvasWrap');
        const maxW = wrap.clientWidth - 80;
        const maxH = wrap.clientHeight - 80;
        const scale = Math.min(maxW / sheet.w, maxH / sheet.h, 2.5);
        const canvasW = sheet.w * scale;
        const canvasH = sheet.h * scale;
        const dW = dw * scale;
        const dH = dh * scale;
        const sX = sp * scale;
        const sY = sp * scale;
        const m = margin * scale;

        let html = `<div class="gs-canvas" style="width:${canvasW}px;height:${canvasH}px;">`;

        // Grid lines
        for (let c = 1; c < cols; c++) {
            const x = m + c * (dW + sX) - sX / 2;
            html += `<div class="grid-line v" style="left:${x}px;top:${m}px;bottom:${m}px;"></div>`;
        }
        for (let r = 1; r < rows; r++) {
            const y = m + r * (dH + sY) - sY / 2;
            html += `<div class="grid-line h" style="top:${y}px;left:${m}px;right:${m}px;"></div>`;
        }

        // Design cells
        let placed = 0;
        for (let r = 0; r < rows && placed < numCopies; r++) {
            for (let c = 0; c < cols && placed < numCopies; c++) {
                const x = m + c * (dW + sX);
                const y = m + r * (dH + sY);
                html += `<div class="design-cell" style="left:${x}px;top:${y}px;width:${dW}px;height:${dH}px;">
                    <img src="/${designFile}" alt="">
                    <span class="cell-num">${placed + 1}</span>
                </div>`;
                placed++;
            }
        }

        // Crop marks
        const cm = 4 * scale;
        const cmLen = 8 * scale;
        html += `<div style="position:absolute;top:${m-cmLen-2}px;left:${m-1}px;width:1px;height:${cmLen}px;background:rgba(0,0,0,.2)"></div>`;
        html += `<div style="position:absolute;top:${m-1}px;left:${m-cmLen-2}px;width:${cmLen}px;height:1px;background:rgba(0,0,0,.2)"></div>`;
        html += `<div style="position:absolute;top:${m-cmLen-2}px;right:${m-1}px;width:1px;height:${cmLen}px;background:rgba(0,0,0,.2)"></div>`;
        html += `<div style="position:absolute;top:${m-1}px;right:${m-cmLen-2}px;width:${cmLen}px;height:1px;background:rgba(0,0,0,.2)"></div>`;
        html += `<div style="position:absolute;bottom:${m-cmLen-2}px;left:${m-1}px;width:1px;height:${cmLen}px;background:rgba(0,0,0,.2)"></div>`;
        html += `<div style="position:absolute;bottom:${m-1}px;left:${m-cmLen-2}px;width:${cmLen}px;height:1px;background:rgba(0,0,0,.2)"></div>`;
        html += `<div style="position:absolute;bottom:${m-cmLen-2}px;right:${m-1}px;width:1px;height:${cmLen}px;background:rgba(0,0,0,.2)"></div>`;
        html += `<div style="position:absolute;bottom:${m-1}px;right:${m-cmLen-2}px;width:${cmLen}px;height:1px;background:rgba(0,0,0,.2)"></div>`;

        html += '</div>';

        canvasArea.innerHTML = html;
        canvasInfo.style.display = 'flex';
        document.getElementById('ciSize').textContent = `${sheet.w}×${sheet.h} мм`;
        document.getElementById('ciPlaced').textContent = `${placed} из ${numCopies}`;
        document.getElementById('ciDesign').textContent = `${dw}×${dh} мм`;
    }

    function generatePDF() {
        const orderNum = orderSelect.value;
        if (!orderNum) { alert('Выберите заказ'); return; }

        const params = new URLSearchParams({
            order: orderNum,
            paper: paperSize.value,
            orientation: orientation.value,
            design_width: designWidth.value,
            design_height: designHeight.value,
            copies: copies.value,
            spacing: spacing.value
        });

        window.open('/api/generate_gang_sheet.php?' + params.toString(), '_blank');
    }

    // Init
    updateInfo();
    if (orderSelect.value) {
        orderSelect.dispatchEvent(new Event('change'));
    }
    </script>
</body>
</html>
