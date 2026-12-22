
<?php

$host = '127.0.0.1';
$port = '5432';
$db = 'money_tracker';
$user = 'postgres';
$pass = 'Your_password';

$dsn = "pgsql:host=$host;port=$port;dbname=$db;";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);

    echo "Connected to PostgreSQL successfully!";
}
catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
