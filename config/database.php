<?php

$host = 'localhost';
$db   = 'db_lab9web';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8mb4",
        $user,
        $pass
    );

} catch (PDOException $e) {
    die("Koneksi database gagal!");
}
?>