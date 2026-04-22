-- VulnShop Database Schema
-- Intentionally vulnerable for training purposes

CREATE DATABASE IF NOT EXISTS vulnshop;
USE vulnshop;

-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    full_name VARCHAR(100),
    address TEXT,
    phone VARCHAR(20),
    profile_image VARCHAR(255) DEFAULT 'default.png',
    is_admin TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products table
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    stock INT DEFAULT 0,
    image VARCHAR(255),
    category VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Reviews table (for XSS)
CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    user_id INT NOT NULL,
    rating INT DEFAULT 5,
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id),
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Payment uploads table
CREATE TABLE uploads (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    filename VARCHAR(255) NOT NULL,
    original_name VARCHAR(255),
    file_path VARCHAR(255),
    upload_type VARCHAR(50) DEFAULT 'payment',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Branches table (for SSRF)
CREATE TABLE branches (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    location VARCHAR(255),
    api_url VARCHAR(255) NOT NULL,
    is_active TINYINT(1) DEFAULT 1
);

-- Payload logs table (for learning)
CREATE TABLE payload_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    vulnerability_type VARCHAR(50),
    endpoint VARCHAR(255),
    payload TEXT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Settings table (for difficulty levels)
CREATE TABLE settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(50) UNIQUE NOT NULL,
    setting_value VARCHAR(255) NOT NULL
);

-- ===================
-- SEED DATA
-- ===================

-- Default users (passwords are plaintext for easy SQLi - DON'T DO THIS IN REAL APPS!)
INSERT INTO users (username, password, email, full_name, is_admin) VALUES
('admin', 'admin123', 'admin@vulnshop.local', 'Administrator', 1),
('john', 'password123', 'john@example.com', 'John Doe', 0),
('jane', 'jane2024', 'jane@example.com', 'Jane Smith', 0),
('bob', 'bobsecure', 'bob@example.com', 'Bob Wilson', 0),
('alice', 'alice123', 'alice@example.com', 'Alice Brown', 0);

-- Products
INSERT INTO products (name, description, price, stock, category, image) VALUES
('Laptop Pro X1', 'High-performance laptop with 16GB RAM, 512GB SSD', 1299.99, 15, 'Electronics', 'laptop.jpg'),
('Wireless Mouse', 'Ergonomic wireless mouse with long battery life', 29.99, 50, 'Accessories', 'mouse.jpg'),
('Mechanical Keyboard', 'RGB mechanical keyboard with Cherry MX switches', 149.99, 30, 'Accessories', 'keyboard.jpg'),
('4K Monitor', '27-inch 4K UHD monitor with HDR support', 449.99, 20, 'Electronics', 'monitor.jpg'),
('USB-C Hub', '7-in-1 USB-C hub with HDMI and card reader', 59.99, 100, 'Accessories', 'hub.jpg'),
('Smartphone X', 'Latest smartphone with 128GB storage', 899.99, 25, 'Electronics', 'phone.jpg'),
('Wireless Earbuds', 'True wireless earbuds with noise cancellation', 199.99, 40, 'Audio', 'earbuds.jpg'),
('Tablet Pro', '10-inch tablet with stylus support', 599.99, 18, 'Electronics', 'tablet.jpg');

-- Sample reviews (safe ones)
INSERT INTO reviews (product_id, user_id, rating, comment) VALUES
(1, 2, 5, 'Amazing laptop! Fast and reliable.'),
(1, 3, 4, 'Great performance, but a bit heavy.'),
(2, 4, 5, 'Best mouse I have ever used!'),
(3, 2, 5, 'The RGB lighting is fantastic.'),
(4, 5, 4, 'Beautiful display, perfect for design work.');

-- Branches for SSRF testing
INSERT INTO branches (name, location, api_url) VALUES
('Main Warehouse', 'New York, NY', 'http://localhost:5001/api/stock'),
('West Coast Hub', 'Los Angeles, CA', 'http://localhost:5002/api/stock'),
('East Distribution', 'Miami, FL', 'http://localhost:5003/api/stock'),
('Internal API', 'Internal Network', 'http://127.0.0.1:9999/internal'),
('Cloud Metadata', 'AWS Region', 'http://169.254.169.254/latest/meta-data/');

-- Default settings
INSERT INTO settings (setting_key, setting_value) VALUES
('difficulty', 'easy'),
('sqli_enabled', '1'),
('xss_enabled', '1'),
('idor_enabled', '1'),
('csrf_enabled', '1'),
('upload_enabled', '1'),
('ssrf_enabled', '1'),
('logging_enabled', '1');
