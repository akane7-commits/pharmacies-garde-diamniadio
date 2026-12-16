<?php
require_once __DIR__ . '/../src/bootstrap.php';

$recherche = trim($_GET['recherche'] ?? '');
$pharmacies = Pharmacie::rechercher($recherche);
$nombrePharmacies = count($pharmacies);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Nos pharmacies | PharmaGarde Diamniadio</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">

        <a class="navbar-brand fw-bold" href="index.php">
            Pharma<span>Garde</span>
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">

            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">
                    <a class="nav-link" href="index.php">Accueil</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link active" href="pharmacies.php">Nos pharmacies</a>
                </li>

                <li class="nav-item ms-lg-3">
                    <a href="login.php" class="btn btn-light connexion-btn">
                        Connexion
                    </a>
                </li>

            </ul>

        </div>
    </div>
</nav>

<section class="pharmacies-hero">

    <div class="container text-center">

        <span class="badge-custom">PHARMACIES DE DIAMNIADIO</span>

        <h1>Nos pharmacies</h1>

        <p>
            Retrouvez les pharmacies de notre commune,
            leurs adresses et leurs coordonnées.
        </p>

    </div>

</section>

<section class="pharmacies-section">

    <div class="container">

        <div class="section-heading text-center">

            <span>ANNUAIRE</span>

            <h2>Rechercher une pharmacie</h2>

            <p>
                Entrez le nom ou l'adresse de la pharmacie recherchée.
            </p>

        </div>

        <!-- Formulaire de recherche -->
        <form action="pharmacies.php" method="GET" class="search-form">

            <div class="input-group">

                <input
                    type="search"
                    name="recherche"
                    class="form-control"
                    placeholder="Exemple : Pharmacie du Centre..."
                    value="<?= htmlspecialchars($recherche, ENT_QUOTES, 'UTF-8') ?>"
                >

                <button type="submit" class="btn btn-primary">
    Rechercher
</button>

<a href="pharmacies.php" class="btn btn-outline-secondary">
    Effacer
</a>
            </div>

        </form>

        <!-- Bouton de téléchargement -->
        <div class="text-center mb-4">

            <a href="export.php" class="btn btn-outline-success">
                Télécharger la liste (CSV)
            </a>

        </div>

        <!-- Nombre de résultats -->
        <div class="results-info">

            <?php if ($recherche !== ''): ?>

                <p>
                    <?= $nombrePharmacies ?>
                    résultat(s) trouvé(s) pour
                    <strong><?= htmlspecialchars($recherche, ENT_QUOTES, 'UTF-8') ?></strong>.
                </p>

            <?php else: ?>

                <p>
                    <?= $nombrePharmacies ?> pharmacie(s) disponible(s).
                </p>

            <?php endif; ?>

        </div>

        <!-- Affichage des pharmacies -->
        <div class="row g-4">

            <?php if (!empty($pharmacies)): ?>

                <?php foreach ($pharmacies as $pharmacie): ?>

                    <div class="col-md-6 col-lg-4">

                        <div class="pharmacie-card h-100">

                            <div class="pharmacie-icon">
                                <span>+</span>
                            </div>

                            <div class="pharmacie-details">

                                <h3>
                                    <?= htmlspecialchars($pharmacie['nom'], ENT_QUOTES, 'UTF-8') ?>
                                </h3>

                                <p>
                                    <strong>Adresse :</strong>
                                    <?= htmlspecialchars($pharmacie['adresse'] ?? 'Non renseignée', ENT_QUOTES, 'UTF-8') ?>
                                </p>

                                <p>
                                    <strong>Téléphone :</strong>
                                    <a href="tel:<?= htmlspecialchars($pharmacie['telephone'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                     <?= htmlspecialchars($pharmacie['telephone'] ?? 'Non renseigné', ENT_QUOTES, 'UTF-8') ?>
                                    </a>
                               </p>

                                <p>
                                    <strong>Propriétaire :</strong>
                                    <?= htmlspecialchars($pharmacie['proprietaire'] ?? 'Non renseigné', ENT_QUOTES, 'UTF-8') ?>
                                </p>

                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <div class="col-12">

                    <div class="alert alert-warning text-center p-4">

                        <h4>Aucune pharmacie trouvée</h4>

                        <p>
                            Nous n'avons trouvé aucune pharmacie correspondant à votre recherche.
                        </p>

                        <a href="pharmacies.php" class="btn btn-success">
                            Afficher toutes les pharmacies
                        </a>

                    </div>

                </div>

            <?php endif; ?>

        </div>

    </div>

</section>

<footer class="site-footer">

    <div class="container text-center">
        <p class="mb-0">
            &copy; <?= date('Y') ?> PharmaGarde Diamniadio.
            Tous droits réservés.
        </p>
    </div>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
