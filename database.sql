-- ============================================
-- JUNOOB AL DOHA TRADING - Database Schema
-- ============================================

CREATE DATABASE IF NOT EXISTS junoob_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE junoob_store;

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    avatar VARCHAR(255) DEFAULT 'default.png',
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Admin Table
CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(150),
    name VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Categories Table
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL,
    description TEXT,
    image VARCHAR(255),
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products Table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    name VARCHAR(200) NOT NULL,
    slug VARCHAR(200) UNIQUE NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    sale_price DECIMAL(10,2) DEFAULT NULL,
    stock INT DEFAULT 100,
    unit VARCHAR(50) DEFAULT 'kg',
    image VARCHAR(255),
    gallery JSON,
    is_featured TINYINT(1) DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    views INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- Orders Table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    order_number VARCHAR(50) UNIQUE NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    discount DECIMAL(10,2) DEFAULT 0,
    shipping_fee DECIMAL(10,2) DEFAULT 0,
    final_price DECIMAL(10,2) NOT NULL,
    status ENUM('pending','confirmed','processing','shipped','delivered','cancelled','refunded') DEFAULT 'pending',
    payment_method VARCHAR(50) DEFAULT 'cod',
    payment_status ENUM('pending','paid','failed','refunded') DEFAULT 'pending',
    shipping_name VARCHAR(100),
    shipping_phone VARCHAR(20),
    shipping_address TEXT,
    shipping_city VARCHAR(100),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Order Items Table
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT,
    product_name VARCHAR(200) NOT NULL,
    product_image VARCHAR(255),
    quantity INT NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
);

-- Wishlist Table
CREATE TABLE IF NOT EXISTS wishlist (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_wish (user_id, product_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Reviews Table
CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    user_id INT NOT NULL,
    rating TINYINT NOT NULL CHECK (rating BETWEEN 1 AND 5),
    title VARCHAR(200),
    comment TEXT,
    is_approved TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_review (product_id, user_id),
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Coupons Table
CREATE TABLE IF NOT EXISTS coupons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) UNIQUE NOT NULL,
    type ENUM('percentage','fixed') DEFAULT 'percentage',
    value DECIMAL(10,2) NOT NULL,
    min_order DECIMAL(10,2) DEFAULT 0,
    max_uses INT DEFAULT 100,
    used_count INT DEFAULT 0,
    expires_at DATE,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Contact Messages Table
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(20),
    subject VARCHAR(200),
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Banners Table
CREATE TABLE IF NOT EXISTS banners (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200),
    subtitle TEXT,
    image VARCHAR(255) NOT NULL,
    link VARCHAR(255),
    is_active TINYINT(1) DEFAULT 1,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Settings Table
CREATE TABLE IF NOT EXISTS settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ============================================
-- DEFAULT DATA
-- ============================================

-- Default Admin (password: admin123)
INSERT INTO admin (username, password, email, name) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@junoob.com', 'Super Admin');

-- Default Categories
INSERT INTO categories (name, slug, description) VALUES
('Grains & Rice', 'grains-rice', 'Premium quality grains and rice varieties'),
('Spices', 'spices', 'Aromatic spices and blends from around the world'),
('Dry Fruits', 'dry-fruits', 'Fresh and premium dry fruits and nuts'),
('Specialty Foods', 'specialty-foods', 'Unique and specialty food items');

-- Default Products
INSERT INTO products (category_id, name, slug, description, price, sale_price, unit, is_featured) VALUES
(1, 'Aish (Traditional Bread)', 'aish-traditional-bread', 'Freshly baked traditional Arabic flatbread, made from the finest wheat flour. A staple of Middle Eastern cuisine, perfect for every meal.', 5.00, NULL, 'pack', 1),
(1, 'Phol (Fava Beans)', 'phol-fava-beans', 'Premium quality dried fava beans, carefully selected and cleaned. Rich in protein and fiber, a nutritious addition to your diet.', 8.50, 7.50, 'kg', 1),
(1, 'Tiban (Barley)', 'tiban-barley', 'High-quality whole grain barley, sourced from the finest farms. Excellent for soups, stews, and traditional dishes.', 12.00, NULL, 'kg', 1),
(2, 'Spices Mix (Baharat)', 'spices-mix-baharat', 'Our signature blend of premium spices including cardamom, cinnamon, black pepper, cloves, and nutmeg. Perfect for grills, stews, and rice.', 15.00, 12.00, 'pack', 1),
(1, 'Premium Basmati Rice', 'premium-basmati-rice', 'Extra long grain premium basmati rice, aged to perfection for the finest aroma and taste. The gold standard for every rice dish.', 35.00, 30.00, 'kg', 1),
(3, 'Premium Dry Fruits Mix', 'premium-dry-fruits-mix', 'A curated selection of the finest dry fruits including almonds, cashews, pistachios, raisins, and dates from across the world.', 45.00, NULL, 'kg', 1);

-- Default Settings
INSERT INTO settings (setting_key, setting_value) VALUES
('store_name', 'Junoob AL Doha Trading'),
('store_email', 'info@junoob.com'),
('store_phone', '+974-55123456'),
('store_whatsapp', '+97455123456'),
('store_address', 'Al Wakra, Doha, Qatar'),
('currency', 'QAR'),
('currency_symbol', 'ر.ق'),
('shipping_fee', '10'),
('free_shipping_above', '200'),
('meta_description', 'Junoob AL Doha Trading - Premium food products delivered to your door in Qatar'),
('facebook_url', 'https://facebook.com/junoob'),
('instagram_url', 'https://instagram.com/junoob'),
('twitter_url', 'https://twitter.com/junoob');

-- Sample Coupon
INSERT INTO coupons (code, type, value, min_order, max_uses) VALUES
('WELCOME10', 'percentage', 10, 50, 500),
('SAVE20', 'fixed', 20, 100, 200);

-- ============================================
-- ADMIN LOGIN CREDENTIALS
-- Username: admin
-- Password: password  (change after first login via Admin > Settings)
-- ============================================
