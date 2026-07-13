<?php
require __DIR__ . '/../config.php';
requireCustomerLogin();

$customer = currentCustomer();
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'update_profile') {
        $name = trim($_POST['name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');

        if (empty($name)) {
            $error = 'Введите имя';
        } else {
            $stmt = db()->prepare("UPDATE customers SET name = ?, phone = ? WHERE id = ?");
            $stmt->execute([$name, $phone, $_SESSION['customer_id']]);
            $_SESSION['customer_name'] = $name;
            $success = 'Профиль обновлён';
            $customer = currentCustomer();
        }
    }

    if ($action === 'change_password') {
        $newPass = $_POST['new_password'] ?? '';
        $confirmPass = $_POST['confirm_password'] ?? '';

        if (strlen($newPass) < 6) {
            $error = 'Пароль минимум 6 символов';
        } elseif ($newPass !== $confirmPass) {
            $error = 'Пароли не совпадают';
        } else {
            $hash = password_hash($newPass, PASSWORD_DEFAULT);
            $stmt = db()->prepare("UPDATE customers SET password_hash = ? WHERE id = ?");
            $stmt->execute([$hash, $_SESSION['customer_id']]);
            $success = 'Пароль изменён';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Профиль — <?= SITE_NAME ?></title>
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
                <a href="/cabinet/workspace.php"><i class="fa-solid fa-palette"></i> Мои принты</a>
                <a href="/cabinet/profile.php" class="active"><i class="fa-solid fa-user-gear"></i> Профиль</a>
                <a href="/cabinet/logout.php"><i class="fa-solid fa-right-from-bracket"></i> Выход</a>
            </nav>
        </aside>

        <main class="admin-content">
            <div class="admin-header">
                <h1 style="font-family:'Space Grotesk',sans-serif;"><i class="fa-solid fa-user-gear" style="color:var(--accent)"></i> Профиль</h1>
            </div>

            <?php if ($success): ?>
                <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> <?= htmlspecialchars($success) ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert alert-danger"><i class="fa-solid fa-circle-exclamation"></i> <?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">
                <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius-lg);padding:28px 32px;">
                    <h3 style="font-family:'Space Grotesk',sans-serif;margin-bottom:20px;font-size:1rem;"><i class="fa-solid fa-user" style="color:var(--accent);margin-right:8px;"></i> Личные данные</h3>
                    <form method="POST">
                        <input type="hidden" name="action" value="update_profile">
                        <div class="form-group" style="margin-bottom:16px;">
                            <label><i class="fa-solid fa-user"></i> Имя</label>
                            <input type="text" name="name" value="<?= htmlspecialchars($customer['name']) ?>" required>
                        </div>
                        <div class="form-group" style="margin-bottom:16px;">
                            <label><i class="fa-solid fa-envelope"></i> Email</label>
                            <input type="email" value="<?= htmlspecialchars($customer['email']) ?>" disabled style="opacity:.6;">
                            <small style="color:var(--text3);font-size:.8rem;">Email нельзя изменить</small>
                        </div>
                        <div class="form-group" style="margin-bottom:20px;">
                            <label><i class="fa-solid fa-phone"></i> Телефон</label>
                            <input type="tel" name="phone" value="<?= htmlspecialchars($customer['phone'] ?? '') ?>" placeholder="+7 (999) 123-45-67">
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Сохранить</button>
                    </form>
                </div>

                <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius-lg);padding:28px 32px;">
                    <h3 style="font-family:'Space Grotesk',sans-serif;margin-bottom:20px;font-size:1rem;"><i class="fa-solid fa-lock" style="color:var(--accent);margin-right:8px;"></i> Изменить пароль</h3>
                    <form method="POST">
                        <input type="hidden" name="action" value="change_password">
                        <div class="form-group" style="margin-bottom:16px;">
                            <label><i class="fa-solid fa-key"></i> Новый пароль</label>
                            <input type="password" name="new_password" required minlength="6" placeholder="Минимум 6 символов">
                        </div>
                        <div class="form-group" style="margin-bottom:20px;">
                            <label><i class="fa-solid fa-shield-halved"></i> Подтвердите</label>
                            <input type="password" name="confirm_password" required minlength="6" placeholder="Повторите пароль">
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-key"></i> Изменить пароль</button>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
