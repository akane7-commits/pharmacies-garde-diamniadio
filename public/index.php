<?php
require_once __DIR__ . '/../src/bootstrap.php';

exiger_role('proprietaire');

$utilisateur = $_SESSION['utilisateur'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace propriétaire - PharmaGarde</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-success">
    <div class="container">
        <a class="navbar-brand" href="index.php">PharmaGarde</a>
        <a href="../logout.php" class="btn btn-outline-light">Déconnexion</a>
    </div>
</nav>

<div class="container mt-5">

    <h2>Bienvenue, <?= htmlspecialchars($utilisateur['nom']) ?> !</h2>
    <p class="text-muted">Bienvenue dans votre espace propriétaire.</p>

    <div class="row mt-4">

        <div class="col-md-6 mb-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5>Gestion des médicaments</h5>
                    <p>Ajoutez des médicaments à votre pharmacie.</p>
                    <a href="/proprietaire/ajouter_medicament.php" class="btn btn-success">
                        Ajouter un médicament
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5>Gestion du stock</h5>
                    <p>Consultez les médicaments disponibles dans votre pharmacie.</p>
                    <a href="/proprietaire/stock.php" class="btn btn-primary">
                        Consulter le stock
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>

</body>
</html>