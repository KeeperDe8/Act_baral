-- Database schema for Advanced User Account Security
-- Create database first: CREATE DATABASE mike_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(120) NOT NULL UNIQUE,
    first_name VARCHAR(80) NOT NULL,
    last_name VARCHAR(80) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin','staff','guest','regular') NOT NULL,
    status ENUM('active','pending','disabled') NOT NULL DEFAULT 'active',
    failed_attempts INT NOT NULL DEFAULT 0,
    lock_until DATETIME NULL,
    created_at DATETIME NOT NULL
);

CREATE TABLE IF NOT EXISTS otp_codes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    code VARCHAR(10) NOT NULL,
    expires_at DATETIME NOT NULL,
    verified_at DATETIME NULL,
    created_at DATETIME NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    description TEXT NULL,
    price DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL
);

CREATE TABLE IF NOT EXISTS carts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS cart_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cart_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    UNIQUE KEY unique_cart_product (cart_id, product_id),
    FOREIGN KEY (cart_id) REFERENCES carts(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    status ENUM('pending','approved','shipped') NOT NULL DEFAULT 'pending',
    total DECIMAL(10,2) NOT NULL,
    created_at DATETIME NOT NULL,
    approved_at DATETIME NULL,
    approved_by INT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (approved_by) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS audit_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    action VARCHAR(100) NOT NULL,
    details TEXT NOT NULL,
    ip_address VARCHAR(45) NULL,
    created_at DATETIME NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS email_outbox (
    id INT AUTO_INCREMENT PRIMARY KEY,
    recipient VARCHAR(120) NOT NULL,
    subject VARCHAR(150) NOT NULL,
    body TEXT NOT NULL,
    created_at DATETIME NOT NULL
);

-- Seed data
INSERT INTO users (username, email, first_name, last_name, password_hash, role, status, failed_attempts, lock_until, created_at) VALUES
('admin_sec', 'admin_sec@example.com', 'Admin', 'Security', '$2y$10$YC9Y1HAElbB80dAghs6Q8OiGjDXXctCkE.bydztRN4A1eOp3jMH0W', 'admin', 'active', 0, NULL, NOW()),
('staff_user', 'staff_user@example.com', 'Staff', 'User', '$2y$10$IUHcdSucFr73DvVudNKwHuex2quSggB9fuH7ESP2GFk66DyML9n/C', 'staff', 'active', 0, NULL, NOW()),
('guest_user', 'guest_user@example.com', 'Guest', 'User', '$2y$10$c4wmjQ59ZCXfzHemKugDz.td4tBuJyFuCnywK7./wDibZx.B1APoS', 'guest', 'active', 0, NULL, NOW()),
('customer_user', 'customer_user@example.com', 'Customer', 'User', '$2y$10$s.aVYd7AgJv.MlhEAr5QWOPLxlecnXaD1roLYQG41YNjhvOgMWk8a', 'regular', 'active', 0, NULL, NOW())
ON DUPLICATE KEY UPDATE
    email = VALUES(email),
    first_name = VALUES(first_name),
    last_name = VALUES(last_name),
    password_hash = VALUES(password_hash),
    role = VALUES(role),
    status = VALUES(status),
    failed_attempts = VALUES(failed_attempts),
    lock_until = VALUES(lock_until);

INSERT INTO products (name, description, price, stock, created_at, updated_at)
SELECT 'AMD Ryzen 5 5600', '6-Core 12-Thread Desktop Processor', 6995.00, 12, NOW(), NOW()
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'AMD Ryzen 5 5600');

INSERT INTO products (name, description, price, stock, created_at, updated_at)
SELECT 'Intel Core i5-12400F', '6-Core 12-Thread Desktop Processor (No iGPU)', 7895.00, 10, NOW(), NOW()
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Intel Core i5-12400F');

INSERT INTO products (name, description, price, stock, created_at, updated_at)
SELECT 'NVIDIA GeForce RTX 4060 8GB', '8GB GDDR6 Graphics Card', 19995.00, 6, NOW(), NOW()
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'NVIDIA GeForce RTX 4060 8GB');

INSERT INTO products (name, description, price, stock, created_at, updated_at)
SELECT 'AMD Radeon RX 7600 8GB', '8GB GDDR6 Graphics Card', 17995.00, 6, NOW(), NOW()
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'AMD Radeon RX 7600 8GB');

INSERT INTO products (name, description, price, stock, created_at, updated_at)
SELECT '16GB DDR4 3200MHz (2x8GB)', 'Dual-channel RAM kit', 2295.00, 20, NOW(), NOW()
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = '16GB DDR4 3200MHz (2x8GB)');

INSERT INTO products (name, description, price, stock, created_at, updated_at)
SELECT '32GB DDR4 3200MHz (2x16GB)', 'Dual-channel RAM kit', 3995.00, 14, NOW(), NOW()
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = '32GB DDR4 3200MHz (2x16GB)');

INSERT INTO products (name, description, price, stock, created_at, updated_at)
SELECT '1TB NVMe SSD', 'PCIe NVMe M.2 Solid State Drive', 3495.00, 18, NOW(), NOW()
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = '1TB NVMe SSD');

INSERT INTO products (name, description, price, stock, created_at, updated_at)
SELECT 'B550 ATX Motherboard', 'AMD AM4 Motherboard with PCIe 4.0', 5495.00, 8, NOW(), NOW()
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'B550 ATX Motherboard');

INSERT INTO products (name, description, price, stock, created_at, updated_at)
SELECT '650W 80+ Bronze PSU', 'Reliable power supply unit', 2995.00, 12, NOW(), NOW()
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = '650W 80+ Bronze PSU');

INSERT INTO products (name, description, price, stock, created_at, updated_at)
SELECT 'ATX Mid Tower Case', 'Tempered glass, good airflow', 2495.00, 10, NOW(), NOW()
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'ATX Mid Tower Case');
