CREATE DATABASE IF NOT EXISTS dtf_prints CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE dtf_prints;

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_number VARCHAR(20) UNIQUE NOT NULL,
    order_type ENUM('clothing', 'film') NOT NULL,
    product_name VARCHAR(255) NOT NULL,
    print_location VARCHAR(100),
    print_size VARCHAR(50),
    quantity INT NOT NULL DEFAULT 1,
    garment_size VARCHAR(20),
    garment_color VARCHAR(50),
    customer_name VARCHAR(255) NOT NULL,
    customer_phone VARCHAR(50) NOT NULL,
    customer_telegram VARCHAR(100),
    customer_email VARCHAR(255),
    design_file VARCHAR(500),
    comment TEXT,
    status ENUM('new', 'processing', 'printing', 'ready', 'shipped', 'cancelled') DEFAULT 'new',
    price DECIMAL(10,2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS price_list (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category ENUM('clothing', 'film') NOT NULL,
    product_name VARCHAR(255) NOT NULL,
    print_size VARCHAR(50),
    price DECIMAL(10,2) NOT NULL,
    description TEXT,
    active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO admin_users (username, password_hash) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

INSERT INTO settings (setting_key, setting_value) VALUES
('telegram_bot_token', ''),
('telegram_chat_id', ''),
('site_name', 'DTF Печать'),
('site_phone', ''),
('site_email', ''),
('currency', '₽');

INSERT INTO price_list (category, product_name, print_size, price, description) VALUES
('clothing', 'Футболка', 'A4', 500, 'DTF принт на футболке, формат A4'),
('clothing', 'Футболка', 'A3', 800, 'DTF принт на футболке, формат A3'),
('clothing', 'Футболка', 'A2', 1200, 'DTF принт на футболке, формат A2'),
('clothing', 'Худи', 'A4', 800, 'DTF принт на худи, формат A4'),
('clothing', 'Худи', 'A3', 1200, 'DTF принт на худи, формат A3'),
('clothing', 'Худи', 'A2', 1800, 'DTF принт на худи, формат A2'),
('film', 'DTF плёнка', 'A4', 300, 'DTF transfer плёнка, формат A4'),
('film', 'DTF плёнка', 'A3', 500, 'DTF transfer плёнка, формат A3'),
('film', 'DTF плёнка', 'A2', 800, 'DTF transfer плёнка, формат A2');
