<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'super_admin') {
    header("Location: /SmartInventory/index.php");
    exit();
}

require_once '../includes/db.php';

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $user_id_to_delete = intval($_GET['id']);
    
    // Prevent super admin from deleting themselves
    if ($user_id_to_delete != $_SESSION['user_id']) {
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $user_id_to_delete);
        $stmt->execute();
    }
}

header("Location: /SmartInventory/users/manage_users.php");
exit();
?>
