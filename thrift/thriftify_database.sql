
-- =========================
-- DATABASE
-- =========================
CREATE DATABASE IF NOT EXISTS thriftify;
USE thriftify;

-- =========================
-- ADMIN USERS TABLE
-- =========================
CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Admin user
-- Username: admin
-- Password: admin123
INSERT INTO admin_users (username, password)
VALUES (
    'admin',
    '$2y$10$CxC4z4RM0tEZXsao.o3C8u/yNoWie/ZFdHfSvVLrG3eBYez4TXu.m'
);

-- =========================
-- THRIFT ITEMS (CRUD)
-- =========================
CREATE TABLE IF NOT EXISTS thrift_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample item
INSERT INTO thrift_items (name, description, price, image)
VALUES (
    'Vintage Denim Jacket',
    'Classic blue denim jacket in excellent condition',
    2500,
    'image/item1.jpg'
);

-- =========================
-- CONTACT MESSAGES
-- =========================
CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
