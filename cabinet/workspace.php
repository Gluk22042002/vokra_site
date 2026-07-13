<?php
require __DIR__ . '/../config.php';
requireCustomerLogin();

$customerId = $_SESSION['customer_id'];
$designId = intval($_GET['id'] ?? 0);

$designs = db()->prepare("SELECT * FROM designs WHERE customer_id = ? ORDER BY created_at DESC");
$designs->execute([$customerId]);
$designs = $designs->fetchAll();

$selectedDesign = null;
if ($designId) {
    foreach ($designs as $d) {
        if ($d['id'] == $designId) {
            $selectedDesign = $d;
            break;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мои принты — <?= SITE_NAME ?></title>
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
                <a href="/cabinet/orders.php"><i class="fa-solid fa-box-open"></i> Мои заказы</a>
                <a href="/cabinet/workspace.php" class="active"><i class="fa-solid fa-palette"></i> Мои принты</a>
                <a href="/cabinet/profile.php"><i class="fa-solid fa-user-gear"></i> Профиль</a>
                <a href="/cabinet/logout.php"><i class="fa-solid fa-right-from-bracket"></i> Выход</a>
            </nav>
        </aside>

        <main class="admin-content">
            <div class="admin-header">
                <h1 style="font-family:'Space Grotesk',sans-serif;"><i class="fa-solid fa-palette" style="color:var(--accent)"></i> Мои принты (<?= count($designs) ?>)</h1>
            </div>

            <div style="display:grid;grid-template-columns:1fr 340px;gap:24px;">
                <!-- Designs grid -->
                <div>
                    <?php if (empty($designs)): ?>
                    <div style="text-align:center;padding:60px 20px;background:var(--bg-card);border-radius:var(--radius-lg);border:1px solid var(--border);">
                        <i class="fa-solid fa-palette" style="font-size:2.5rem;color:var(--text3);margin-bottom:16px;display:block;"></i>
                        <p style="color:var(--text2);margin-bottom:8px;">Принтов пока нет</p>
                        <p style="color:var(--text3);font-size:.85rem;margin-bottom:20px;">Ваши дизайны сохраняются автоматически при оформлении заказа</p>
                        <a href="/order.php" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Сделать заказ</a>
                    </div>
                    <?php else: ?>
                    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:16px;">
                        <?php foreach ($designs as $d): ?>
                        <div style="background:var(--bg-card);border:1px solid <?= $selectedDesign && $selectedDesign['id'] == $d['id'] ? 'var(--accent)' : 'var(--border)' ?>;border-radius:var(--radius);overflow:hidden;cursor:pointer;transition:all .3s;position:relative;"
                             onclick="window.location='/cabinet/workspace.php?id=<?= $d['id'] ?>'"
                             onmouseover="this.style.borderColor='var(--accent)';this.style.transform='translateY(-3px)'"
                             onmouseout="if(<?= ($selectedDesign && $selectedDesign['id'] == $d['id']) ? 'true' : 'false' ?>){this.style.borderColor='var(--accent)'}else{this.style.borderColor='var(--border)'};this.style.transform='none'">
                            <div style="height:180px;background:var(--bg2);display:flex;align-items:center;justify-content:center;overflow:hidden;">
                                <?php if ($d['thumbnail_path']): ?>
                                    <img src="/<?= htmlspecialchars($d['thumbnail_path']) ?>" alt="<?= htmlspecialchars($d['title']) ?>" style="width:100%;height:100%;object-fit:cover;">
                                <?php elseif ($d['file_path'] && preg_match('/\.(png|jpg|jpeg|gif|svg)$/i', $d['file_path'])): ?>
                                    <img src="/<?= htmlspecialchars($d['file_path']) ?>" alt="<?= htmlspecialchars($d['title']) ?>" style="width:100%;height:100%;object-fit:cover;">
                                <?php else: ?>
                                    <i class="fa-solid fa-image" style="font-size:2.5rem;color:var(--text3);"></i>
                                <?php endif; ?>
                            </div>
                            <div style="padding:14px;">
                                <div style="font-size:.9rem;font-weight:600;margin-bottom:4px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?= htmlspecialchars($d['title']) ?></div>
                                <div style="font-size:.78rem;color:var(--text3);display:flex;gap:8px;">
                                    <span><i class="fa-solid fa-tag" style="margin-right:3px;"></i><?= htmlspecialchars($d['product_type']) ?></span>
                                    <span><i class="fa-solid fa-expand" style="margin-right:3px;"></i><?= htmlspecialchars($d['print_size']) ?></span>
                                </div>
                                <div style="font-size:.72rem;color:var(--text3);margin-top:6px;"><?= date('d.m.Y', strtotime($d['created_at'])) ?></div>
                            </div>
                            <div style="position:absolute;top:10px;right:10px;display:flex;gap:6px;">
                                <form method="POST" action="/api/customer_delete_design.php" onclick="event.stopPropagation();" onsubmit="return confirm('Удалить принт?')">
                                    <input type="hidden" name="design_id" value="<?= $d['id'] ?>">
                                    <button type="submit" style="width:30px;height:30px;border-radius:8px;background:rgba(0,0,0,.6);border:none;color:#fff;cursor:pointer;font-size:.75rem;display:flex;align-items:center;justify-content:center;backdrop-filter:blur(8px);" title="Удалить">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Design detail panel -->
                <div>
                    <?php if ($selectedDesign): ?>
                    <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius-lg);padding:24px;position:sticky;top:20px;">
                        <h3 style="font-family:'Space Grotesk',sans-serif;margin-bottom:16px;font-size:1rem;"><i class="fa-solid fa-circle-info" style="color:var(--accent);margin-right:8px;"></i> <?= htmlspecialchars($selectedDesign['title']) ?></h3>

                        <?php if ($selectedDesign['file_path'] && preg_match('/\.(png|jpg|jpeg|gif|svg)$/i', $selectedDesign['file_path'])): ?>
                        <div style="text-align:center;margin-bottom:20px;">
                            <img src="/<?= htmlspecialchars($selectedDesign['file_path']) ?>" alt="" style="max-width:100%;max-height:250px;border-radius:var(--radius);border:1px solid var(--border);">
                        </div>
                        <?php endif; ?>

                        <div class="detail-row"><span class="detail-label"><i class="fa-solid fa-tag" style="margin-right:4px;"></i> Тип:</span><span class="detail-value"><?= htmlspecialchars($selectedDesign['product_type']) ?></span></div>
                        <div class="detail-row"><span class="detail-label"><i class="fa-solid fa-expand" style="margin-right:4px;"></i> Формат:</span><span class="detail-value"><?= htmlspecialchars($selectedDesign['print_size']) ?></span></div>
                        <?php if ($selectedDesign['tags']): ?>
                        <div class="detail-row"><span class="detail-label"><i class="fa-solid fa-tags" style="margin-right:4px;"></i> Теги:</span><span class="detail-value"><?= htmlspecialchars($selectedDesign['tags']) ?></span></div>
                        <?php endif; ?>
                        <div class="detail-row"><span class="detail-label"><i class="fa-solid fa-calendar" style="margin-right:4px;"></i> Создан:</span><span class="detail-value"><?= date('d.m.Y H:i', strtotime($selectedDesign['created_at'])) ?></span></div>

                        <div style="margin-top:20px;display:flex;flex-direction:column;gap:10px;">
                            <a href="/cabinet/reorder_design.php?id=<?= $selectedDesign['id'] ?>" class="btn btn-primary" style="width:100%;"><i class="fa-solid fa-rotate-right"></i> Перезаказать</a>
                            <a href="/<?= htmlspecialchars($selectedDesign['file_path']) ?>" download class="btn btn-outline" style="width:100%;"><i class="fa-solid fa-download"></i> Скачать файл</a>
                        </div>
                    </div>
                    <?php else: ?>
                    <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius-lg);padding:32px;text-align:center;position:sticky;top:20px;">
                        <i class="fa-solid fa-hand-pointer" style="font-size:2rem;color:var(--text3);margin-bottom:12px;display:block;"></i>
                        <p style="color:var(--text2);font-size:.9rem;">Выберите принт для просмотра</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
