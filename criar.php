<?php

require_once 'config/database.php';
$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];

    if (!empty($name) && !empty($email)) {
        $sqlInsert = 'INSERT INTO users (name, email) VALUES (:name, :email)';
        $stmt = $pdo->prepare($sqlInsert);

        if ($stmt->execute([':name' => $name, ':email' => $email])) {
            header("Location: index.php");
            $message = 'usuario cadsatado';
            exit;
        } else {
            $message = 'erro ao cadastrar';
        }
    } else {
        $message = 'preencha todos os camps';
    }
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>adicionar novo usuario</title>
</head>
<body>
    <h2>adicionar novo usuario</h2>
    <?php if ($message): ?><p><?php echo $message; ?></p><?php endif; ?>
    <form method="POST" action="">
        <label>Nome:</label><br>
        <input type="text" name="name" required><br><br>
        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>
        <button type="submit">adicionar</button>
        <a href="index.php">cancelar</a>
    </form>
</body>
</html>