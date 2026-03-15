CREATE DATABASE IF NOT EXISTS smart_inventory;
USE smart_inventory;

-- Drop existing tables to recreate
DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS users;

-- Create users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('super_admin', 'user') DEFAULT 'user'
);

-- Insert super admin user. Password is '15155'
INSERT INTO users (username, password, role) VALUES 
('admin@horizonretail.com', '$2y$10$zxoGSAJznIXywPVo5gWYWu54iLTWXKZxftF90dJ.6nANAcaMyJWQO', 'super_admin');

-- Create products table
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    stock_level INT NOT NULL DEFAULT 0,
    image VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample data
INSERT INTO products (name, description, price, stock_level, image) VALUES 
('Ergonomic Office Chair', 'High back office chair with adjustable lumbar support.', 149.99, 25, ''),
('Adjustable Standing Desk', 'Electric sit-stand desk, 48 inches.', 299.00, 10, ''),
('Wireless Mouse', 'Ergonomic wireless mouse with 6 buttons.', 24.50, 150, ''),
('Mechanical Keyboard', 'RGB mechanical keyboard with blue switches.', 89.99, 45, '');

-- Create orders table
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    customer_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    total_price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    status ENUM('No Stock', 'Order Processing', 'Out for Delivery') DEFAULT 'Order Processing'
);

-- Create order items table
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);
