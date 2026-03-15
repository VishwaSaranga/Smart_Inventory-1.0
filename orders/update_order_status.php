<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: /SmartInventory/home.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $order_id = intval($_POST['order_id']);
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $order_id);
    
    if ($stmt->execute()) {
        header("Location: /SmartInventory/orders/orders.php?success=status_updated");
    } else {
        header("Location: /SmartInventory/orders/orders.php?error=status_update_failed");
    }
    
    $stmt->close();
} else {
    header("Location: /SmartInventory/orders/orders.php");
}
$conn->close();
?>
