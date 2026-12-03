<?php
$host = '127.0.0.1';
$dbname = 'doacerto';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    $pdo = null;
    $erroBanco = "Erro ao conectar no MySQL. Verifique o XAMPP e importe database/doacerto.sql.";
}
