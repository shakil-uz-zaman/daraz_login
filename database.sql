-- Create Database
CREATE DATABASE IF NOT EXISTS daraz_db;
USE daraz_db;

-- Create Users Table
CREATE TABLE IF NOT EXISTS users (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(15),
    password VARCHAR(255) NOT NULL,
    profile_image VARCHAR(255),
    address TEXT,
    city VARCHAR(50),
    country VARCHAR(50),
    zip_code VARCHAR(10),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Create Products Table
CREATE TABLE IF NOT EXISTS products (
    product_id INT PRIMARY KEY AUTO_INCREMENT,
    product_name VARCHAR(255) NOT NULL,
    category VARCHAR(100),
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    discount_price DECIMAL(10, 2),
    discount_percent INT DEFAULT 0,
    stock INT DEFAULT 0,
    image_url VARCHAR(255),
    rating DECIMAL(3, 2) DEFAULT 0,
    reviews_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Create Cart Table
CREATE TABLE IF NOT EXISTS cart (
    cart_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE
);

-- Create Orders Table
CREATE TABLE IF NOT EXISTS orders (
    order_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    total_price DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    shipping_address TEXT,
    payment_method VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Create Order Items Table
CREATE TABLE IF NOT EXISTS order_items (
    order_item_id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE
);

-- Create Reviews Table
CREATE TABLE IF NOT EXISTS reviews (
    review_id INT PRIMARY KEY AUTO_INCREMENT,
    product_id INT NOT NULL,
    user_id INT NOT NULL,
    rating INT,
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Insert Sample Products
INSERT INTO products (product_name, category, description, price, discount_percent, stock, image_url, rating, reviews_count) VALUES
('Himalaya Men Power Bright Shampoo', 'Personal Care', 'Professional men shampoo with natural ingredients', 299, 15, 100, 'https://via.placeholder.com/300x300?text=Himalaya+Shampoo', 4.5, 245),
('Anti Hair Fall Shampoo', 'Personal Care', 'Organic anti-hair fall formula for healthy hair', 350, 20, 85, 'https://via.placeholder.com/300x300?text=Anti+Hair+Fall', 4.7, 189),
('Neem Face Wash', 'Personal Care', 'Pure neem for clear and fresh skin', 199, 10, 120, 'https://via.placeholder.com/300x300?text=Neem+Face+Wash', 4.3, 156),
('Organic Hair Oil', 'Personal Care', 'Natural hair oil for strong hair growth', 249, 25, 95, 'https://via.placeholder.com/300x300?text=Hair+Oil', 4.6, 278),
('Charcoal Face Mask', 'Personal Care', 'Deep cleansing charcoal mask', 499, 30, 60, 'https://via.placeholder.com/300x300?text=Face+Mask', 4.8, 342),
('Herbal Bath Soap', 'Personal Care', 'Natural herbal soap for body care', 149, 12, 150, 'https://via.placeholder.com/300x300?text=Soap', 4.4, 128),
('Moisturizing Cream', 'Personal Care', 'Rich moisturizer for dry skin', 599, 20, 75, 'https://via.placeholder.com/300x300?text=Cream', 4.5, 201),
('Vitamin C Serum', 'Personal Care', 'Brightening vitamin C serum', 799, 35, 50, 'https://via.placeholder.com/300x300?text=Serum', 4.9, 456),
('Sunscreen SPF 50', 'Personal Care', 'UV protection sunscreen', 399, 15, 110, 'https://via.placeholder.com/300x300?text=Sunscreen', 4.6, 334),
('Body Lotion', 'Personal Care', 'Lightweight body moisturizer', 349, 18, 95, 'https://via.placeholder.com/300x300?text=Lotion', 4.4, 267),
('Lip Balm', 'Personal Care', 'Hydrating lip balm with natural oils', 149, 10, 200, 'https://via.placeholder.com/300x300?text=Lip+Balm', 4.7, 189),
('Hair Conditioner', 'Personal Care', 'Silky smooth hair conditioner', 249, 20, 85, 'https://via.placeholder.com/300x300?text=Conditioner', 4.5, 145);
