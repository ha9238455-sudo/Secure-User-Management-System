<?php
$host = 'localhost';
$username = 'root';
$password = ''; // XAMPP me default password empty hota hai
$db_name = 'secure_user_system';

// MySQLi connection create karna
$conn = new mysqli($host, $username, $password, $db_name);

// Connection check karne ke liye
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}
?>
