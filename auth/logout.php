<?php
session_start();
session_destroy();
header("Location: /SmartInventory/home.php");
exit();
?>
