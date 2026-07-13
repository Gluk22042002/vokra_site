<?php
session_start();

define('DB_PATH', __DIR__ . '/db/dtf_prints.sqlite');
define('SITE_NAME', 'DTF Печать');
define('UPLOAD_DIR', __DIR__ . '/uploads/');
define('MAX_FILE_SIZE', 10 * 1024 * 1024);

define('ALLOWED_EXTENSIONS', ['png', 'jpg', 'jpeg', 'gif', 'svg', 'pdf', 'ai', 'psd', 'tiff']);

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO('sqlite:' . DB_PATH);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $pdo->exec('PRAGMA journal_mode=WAL');
        $pdo->exec('PRAGMA foreign_keys=ON');
        $pdo->exec('PRAGMA encoding = "UTF-8"');
    }
    return $pdo;
}

function initDB(): void {
    $pdo = db();

    $pdo->exec("CREATE TABLE IF NOT EXISTS customers (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        email TEXT UNIQUE NOT NULL,
        phone TEXT,
        password_hash TEXT NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS orders (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        order_number TEXT UNIQUE NOT NULL,
        order_type TEXT NOT NULL CHECK(order_type IN ('clothing', 'film')),
        product_name TEXT NOT NULL,
        print_location TEXT,
        print_size TEXT,
        quantity INTEGER NOT NULL DEFAULT 1,
        garment_size TEXT,
        garment_color TEXT,
        customer_name TEXT NOT NULL,
        customer_phone TEXT NOT NULL,
        customer_telegram TEXT,
        customer_email TEXT,
        design_file TEXT,
        comment TEXT,
        status TEXT DEFAULT 'new' CHECK(status IN ('new', 'processing', 'printing', 'ready', 'shipped', 'cancelled')),
        price REAL,
        customer_id INTEGER,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (customer_id) REFERENCES customers(id)
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS designs (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        customer_id INTEGER NOT NULL,
        title TEXT NOT NULL,
        file_path TEXT NOT NULL,
        thumbnail_path TEXT,
        print_size TEXT DEFAULT 'A4',
        product_type TEXT DEFAULT 'Футболка',
        tags TEXT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (customer_id) REFERENCES customers(id)
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS admin_users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username TEXT UNIQUE NOT NULL,
        password_hash TEXT NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS settings (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        setting_key TEXT UNIQUE NOT NULL,
        setting_value TEXT,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS price_list (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        category TEXT NOT NULL CHECK(category IN ('clothing', 'film')),
        product_name TEXT NOT NULL,
        print_size TEXT,
        price REAL NOT NULL,
        description TEXT,
        active INTEGER DEFAULT 1,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    $admin = $pdo->query("SELECT COUNT(*) FROM admin_users")->fetchColumn();
    if ($admin == 0) {
        $hash = password_hash('password', PASSWORD_DEFAULT);
        $pdo->prepare("INSERT INTO admin_users (username, password_hash) VALUES (?, ?)")->execute(['admin', $hash]);
    }

    $hasCustomerId = $pdo->query("SELECT COUNT(*) FROM pragma_table_info('orders') WHERE name='customer_id'")->fetchColumn();
    if (!$hasCustomerId) {
        $pdo->exec("ALTER TABLE orders ADD COLUMN customer_id INTEGER REFERENCES customers(id)");
    }

    $settingsCount = $pdo->query("SELECT COUNT(*) FROM settings")->fetchColumn();
    if ($settingsCount == 0) {
        $insert = $pdo->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)");
        $insert->execute(['telegram_bot_token', '']);
        $insert->execute(['telegram_chat_id', '']);
        $insert->execute(['site_name', 'DTF Печать']);
        $insert->execute(['site_phone', '']);
        $insert->execute(['site_email', '']);
        $insert->execute(['currency', '₽']);
    }

    $pricesCount = $pdo->query("SELECT COUNT(*) FROM price_list")->fetchColumn();
    if ($pricesCount == 0) {
        $insert = $pdo->prepare("INSERT INTO price_list (category, product_name, print_size, price, description) VALUES (?, ?, ?, ?, ?)");
        $insert->execute(['clothing', 'Футболка', 'A4', 500, 'DTF принт на футболке, формат A4']);
        $insert->execute(['clothing', 'Футболка', 'A3', 800, 'DTF принт на футболке, формат A3']);
        $insert->execute(['clothing', 'Футболка', 'A2', 1200, 'DTF принт на футболке, формат A2']);
        $insert->execute(['clothing', 'Худи', 'A4', 800, 'DTF принт на худи, формат A4']);
        $insert->execute(['clothing', 'Худи', 'A3', 1200, 'DTF принт на худи, формат A3']);
        $insert->execute(['clothing', 'Худи', 'A2', 1800, 'DTF принт на худи, формат A2']);
        $insert->execute(['film', 'DTF плёнка', 'A4', 300, 'DTF transfer плёнка, формат A4']);
        $insert->execute(['film', 'DTF плёнка', 'A3', 500, 'DTF transfer плёнка, формат A3']);
        $insert->execute(['film', 'DTF плёнка', 'A2', 800, 'DTF transfer плёнка, формат A2']);
    }
}

function generateOrderNumber(): string {
    return 'DTF-' . date('ymd') . '-' . str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
}

function redirect(string $url): void {
    header("Location: $url");
    exit;
}

function isLoggedIn(): bool {
    return isset($_SESSION['admin_id']);
}

function requireLogin(): void {
    if (!isLoggedIn()) {
        redirect('/admin/login.php');
    }
}

function isCustomerLoggedIn(): bool {
    return isset($_SESSION['customer_id']);
}

function requireCustomerLogin(): void {
    if (!isCustomerLoggedIn()) {
        redirect('/cabinet/login.php');
    }
}

function currentCustomer(): ?array {
    if (!isCustomerLoggedIn()) return null;
    $stmt = db()->prepare("SELECT * FROM customers WHERE id = ?");
    $stmt->execute([$_SESSION['customer_id']]);
    return $stmt->fetch();
}

function getSetting(string $key): ?string {
    $stmt = db()->prepare("SELECT setting_value FROM settings WHERE setting_key = ?");
    $stmt->execute([$key]);
    $row = $stmt->fetch();
    return $row ? $row['setting_value'] : null;
}

function setSetting(string $key, string $value): void {
    $stmt = db()->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON CONFLICT(setting_key) DO UPDATE SET setting_value = ?");
    $stmt->execute([$key, $value, $value]);
}

function sendTelegramNotification(string $message): bool {
    $token = getSetting('telegram_bot_token');
    $chatId = getSetting('telegram_chat_id');

    if (empty($token) || empty($chatId)) {
        return false;
    }

    $url = "https://api.telegram.org/bot{$token}/sendMessage";
    $data = [
        'chat_id' => $chatId,
        'text' => $message,
        'parse_mode' => 'HTML',
    ];

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $data,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 10,
    ]);
    $result = curl_exec($ch);
    curl_close($ch);

    return $result !== false;
}

initDB();
