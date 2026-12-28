<?php
session_start();

require __DIR__ . '/config/db.php';
require __DIR__ . '/includes/auth.php';

$user_id = $_SESSION['user_id'];
$errors = [];


$categories_query = $pdo->prepare("
    SELECT id, name
    FROM categories
    WHERE user_id = :user_id
    ORDER BY name
");

$categories_query->execute([
    'user_id' => $user_id
]);

$categories = $categories_query->fetchAll(PDO::FETCH_ASSOC);


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $amount = trim($_POST['amount'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $transaction_date = $_POST['date'] ?? '';
    $category_id = $_POST['category_id'] ?? '';

    if (!is_numeric($amount) || $amount <= 0) {
        $errors[] = "Montant invalide.";
    }

    if ($description === '') {
        $errors[] = "La description est obligatoire.";
    }

    $date = DateTime::createFromFormat('!Y-m-d', $transaction_date);

    if (!$date || $date->format('Y-m-d') !== $transaction_date) {
        $errors[] = "Date invalide.";
    }


    $category_check = $pdo->prepare("
        SELECT id
        FROM categories
        WHERE id = :category_id
        AND user_id = :user_id
    ");

    $category_check->execute([
        'category_id' => $category_id,
        'user_id' => $user_id
    ]);

    if (!$category_check->fetch()) {
        $errors[] = "Catégorie invalide.";
    }

    if (empty($errors)) {

        $stmt = $pdo->prepare("
            INSERT INTO transactions
                (amount, description, transaction_date, category_id, type, user_id)
            VALUES
                (:amount, :description, :transaction_date, :category_id, :type, :user_id)
        ");

        $stmt->execute([
            'amount' => $amount,
            'description' => $description,
            'transaction_date' => $transaction_date,
            'category_id' => $category_id,
            'type' => 'expense',
            'user_id' => $user_id
        ]);

        header('Location: expenses.php');
        exit;
    }
}

$expenses_query = $pdo->prepare("
    SELECT
        t.id,
        t.amount,
        t.description,
        t.transaction_date,
        c.name AS category_name
    FROM transactions AS t
    INNER JOIN categories AS c
        ON t.category_id = c.id
        AND c.user_id = t.user_id
    WHERE t.type = 'expense'
    AND t.user_id = :user_id
    ORDER BY t.transaction_date DESC
");

$expenses_query->execute([
    'user_id' => $user_id
]);

$expenses = $expenses_query->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes dépenses - Smart Wallet</title>
    <link rel="stylesheet" href="assets/expenses.css">
</head>

<body>

    <aside class="sidebar">

        <h2 class="logo">Smart Wallet</h2>

        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="incomes.php">Revenus</a>
            <a href="expenses.php" class="active">Dépenses</a>
            <a href="categories.php">Catégories</a>
        </nav>

        <a href="logout.php" class="logout">Se déconnecter</a>

    </aside>


    <main class="main-content">

        <header>
            <div>
                <h1>Mes dépenses</h1>
                <p>Gérez et suivez toutes vos sorties d'argent.</p>
            </div>

            <a href="#add-expense" class="add-button">
                + Ajouter une dépense
            </a>
        </header>


        <?php foreach ($errors as $error): ?>
            <p class="error">
                <?= htmlspecialchars($error) ?>
            </p>
        <?php endforeach; ?>


        <!-- Expense Form -->
        <section class="form-section" id="add-expense">

            <h2>Ajouter une dépense</h2>

            <form action="expenses.php" method="POST">

                <div class="form-group">
                    <label for="amount">Montant (DH)</label>

                    <input
                        type="number"
                        id="amount"
                        name="amount"
                        min="0.01"
                        step="0.01"
                        required
                    >
                </div>


                <div class="form-group">
                    <label for="description">Description</label>

                    <input
                        type="text"
                        id="description"
                        name="description"
                        required
                    >
                </div>


                <div class="form-group">
                    <label for="date">Date</label>

                    <input
                        type="date"
                        id="date"
                        name="date"
                        required
                    >
                </div>


                <div class="form-group">

                    <label for="category">Catégorie</label>

                    <select id="category" name="category_id" required>

                        <option value="">Choisir une catégorie</option>

                        <?php foreach ($categories as $category): ?>

                            <option value="<?= htmlspecialchars($category['id']) ?>">
                                <?= htmlspecialchars($category['name']) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <button type="submit" name="add_expense">
                    Enregistrer la dépense
                </button>

            </form>

        </section>


        <!-- Expense History -->
        <section class="table-section">

            <h2>Historique des dépenses</h2>

            <table>

                <thead>
                    <tr>
                        <th>Description</th>
                        <th>Catégorie</th>
                        <th>Date</th>
                        <th>Montant</th>
                        <th>Actions</th>
                    </tr>
                </thead>


                <tbody>

                    <?php if (empty($expenses)): ?>

                        <tr>
                            <td colspan="5">Aucune dépense trouvée.</td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($expenses as $expense): ?>

                            <tr>

                                <td>
                                    <?= htmlspecialchars($expense['description']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($expense['category_name']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($expense['transaction_date']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($expense['amount']) ?> DH
                                </td>

                                <td>
                                    <a href="expense_edit.php?id=<?= $expense['id'] ?>">
                                        Modifier
                                    </a>

                                    <a href="expense_delete.php?id=<?= $expense['id'] ?>">
                                        Supprimer
                                    </a>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </tbody>

            </table>

        </section>

    </main>

</body>
</html>