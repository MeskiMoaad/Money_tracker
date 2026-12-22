<?php
session_start();
require __DIR__ .'/config/db.php';

$errors = [];

if ($_SERVER['METHOD_REQUEST'] === 'POST'){

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($name === '')
        $errors[] = 'The name is invalid !!';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL))
        $errors[] = 'The email is invalid !!';
    if (strlen($password) < 8)
        $errors[] = '8 characters at least';

    if(empty($errors)){
        $verif = $pdo->prepare('SELECT id FROM users WHERE email = :email');
        $verif->execute([':email' => $email]);
        if ($verif->fetch()) {
            $errors[]= 'This email already used';
        } else {
            $pdo->prepare('INSERT INTO members (full_name, email, password)
            VALUES (:name, :email, :password)')
            ->execute([':name' => $name, ':email' => $email, ':password' => $password_hash($password, PASSWORD_DEFAULT)]);
            header('Location: login.php');
            exit;
        }
    }
}

