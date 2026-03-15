<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: /SmartInventory/home.php");
    exit();
}

require_once '../includes/db.php';

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $product_id = intval($_GET['id']);
    
    // Optionally delete the associated image file
    $stmt = $conn->prepare("SELECT image FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $res = $stmt->get_result();
    if($row = $res->fetch_assoc()) {
        if(!empty($row['image']) && file_exists('../uploads/' . $row['image'])) {
            unlink('../uploads/' . $row['image']);
        }
    }

    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
}

header("Location: /SmartInventory/index.php");
exit();
?>
