<?php

require 'config/database.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

$statement = $pdo->prepare('SELECT * FROM users WHERE id = :id');
$statement->execute([':id' => $id]);
$user = $statement->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("usuario n encontrado.");
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];

    if (!empty($name) && !empty($email)) {
        $sql_insert = 'UPDATE users 
        SET name = :name, email = :email 
        WHERE id = :id;';

        $statement = $pdo->prepare($sql_insert);

        if($statement->execute([':name' => $name, ':email' => $email, ':id' => $id])) {
            header("Location: index.php");
            $message = 'usuario atualizado com sucesso';
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EDITAR USUARIO</title>
</head>
<body>
    <h2>Editar usuario</h2>
    <form method="POST" action="">
        <label>Name:</label><br>
        <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required><br><br>
        <label>Email:</label><br>
        <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required><br><br>
        <button type="submit">Update</button>
        <a href="index.php">Cancel</a>
    </form>
    
</body>
</html>