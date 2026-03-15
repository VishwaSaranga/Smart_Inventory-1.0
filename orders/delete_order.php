<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: /SmartInventory/home.php");
    exit();
}

if (isset($_GET['id'])) {
    $order_id = intval($_GET['id']);

    // First context: We should theoretically restore stock levels when an order is deleted.
    $stmt = $conn->prepare("SELECT product_id, quantity FROM order_items WHERE order_id = ?");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    // Restore stock
    $restore_stmt = $conn->prepare("UPDATE products SET stock_level = stock_level + ? WHERE id = ?");
    while ($row = $result->fetch_assoc()) {
        $restore_stmt->bind_param("ii", $row['quantity'], $row['product_id']);
        $restore_stmt->execute();
    }
    $restore_stmt->close();
    $stmt->close();

    // Cascading foreign key deletes the items automatically
    $del_stmt = $conn->prepare("DELETE FROM orders WHERE id = ?");
    $del_stmt->bind_param("i", $order_id);
    $del_stmt->execute();
    $del_stmt->close();
}

header("Location: /SmartInventory/orders/orders.php");
exit();
?>
