<?php
session_start();
require __DIR__ . ('/config/db.php');

$error = '';

if ($_SERVER['REQUEST_METHOD']== 'POST'){
  $req = $pdo->prepare('SELECT * FROM  users WHERE email = :email');
  $req->execute([':email' => trim($_POST['email'] ?? '' )]);
  $user = $req->fetch();
  if ($user && password_verify($_POST['password'] ?? '', $user['password'])){
    session_regenerate_id(true);
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['full_name'];
    header('Location: dashboard.php');
    exit;
  }
  else {
  $error = 'Password or Email is incorrect';
  }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Smart Wallet</title>
</head>
<body>

    <h1>Se connecter</h1>
     <?php
    if (!empty($error)) {
        echo "<p>$error</p>";
    }
    ?>

    <form action="login.php" method="POST">

        <label for="email">Email :</label>
        <input type="email" id="email" name="email" required>

        <br><br>

        <label for="password">Mot de passe :</label>
        <input type="password" id="password" name="password" required>

        <br><br>

        <button type="submit">Se connecter</button>

    </form>

    <p>
        Pas encore de compte ?
        <a href="register.php">Créer un compte</a>
    </p>

</body>

</html>