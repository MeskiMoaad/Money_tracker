<?php
session_start();

require __DIR__ . '/config/db.php';
require __DIR__ . '/includes/auth.php';

$user_id = $_SESSION['user_id'];
$id = $_GET['id'] ?? null;

if (!$id || !filter_var($id, FILTER_VALIDATE_INT) || $id <= 0) {
    exit('Invalid transaction ID');
}


$stmt = $pdo->prepare("
    DELETE FROM transactions
    WHERE id = :id
    AND user_id = :user_id
    AND type = 'income'
");

$stmt->execute([
    ':id' => $id,
    ':user_id' => $user_id
]);

header('Location: incomes.php');
exit;