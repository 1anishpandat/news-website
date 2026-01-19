<?php
$host = 'localhost';
$dbname = 'hsrnews';
$user = 'root';  // your phpMyAdmin username
$pass = '';      // your phpMyAdmin password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
