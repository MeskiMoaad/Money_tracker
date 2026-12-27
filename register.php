<?php
session_start();
require __DIR__ . '/config/db.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';


    if ($name === '') {
        $errors[] = 'The name is invalid!';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'The email is invalid!';
    }

    if (strlen($password) < 8) {
        $errors[] = 'Password must contain at least 8 characters.';
    }

    if (empty($errors)) {

        $verif = $pdo->prepare(
            'SELECT id FROM users WHERE email = :email'
        );

        $verif->execute([':email' => $email]);

        if ($verif->fetch()) {
            $errors[] = 'This email is already used.';
        } else {

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare(
                'INSERT INTO users (full_name, email, password)
                 VALUES (:name, :email, :password)'
            );

            $stmt->execute([
                ':name' => $name,
                ':email' => $email,
                ':password' => $hashedPassword
            ]);

            header('Location: login.php');
            exit;
            
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Smart Wallet</title>
</head>
<body>

    <h1>Créer un compte</h1>

    <form action="register.php" method="POST">

        <label for="name">Nom complet :</label>
        <input type="text" id="name" name="name" required>

        <br><br>

        <label for="email">Adresse email :</label>
        <input type="email" id="email" name="email" required>

        <br><br>

        <label for="password">Mot de passe :</label>
        <input type="password" id="password" name="password" required minlength="8">

        <br><br>

        <button type="submit">S'inscrire</button>

    </form>

    <p>Déjà un compte ? <a href="login.php">Se connecter</a></p>

</body>
</html>