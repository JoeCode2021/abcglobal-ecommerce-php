<?php
$dsn = 'mysql:host=127.0.0.1;port=3306;dbname=abcglobal;charset=utf8mb4';
$username = 'root';
$password = '';  // XAMPP default is blank

$options = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION];

try {
  $db = new PDO($dsn, $username, $password, $options);
} catch (PDOException $e) {
  $error_message = $e->getMessage();
  require_once __DIR__ . '/../errors/db_connect_error.php';
  exit();
}
