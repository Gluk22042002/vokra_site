<?php
require __DIR__ . '/../config.php';

if (isCustomerLoggedIn()) {
    redirect('/cabinet/');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';

    if (empty($name) || empty($email) || empty($password)) {
        $error = 'Заполните все обязательные поля';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Некорректный email';
    } elseif (strlen($password) < 6) {
        $error = 'Пароль минимум 6 символов';
    } elseif ($password !== $password2) {
        $error = 'Пароли не совпадают';
    } else {
        $exists = db()->prepare("SELECT id FROM customers WHERE email = ?");
        $exists->execute([$email]);
        if ($exists->fetch()) {
            $error = 'Email уже зарегистрирован';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = db()->prepare("INSERT INTO customers (name, email, phone, password_hash) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $email, $phone, $hash]);
            $_SESSION['customer_id'] = db()->lastInsertId();
            $_SESSION['customer_name'] = $name;
            redirect('/cabinet/');
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация — <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
    <div class="login-page">
        <form class="login-form" method="POST">
            <a href="/" class="logo" style="justify-content:center; margin-bottom:28px;">
                <img src="/assets/img/logo.svg" alt="<?= SITE_NAME ?>" style="height:44px;width:auto;">
            </a>

            <h1 style="text-align:center;margin-bottom:8px;font-family:'Space Grotesk',sans-serif;font-size:1.4rem;">
                <i class="fa-solid fa-user-plus" style="color:var(--accent);margin-right:8px;"></i> Регистрация
            </h1>
            <p style="text-align:center;color:var(--text2);margin-bottom:28px;font-size:.9rem;">Создайте аккаунт для отслеживания заказов</p>

            <?php if ($error): ?>
                <div class="alert alert-danger"><i class="fa-solid fa-circle-exclamation"></i> <?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <div class="form-group">
                <label for="name"><i class="fa-solid fa-user"></i> Имя *</label>
                <input type="text" name="name" id="name" required placeholder="Ваше имя" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="email"><i class="fa-solid fa-envelope"></i> Email *</label>
                <input type="email" name="email" id="email" required placeholder="mail@example.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="phone"><i class="fa-solid fa-phone"></i> Телефон</label>
                <input type="tel" name="phone" id="phone" placeholder="+7 (999) 123-45-67" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="password"><i class="fa-solid fa-lock"></i> Пароль *</label>
                <input type="password" name="password" id="password" required minlength="6" placeholder="Минимум 6 символов">
            </div>
            <div class="form-group">
                <label for="password2"><i class="fa-solid fa-shield-halved"></i> Подтвердите пароль *</label>
                <input type="password" name="password2" id="password2" required minlength="6" placeholder="Повторите пароль">
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;margin-top:8px;"><i class="fa-solid fa-user-plus"></i> Зарегистрироваться</button>

            <p style="text-align:center;margin-top:20px;font-size:.88rem;color:var(--text2);">
                Уже есть аккаунт? <a href="/cabinet/login.php" style="color:var(--accent);text-decoration:none;font-weight:600;">Войти</a>
            </p>
        </form>
    </div>
</body>
</html>
