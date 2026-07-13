<?php
require __DIR__ . '/../config.php';
requireLogin();

$prices = db()->query("SELECT * FROM price_list ORDER BY category, product_name, print_size")->fetchAll();
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add' || $action === 'edit') {
        $id = intval($_POST['id'] ?? 0);
        $category = $_POST['category'] ?? '';
        $productName = trim($_POST['product_name'] ?? '');
        $printSize = trim($_POST['print_size'] ?? '');
        $price = floatval($_POST['price'] ?? 0);
        $description = trim($_POST['description'] ?? '');
        $active = isset($_POST['active']) ? 1 : 0;

        if (empty($productName) || $price <= 0) {
            $error = 'Заполните название и цену';
        } else {
            if ($action === 'add') {
                $stmt = db()->prepare("INSERT INTO price_list (category, product_name, print_size, price, description, active) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$category, $productName, $printSize, $price, $description, $active]);
                $success = 'Позиция добавлена';
            } else {
                $stmt = db()->prepare("UPDATE price_list SET category=?, product_name=?, print_size=?, price=?, description=?, active=? WHERE id=?");
                $stmt->execute([$category, $productName, $printSize, $price, $description, $active, $id]);
                $success = 'Позиция обновлена';
            }
        }
    }

    if ($action === 'delete') {
        $id = intval($_POST['id'] ?? 0);
        $stmt = db()->prepare("DELETE FROM price_list WHERE id = ?");
        $stmt->execute([$id]);
        $success = 'Позиция удалена';
    }

    if ($action === 'toggle') {
        $id = intval($_POST['id'] ?? 0);
        $stmt = db()->prepare("UPDATE price_list SET active = 1 - active WHERE id = ?");
        $stmt->execute([$id]);
        $success = 'Статус изменён';
    }

    $prices = db()->query("SELECT * FROM price_list ORDER BY category, product_name, print_size")->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Цены и категории — <?= SITE_NAME ?></title>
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
                <a href="/admin/orders.php"><i class="fa-solid fa-box-open"></i> Заказы</a>
                <a href="/admin/prices.php" class="active"><i class="fa-solid fa-ruble-sign"></i> Цены</a>
                <a href="/admin/gang-sheet.php"><i class="fa-solid fa-layer-group"></i> Лист подбора</a>
                <a href="/admin/settings.php"><i class="fa-solid fa-gear"></i> Настройки</a>
                <a href="/admin/logout.php"><i class="fa-solid fa-right-from-bracket"></i> Выход</a>
            </nav>
        </aside>

        <main class="admin-content">
            <div class="admin-header">
                <h1 style="font-family:'Space Grotesk',sans-serif;"><i class="fa-solid fa-ruble-sign" style="color:var(--accent)"></i> Цены и категории</h1>
                <button class="btn btn-primary" onclick="openModal()"><i class="fa-solid fa-plus"></i> Добавить позицию</button>
            </div>

            <?php if ($success): ?>
                <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> <?= htmlspecialchars($success) ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert alert-danger"><i class="fa-solid fa-circle-exclamation"></i> <?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <?php
            $clothingPrices = array_filter($prices, fn($p) => $p['category'] === 'clothing');
            $filmPrices = array_filter($prices, fn($p) => $p['category'] === 'film');
            ?>

            <h2 style="font-family:'Space Grotesk',sans-serif;margin:24px 0 12px;font-size:1.15rem;">
                <i class="fa-solid fa-shirt" style="color:var(--accent);margin-right:8px;"></i> Одежда с принтом
                <span style="font-size:.8rem;color:var(--text3);font-weight:400;margin-left:8px;">(<?= count($clothingPrices) ?> поз.)</span>
            </h2>
            <table class="orders-table" style="margin-bottom:32px;">
                <thead>
                    <tr>
                        <th>Изделие</th>
                        <th>Формат</th>
                        <th>Цена</th>
                        <th>Описание</th>
                        <th>Статус</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($clothingPrices)): ?>
                        <tr><td colspan="6" style="text-align:center;padding:24px;color:var(--text3);"><i class="fa-solid fa-inbox" style="display:block;margin-bottom:6px;"></i> Нет позиций</td></tr>
                    <?php else: ?>
                        <?php foreach ($clothingPrices as $p): ?>
                        <tr style="<?= !$p['active'] ? 'opacity:.4;' : '' ?>">
                            <td><strong><?= htmlspecialchars($p['product_name']) ?></strong></td>
                            <td><?= htmlspecialchars($p['print_size']) ?></td>
                            <td style="color:var(--accent);font-weight:700;font-family:'Space Grotesk',sans-serif;"><?= number_format($p['price'], 0, '', ' ') ?> ₽</td>
                            <td style="color:var(--text2);font-size:.88rem;"><?= htmlspecialchars($p['description'] ?? '') ?></td>
                            <td>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="action" value="toggle">
                                    <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                    <button type="submit" class="badge <?= $p['active'] ? 'badge-ready' : 'badge-cancelled' ?>" style="cursor:pointer;border:none;">
                                        <i class="fa-solid fa-<?= $p['active'] ? 'check' : 'xmark' ?>"></i>
                                        <?= $p['active'] ? 'Активна' : 'Скрыта' ?>
                                    </button>
                                </form>
                            </td>
                            <td style="white-space:nowrap;">
                                <button class="btn btn-sm btn-ghost" onclick='editPrice(<?= json_encode($p) ?>)'><i class="fa-solid fa-pen"></i></button>
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Удалить?')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-ghost" style="color:var(--danger);"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>

            <h2 style="font-family:'Space Grotesk',sans-serif;margin:24px 0 12px;font-size:1.15rem;">
                <i class="fa-solid fa-film" style="color:var(--accent);margin-right:8px;"></i> DTF плёнка (Transfer)
                <span style="font-size:.8rem;color:var(--text3);font-weight:400;margin-left:8px;">(<?= count($filmPrices) ?> поз.)</span>
            </h2>
            <table class="orders-table">
                <thead>
                    <tr>
                        <th>Продукт</th>
                        <th>Формат</th>
                        <th>Цена</th>
                        <th>Описание</th>
                        <th>Статус</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($filmPrices)): ?>
                        <tr><td colspan="6" style="text-align:center;padding:24px;color:var(--text3);"><i class="fa-solid fa-inbox" style="display:block;margin-bottom:6px;"></i> Нет позиций</td></tr>
                    <?php else: ?>
                        <?php foreach ($filmPrices as $p): ?>
                        <tr style="<?= !$p['active'] ? 'opacity:.4;' : '' ?>">
                            <td><strong><?= htmlspecialchars($p['product_name']) ?></strong></td>
                            <td><?= htmlspecialchars($p['print_size']) ?></td>
                            <td style="color:var(--accent);font-weight:700;font-family:'Space Grotesk',sans-serif;"><?= number_format($p['price'], 0, '', ' ') ?> ₽</td>
                            <td style="color:var(--text2);font-size:.88rem;"><?= htmlspecialchars($p['description'] ?? '') ?></td>
                            <td>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="action" value="toggle">
                                    <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                    <button type="submit" class="badge <?= $p['active'] ? 'badge-ready' : 'badge-cancelled' ?>" style="cursor:pointer;border:none;">
                                        <i class="fa-solid fa-<?= $p['active'] ? 'check' : 'xmark' ?>"></i>
                                        <?= $p['active'] ? 'Активна' : 'Скрыта' ?>
                                    </button>
                                </form>
                            </td>
                            <td style="white-space:nowrap;">
                                <button class="btn btn-sm btn-ghost" onclick='editPrice(<?= json_encode($p) ?>)'><i class="fa-solid fa-pen"></i></button>
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Удалить?')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-ghost" style="color:var(--danger);"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </main>
    </div>

    <!-- Add/Edit Modal -->
    <div class="modal-overlay" id="priceModal" style="display:none;" onclick="if(event.target===this)closeModal()">
        <div class="modal" style="max-width:520px;">
            <h2 id="modalTitle" style="font-family:'Space Grotesk',sans-serif;"><i class="fa-solid fa-plus" style="color:var(--accent);margin-right:8px;"></i> Новая позиция</h2>
            <form method="POST" id="priceForm">
                <input type="hidden" name="action" id="formAction" value="add">
                <input type="hidden" name="id" id="formId" value="0">

                <div class="form-group" style="margin-bottom:16px;">
                    <label><i class="fa-solid fa-layer-group"></i> Категория</label>
                    <select name="category" id="formCategory" required>
                        <option value="clothing">Одежда с принтом</option>
                        <option value="film">DTF плёнка</option>
                    </select>
                </div>
                <div class="form-group" style="margin-bottom:16px;">
                    <label><i class="fa-solid fa-tag"></i> Название изделия</label>
                    <input type="text" name="product_name" id="formProductName" required placeholder="Футболка, Худи, DTF плёнка...">
                </div>
                <div class="form-group" style="margin-bottom:16px;">
                    <label><i class="fa-solid fa-expand"></i> Формат</label>
                    <select name="print_size" id="formPrintSize">
                        <option value="A4">A4</option>
                        <option value="A3">A3</option>
                        <option value="A2">A2</option>
                        <option value="A1">A1</option>
                    </select>
                </div>
                <div class="form-group" style="margin-bottom:16px;">
                    <label><i class="fa-solid fa-ruble-sign"></i> Цена (₽)</label>
                    <input type="number" name="price" id="formPrice" required min="1" step="1" placeholder="500">
                </div>
                <div class="form-group" style="margin-bottom:16px;">
                    <label><i class="fa-solid fa-comment"></i> Описание</label>
                    <input type="text" name="description" id="formDescription" placeholder="Краткое описание">
                </div>
                <div class="form-group" style="margin-bottom:20px;">
                    <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                        <input type="checkbox" name="active" id="formActive" checked style="width:18px;height:18px;">
                        <span><i class="fa-solid fa-eye"></i> Активна (видна клиентам)</span>
                    </label>
                </div>

                <div style="display:flex;gap:10px;justify-content:flex-end;">
                    <button type="button" class="btn btn-ghost" onclick="closeModal()">Отмена</button>
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Сохранить</button>
                </div>
            </form>
        </div>
    </div>

    <script>
    function openModal() {
        document.getElementById('modalTitle').innerHTML = '<i class="fa-solid fa-plus" style="color:var(--accent);margin-right:8px;"></i> Новая позиция';
        document.getElementById('formAction').value = 'add';
        document.getElementById('formId').value = '0';
        document.getElementById('formCategory').value = 'clothing';
        document.getElementById('formProductName').value = '';
        document.getElementById('formPrintSize').value = 'A4';
        document.getElementById('formPrice').value = '';
        document.getElementById('formDescription').value = '';
        document.getElementById('formActive').checked = true;
        document.getElementById('priceModal').style.display = 'flex';
    }

    function editPrice(p) {
        document.getElementById('modalTitle').innerHTML = '<i class="fa-solid fa-pen" style="color:var(--accent);margin-right:8px;"></i> Редактировать';
        document.getElementById('formAction').value = 'edit';
        document.getElementById('formId').value = p.id;
        document.getElementById('formCategory').value = p.category;
        document.getElementById('formProductName').value = p.product_name;
        document.getElementById('formPrintSize').value = p.print_size;
        document.getElementById('formPrice').value = p.price;
        document.getElementById('formDescription').value = p.description || '';
        document.getElementById('formActive').checked = !!p.active;
        document.getElementById('priceModal').style.display = 'flex';
    }

    function closeModal() {
        document.getElementById('priceModal').style.display = 'none';
    }
    </script>
</body>
</html>
