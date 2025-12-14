<?php
$host = "127.0.0.1";   // IMPORTANT! Not localhost
$port = "3307";         // Default XAMPP port
$dbname = "sports_booking";
$username = "root";     // Default XAMPP username
$password = "";         // Default = empty

try {
    $pdo = new PDO("mysql:host=127.0.0.1;port=3307;dbname=$dbname;charset=utf8mb4", $username, $password);

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
