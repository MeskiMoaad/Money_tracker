
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Smart Wallet</title>
    <link rel="stylesheet" href="assets/dashboard.css">
</head>
<body>

    <aside class="sidebar">
        <h2 class="logo">Smart Wallet</h2>

        <nav>
            <a href="dashboard.php" class="active">Dashboard</a>
            <a href="incomes.php">Revenus</a>
            <a href="expenses.php">Dépenses</a>
            <a href="categories.php">Catégories</a>
        </nav>

        <a href="logout.php" class="logout">Se déconnecter</a>
    </aside>

    <main class="main-content">

        <header>
            <div>
                <h1>Dashboard</h1>
                <p>Bienvenue sur votre espace financier.</p>
            </div>
            <div class="user">
                <span>Mon compte</span>
            </div>
        </header>

        <section class="summary">
            <div class="card balance">
                <p>Solde total</p>
                <h2>12 500 DH</h2>
                <span>Votre solde actuel</span>
            </div>

            <div class="card">
                <p>Revenus</p>
                <h2>18 000 DH</h2>
                <span>Total des revenus</span>
            </div>

            <div class="card">
                <p>Dépenses</p>
                <h2>5 500 DH</h2>
                <span>Total des dépenses</span>
            </div>
        </section>

        <section class="transactions">
            <div class="section-header">
                <h2>Transactions récentes</h2>
                <a href="incomes.php">Voir les revenus</a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Description</th>
                        <th>Catégorie</th>
                        <th>Date</th>
                        <th>Montant</th>
                        <th>Type</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>Courses alimentaires</td>
                        <td>Food</td>
                        <td>20/12/2026</td>
                        <td>-350 DH</td>
                        <td><span class="expense">Dépense</span></td>
                    </tr>

                    <tr>
                        <td>Salaire</td>
                        <td>Salary</td>
                        <td>18/12/2026</td>
                        <td>+8000 DH</td>
                        <td><span class="income">Revenu</span></td>
                    </tr>

                    <tr>
                        <td>Transport</td>
                        <td>Transport</td>
                        <td>15/12/2026</td>
                        <td>-120 DH</td>
                        <td><span class="expense">Dépense</span></td>
                    </tr>
                </tbody>
            </table>
        </section>

    </main>

</body>
</html>

