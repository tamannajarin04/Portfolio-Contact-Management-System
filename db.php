<?php
// db.php — simple mysqli connection
$host = 'localhost';
$dbname = 'portfolio_contacts';
$username = 'root';
$password = '';

$conn = new mysqli($host, $username, $password, $dbname);
if ($conn->connect_error) {
  die('Database connection failed: ' . $conn->connect_error);
}
$conn->set_charset('utf8mb4');
