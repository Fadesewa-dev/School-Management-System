<?php
require_once 'config.php';

try {
    $dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $pass);
    // echo "✅ Database connection successful"; // optional for testing
} catch (PDOException $e) {
    echo "❌ Connection failed: " . $e->getMessage();
    exit();
}
?>