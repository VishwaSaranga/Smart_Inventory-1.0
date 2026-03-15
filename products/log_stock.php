<?php
$host = '127.0.0.1';
$db   = 'smart_inventory';
$user = 'root';
$pass = ''; // Leave blank for default local environments like XAMPP
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    die("Database connection failed. Error: " . $e->getMessage());
}

$message = '';

// Handle stock update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_stock') {
    $product_id = $_POST['product_id'];
    $new_stock = $_POST['new_stock'];
    
    $stmt = $pdo->prepare('UPDATE products SET stock_level = ? WHERE id = ?');
    if ($stmt->execute([$new_stock, $product_id])) {
        $message = "Stock updated successfully!";
    } else {
        $message = "Failed to update stock.";
    }
}

// Handle adding new product
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_product') {
    $name = $_POST['name'] ?? '';
    $description = $_POST['description'] ?? '';
    $price = $_POST['price'] ?? 0;
    $stock_level = $_POST['stock_level'] ?? 0;
    
    $image_path = null;
    
    // File upload logic
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        $fileName = basename($_FILES['image']['name']);
        // Enhance security with unique filename replacing spaces/specials
        $uniqueFileName = time() . '_' . preg_replace("/[^a-zA-Z0-9.-]/", "_", $fileName);
        $targetFilePath = $uploadDir . $uniqueFileName;
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFilePath)) {
            $image_path = $targetFilePath;
        } else {
            $message = "Error uploading file.";
        }
    }
    
    if (empty($message) || $message === "Error uploading file.") {
        $stmt = $pdo->prepare('INSERT INTO products (name, description, price, stock_level, image_path) VALUES (?, ?, ?, ?, ?)');
        if ($stmt->execute([$name, $description, $price, $stock_level, $image_path])) {
            $message = isset($image_path) ? "Product and image added successfully!" : "Product added successfully! (No image uploaded)";
        } else {
            $message = "Error adding product to the database.";
        }
    }
}

// Fetch products for dropdown
$stmt = $pdo->query('SELECT id, name, stock_level FROM products');
$products = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="/SmartInventory/assets/img/logo.ico" type="image/x-icon">
    <title>SmartInventory - Log Stock</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 20px; background-color: #f9f9f9; color: #333; }
        .container { max-width: 1000px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        h1, h2 { color: #2c3e50; }
        .navbar { margin-bottom: 30px; border-bottom: 2px solid #3498db; padding-bottom: 10px; }
        .navbar a { margin-right: 20px; text-decoration: none; color: #3498db; font-weight: bold; }
        .navbar a:hover { color: #2980b9; }
        .form-section { margin-bottom: 40px; padding: 25px; border: 1px solid #e1e1e1; border-radius: 6px; background-color: #fafafa; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 8px; font-weight: 600; color: #444; }
        input[type="text"], input[type="number"], select, textarea { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        input[type="file"] { padding: 5px; }
        button { padding: 10px 20px; background-color: #2ecc71; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; font-weight: bold; }
        button:hover { background-color: #27ae60; }
        .message { padding: 15px; margin-bottom: 25px; background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; border-radius: 4px; }
        .grid-container { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; }
        @media (max-width: 768px) {
            .grid-container { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="navbar">
            <a href="/SmartInventory/index.php">Dashboard</a>
            <a href="/SmartInventory/products/log_stock.php">Log Stock</a>
        </div>

        <h1>Manage Inventory Stock</h1>
        
        <?php if ($message): ?>
            <div class="message"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <div class="grid-container">
            <!-- Update Stock Section -->
            <div class="form-section">
                <h2>Update Existing Stock</h2>
                <form action="/SmartInventory/products/log_stock.php" method="POST">
                    <input type="hidden" name="action" value="update_stock">
                    <div class="form-group">
                        <label for="product_id">Select Product:</label>
                        <select id="product_id" name="product_id" required>
                            <option value="">-- Select Product --</option>
                            <?php foreach ($products as $product): ?>
                                <option value="<?= htmlspecialchars($product['id']) ?>">
                                    <?= htmlspecialchars($product['name']) ?> (Current Stock: <?= htmlspecialchars($product['stock_level']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="new_stock">New Stock Level:</label>
                        <input type="number" id="new_stock" name="new_stock" min="0" required placeholder="Enter updated quantity">
                    </div>
                    <button type="submit">Update Stock</button>
                </form>
            </div>

            <!-- Add New Product Section -->
            <div class="form-section">
                <h2>Add New Product</h2>
                <form action="/SmartInventory/products/log_stock.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="add_product">
                    <div class="form-group">
                        <label for="name">Product Name:</label>
                        <input type="text" id="name" name="name" required placeholder="e.g. Wireless Mouse">
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description:</label>
                        <textarea id="description" name="description" rows="3" placeholder="Brief product description..."></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="price">Price ($):</label>
                        <input type="number" id="price" name="price" step="0.01" min="0" required placeholder="e.g. 29.99">
                    </div>
                    
                    <div class="form-group">
                        <label for="stock_level">Initial Stock Level:</label>
                        <input type="number" id="stock_level" name="stock_level" min="0" required placeholder="e.g. 50">
                    </div>
                    
                    <div class="form-group">
                        <label for="image">Product Image:</label>
                        <input type="file" id="image" name="image" accept="image/*">
                    </div>
                    
                    <button type="submit">Add Product</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
