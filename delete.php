<?php

require 'config/database.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

$sql_delete = 'DELETE FROM users WHERE id = :id';
$statement = $pdo->prepare($sql_delete);
$statement->execute(['id' => $id]);

header("Location: index.php");
?>
