<?php
require __DIR__ . '/../config.php';

if (isCustomerLoggedIn()) {
    redirect('/cabinet/');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Заполните email и пароль';
    } else {
        $stmt = db()->prepare("SELECT * FROM customers WHERE email = ?");
        $stmt->execute([$email]);
        $customer = $stmt->fetch();

        if ($customer && password_verify($password, $customer['password_hash'])) {
            $_SESSION['customer_id'] = $customer['id'];
            $_SESSION['customer_name'] = $customer['name'];
            redirect('/cabinet/');
        } else {
            $error = 'Неверный email или пароль';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход — <?= SITE_NAME ?></title>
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
                <i class="fa-solid fa-right-to-bracket" style="color:var(--accent);margin-right:8px;"></i> Вход в кабинет
            </h1>
            <p style="text-align:center;color:var(--text2);margin-bottom:28px;font-size:.9rem;">Войдите, чтобы отслеживать заказы</p>

            <?php if ($error): ?>
                <div class="alert alert-danger"><i class="fa-solid fa-circle-exclamation"></i> <?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <div class="form-group">
                <label for="email"><i class="fa-solid fa-envelope"></i> Email</label>
                <input type="email" name="email" id="email" required autofocus placeholder="mail@example.com">
            </div>
            <div class="form-group">
                <label for="password"><i class="fa-solid fa-lock"></i> Пароль</label>
                <input type="password" name="password" id="password" required placeholder="••••••••">
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;margin-top:8px;"><i class="fa-solid fa-right-to-bracket"></i> Войти</button>

            <p style="text-align:center;margin-top:20px;font-size:.88rem;color:var(--text2);">
                Нет аккаунта? <a href="/cabinet/register.php" style="color:var(--accent);text-decoration:none;font-weight:600;">Зарегистрироваться</a>
            </p>
        </form>
    </div>
</body>
</html>
