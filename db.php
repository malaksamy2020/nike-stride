<?php
// db.php - connection file
$host = 'localhost';
$dbname = 'nike_store';
$username = 'root';
$password = '';

try {
  $pdo = new PDO("mysql:host=$host;dbname=nike_store", $username, $password);
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
  die("Database connection failed: " . $e->getMessage());
}
