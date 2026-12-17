<?php
require_once __DIR__ . '/../src/bootstrap.php';

$garde = Garde::semaineCourante();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - PharmaGarde Diamniadio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-success">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">PharmaGarde</a>

        <div>
            <a href="pharmacies.php" class="btn btn-outline-light me-2">
                Nos pharmacies
            </a>
            <a href="login.php" class="btn btn-light">
                Connexion
            </a>
        </div>
    </div>
</nav>

<main class="container py-5">

    <div class="text-center mb-5">
        <h1>Bienvenue sur PharmaGarde</h1>
        <p class="text-muted">
            Retrouvez les pharmacies de Diamniadio et consultez les pharmacies de garde.
        </p>

        <a href="pharmacies.php" class="btn btn-success">
            Consulter les pharmacies
        </a>
    </div>

    <div class="card shadow-sm mx-auto" style="max-width: 650px;">
        <div class="card-body text-center p-4">

            <h3 class="mb-3">Pharmacie de garde actuelle</h3>

            <?php if ($garde): ?>

                <h4 class="text-success">
                    <?= htmlspecialchars($garde['nom']) ?>
                </h4>

                <p>
                    Adresse :
                    <?= htmlspecialchars($garde['adresse']) ?>
                </p>

                <p>
                    Téléphone :
                    <?= htmlspecialchars($garde['telephone']) ?>
                </p>

                <p>
                    Du <?= htmlspecialchars($garde['date_debut']) ?>
                    au <?= htmlspecialchars($garde['date_fin']) ?>
                </p>

            <?php else: ?>

                <p class="text-muted">
                    Aucune pharmacie de garde n'est actuellement publiée.
                </p>

            <?php endif; ?>

        </div>
    </div>

</main>

<footer class="text-center py-4 text-muted">
    &copy; <?= date('Y') ?> PharmaGarde Diamniadio.
    Tous droits réservés.
</footer>

</body>
</html>