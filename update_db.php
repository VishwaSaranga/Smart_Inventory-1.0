<?php
require_once 'includes/db.php';

$sql = "
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    customer_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    total_price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    status ENUM('No Stock', 'Order Processing', 'Out for Delivery') DEFAULT 'Order Processing'
);
";

if ($conn->query($sql) === TRUE) {
    echo "Orders table created successfully.\n";
} else {
    echo "Error creating orders table: " . $conn->error . "\n";
}

$sql2 = "
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);
";

if ($conn->query($sql2) === TRUE) {
    echo "Order items table created successfully.\n";
} else {
    echo "Error creating order items table: " . $conn->error . "\n";
}

$conn->close();
?>
