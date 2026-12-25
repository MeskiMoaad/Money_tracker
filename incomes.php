<?php
session_start();
//var_dump($_SESSION);
require __DIR__ . '/config/db.php';

$incomes = $pdo->prepare("
    SELECT t.amount, t.description, t.type,
           t.transaction_date, t.category_id
    FROM transactions AS t
    WHERE t.type = 'income'
    AND t.user_id = :user_id
");

$incomes->execute([
    'user_id' => $_SESSION['user_id']
]);

$incomes_nb = $incomes->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes revenus - Smart Wallet</title>
    <link rel="stylesheet" href="assets/incomes.css">
</head>

<body>

    <aside class="sidebar">
        <h2 class="logo">Smart Wallet</h2>

        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="incomes.php" class="active">Revenus</a>
            <a href="expenses.php">Dépenses</a>
            <a href="categories.php">Catégories</a>
        </nav>

        <a href="logout.php" class="logout">Se déconnecter</a>
    </aside>

    <main class="main-content">

        <header>
            <div>
                <h1>Mes revenus</h1>
                <p>Gérez et suivez toutes vos entrées d'argent.</p>
            </div>

            <a href="#add-income" class="add-button">+ Ajouter un revenu</a>
        </header>

        <section class="form-section" id="add-income">
            <h2>Ajouter un revenu</h2>

            <form action="incomes.php" method="POST">

                <div class="form-group">
                    <label for="amount">Montant (DH)</label>
                    <input type="number" id="amount" name="amount"
                           min="0.01" step="0.01" required>
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <input type="text" id="description" name="description"
                           required>
                </div>

                <div class="form-group">
                    <label for="date">Date</label>
                    <input type="date" id="date" name="date" required>
                </div>

                <div class="form-group">
                    <label for="category">Catégorie</label>
                    <select id="category" name="category_id" required>
                        <option value="">Choisir une catégorie</option>
                    </select>
                </div>

                <button type="submit" name="add_income">
                    Enregistrer le revenu
                </button>

            </form>
        </section>

        <section class="table-section">

            <h2>Historique des revenus</h2>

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
                    <?php
                    foreach ($incomes_nb as $income) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($income['description']) . "</td>";
                        echo "<td>" . htmlspecialchars($income['category_id']) . "</td>";
                        echo "<td>" . htmlspecialchars($income['transaction_date']) . "</td>";
                        echo "<td>" . htmlspecialchars($income['amount']) . " DH</td>";
                        echo "<td>";
                        echo "<a href='#'>Modifier</a>";
                        echo "<a href='#'>Supprimer</a>";
                        echo "</td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>

            </table>
        </section>
    </main>
</body>
</html>