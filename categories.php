
<?php
session_start();

require __DIR__ . '/config/db.php';
require __DIR__ . '/includes/auth.php';

$user_id = $_SESSION['user_id'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($name === '') {
        $errors[] = 'Category name is required.';
    }

    if ($description === '') {
        $errors[] = 'Category description is required.';
    }

    if (empty($errors)) {

        $stmt = $pdo->prepare("
            INSERT INTO categories (name, description, user_id)
            VALUES (:name, :description, :user_id)
        ");

        $stmt->execute([
            ':name' => $name,
            ':description' => $description,
            ':user_id' => $user_id
        ]);

        header('Location: categories.php');
        exit;
    }
}

$categories_query = $pdo->prepare("
    SELECT id, name, description
    FROM categories
    WHERE user_id = :user_id
    ORDER BY name
");

$categories_query->execute([
    ':user_id' => $user_id
]);

$categories = $categories_query->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes catégories - Smart Wallet</title>
    <link rel="stylesheet" href="assets/categories.css">
</head>

<body>

    <aside class="sidebar">

        <h2 class="logo">Smart Wallet</h2>

        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="incomes.php">Revenus</a>
            <a href="expenses.php">Dépenses</a>
            <a href="categories.php" class="active">Catégories</a>
        </nav>

        <a href="logout.php" class="logout">Se déconnecter</a>

    </aside>

    <main class="main-content">

        <header>
            <div>
                <h1>Mes catégories</h1>
                <p>Organisez vos revenus et dépenses.</p>
            </div>
        </header>

        <?php foreach ($errors as $error): ?>
            <p class="error">
                <?= htmlspecialchars($error) ?>
            </p>
        <?php endforeach; ?>

        <!-- Create Category -->
        <section class="form-section">

            <h2>Ajouter une catégorie</h2>

            <form action="categories.php" method="POST">

                <div class="form-group">
                    <label for="name">Nom</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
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

                <button type="submit">
                    Ajouter la catégorie
                </button>

            </form>

        </section>

        <!-- Category List -->
        <section class="table-section">

            <h2>Mes catégories</h2>

            <table>

                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Description</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($categories as $category): ?>

                        <tr>
                            <td>
                                <?= htmlspecialchars($category['name']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($category['description']) ?>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </section>

    </main>

</body>
</html>