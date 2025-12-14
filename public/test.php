<?php
try {
    $pdo = new PDO("mysql:host=127.0.0.1;port=3307;dbname=sports_booking", "root", "");
    echo "Connected!";
} catch (PDOException $e) {
    echo $e->getMessage();
}
