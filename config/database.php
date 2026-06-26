<?php

$host = 'localhost';
$dbname = 'db_crud';
$username = 'admin';
$password = 'senha123';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('erro ao conectar database: ' . $e->getMessage());
}

?>