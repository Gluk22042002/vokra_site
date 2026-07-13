<?php
require __DIR__ . '/../config.php';
requireLogin();

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'update_settings') {
        setSetting('telegram_bot_token', trim($_POST['telegram_bot_token'] ?? ''));
        setSetting('telegram_chat_id', trim($_POST['telegram_chat_id'] ?? ''));
        setSetting('site_name', trim($_POST['site_name'] ?? SITE_NAME));
        setSetting('site_phone', trim($_POST['site_phone'] ?? ''));
        setSetting('site_email', trim($_POST['site_email'] ?? ''));
        $success = 'Настройки сохранены';
    }

    if ($action === 'change_password') {
        $newPass = $_POST['new_password'] ?? '';
        $confirmPass = $_POST['confirm_password'] ?? '';

        if (strlen($newPass) < 6) {
            $error = 'Пароль должен быть минимум 6 символов';
        } elseif ($newPass !== $confirmPass) {
            $error = 'Пароли не совпадают';
        } else {
            $hash = password_hash($newPass, PASSWORD_DEFAULT);
            $stmt = db()->prepare("UPDATE admin_users SET password_hash = ? WHERE id = ?");
            $stmt->execute([$hash, $_SESSION['admin_id']]);
            $success = 'Пароль изменён';
        }
    }

    if ($action === 'test_telegram') {
        $result = sendTelegramNotification("Тестовое уведомление от " . getSetting('site_name') . "\nВремя: " . date('d.m.Y H:i:s'));
        $success = $result ? 'Тестовое уведомление отправлено!' : 'Ошибка отправки. Проверьте токен и Chat ID.';
    }
}

$settings = [
    'telegram_bot_token' => getSetting('telegram_bot_token') ?? '',
    'telegram_chat_id' => getSetting('telegram_chat_id') ?? '',
    'site_name' => getSetting('site_name') ?? SITE_NAME,
    'site_phone' => getSetting('site_phone') ?? '',
    'site_email' => getSetting('site_email') ?? '',
];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Настройки — <?= SITE_NAME ?></title>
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
                <a href="/admin/prices.php"><i class="fa-solid fa-ruble-sign"></i> Цены</a>
                <a href="/admin/gang-sheet.php"><i class="fa-solid fa-layer-group"></i> Лист подбора</a>
                <a href="/admin/settings.php" class="active"><i class="fa-solid fa-gear"></i> Настройки</a>
                <a href="/admin/logout.php"><i class="fa-solid fa-right-from-bracket"></i> Выход</a>
            </nav>
        </aside>

        <main class="admin-content">
            <div class="admin-header">
                <h1><i class="fa-solid fa-gear" style="color:var(--accent)"></i> Настройки</h1>
            </div>

            <?php if ($success): ?>
                <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> <?= htmlspecialchars($success) ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert alert-danger"><i class="fa-solid fa-circle-exclamation"></i> <?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <h2 style="margin-bottom:20px;font-family:'Space Grotesk',sans-serif;"><i class="fa-solid fa-sliders" style="color:var(--accent);margin-right:8px;"></i> Основные настройки</h2>
            <form method="POST" class="settings-form" style="margin-bottom:48px;">
                <input type="hidden" name="action" value="update_settings">

                <div class="form-group">
                    <label for="site_name"><i class="fa-solid fa-tag"></i> Название сайта</label>
                    <input type="text" name="site_name" id="site_name" value="<?= htmlspecialchars($settings['site_name']) ?>">
                </div>
                <div class="form-group">
                    <label for="site_phone"><i class="fa-solid fa-phone"></i> Телефон</label>
                    <input type="text" name="site_phone" id="site_phone" value="<?= htmlspecialchars($settings['site_phone']) ?>" placeholder="+7 (999) 123-45-67">
                </div>
                <div class="form-group">
                    <label for="site_email"><i class="fa-solid fa-envelope"></i> Email</label>
                    <input type="email" name="site_email" id="site_email" value="<?= htmlspecialchars($settings['site_email']) ?>">
                </div>

                <h2 style="margin:36px 0 20px;font-family:'Space Grotesk',sans-serif;"><i class="fa-brands fa-telegram" style="color:var(--accent);margin-right:8px;"></i> Telegram уведомления</h2>

                <div class="form-group">
                    <label for="telegram_bot_token"><i class="fa-solid fa-key"></i> Bot Token</label>
                    <input type="text" name="telegram_bot_token" id="telegram_bot_token" value="<?= htmlspecialchars($settings['telegram_bot_token']) ?>" placeholder="123456789:ABCdefGhi...">
                    <small style="color:var(--text3); margin-top:6px; display:block;">Получите у @BotFather в Telegram</small>
                </div>
                <div class="form-group">
                    <label for="telegram_chat_id"><i class="fa-solid fa-hashtag"></i> Chat ID</label>
                    <input type="text" name="telegram_chat_id" id="telegram_chat_id" value="<?= htmlspecialchars($settings['telegram_chat_id']) ?>" placeholder="123456789">
                    <small style="color:var(--text3); margin-top:6px; display:block;">Узнайте у @userinfobot или @getmyid_bot</small>
                </div>

                <div style="display:flex; gap:10px;">
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Сохранить</button>
                    <button type="submit" name="action" value="test_telegram" class="btn btn-outline"><i class="fa-brands fa-telegram"></i> Тест Telegram</button>
                </div>
            </form>

            <h2 style="margin-bottom:20px;font-family:'Space Grotesk',sans-serif;"><i class="fa-solid fa-lock" style="color:var(--accent);margin-right:8px;"></i> Изменить пароль</h2>
            <form method="POST" class="settings-form">
                <input type="hidden" name="action" value="change_password">

                <div class="form-group">
                    <label for="new_password"><i class="fa-solid fa-key"></i> Новый пароль</label>
                    <input type="password" name="new_password" id="new_password" required minlength="6" placeholder="Минимум 6 символов">
                </div>
                <div class="form-group">
                    <label for="confirm_password"><i class="fa-solid fa-shield-halved"></i> Подтвердите пароль</label>
                    <input type="password" name="confirm_password" id="confirm_password" required minlength="6" placeholder="Повторите пароль">
                </div>

                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-key"></i> Изменить пароль</button>
            </form>
        </main>
    </div>
</body>
</html>
