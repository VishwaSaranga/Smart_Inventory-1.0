<?php
$host = 'localhost'; // Check your local host, localhost is XAMPP default
$user = 'root'; // Check your local auth details, root is XAMPP default
$pass = ''; // Check your local auth details, blank is XAMPP default
$dbname = 'smart_inventory';

// Create connection
$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
