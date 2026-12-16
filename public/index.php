<?php
require_once __DIR__ . '/../src/bootstrap.php';

$garde = Garde::semaineCourante();
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PharmaGarde | Pharmacies de garde à Diamniadio</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<header>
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
                        <a class="nav-link active" href="index.php">Accueil</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="pharmacies.php">Nos pharmacies</a>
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
</header>

<main>

    <!-- SECTION ACCUEIL -->
    <section class="hero">

        <div class="container">

            <div class="row align-items-center">

                <div class="col-lg-7">

                    <span class="badge-custom">
                        DIAMNIADIO • SERVICE PUBLIC
                    </span>

                    <h1>
                        Trouvez votre pharmacie de garde à
                        <span>Diamniadio.</span>
                    </h1>

                    <p class="hero-description">
                        Besoin de médicaments en urgence ?
                        Retrouvez facilement la pharmacie de garde
                        de la semaine ainsi que les coordonnées des pharmacies
                        de notre commune.
                    </p>

                    <!-- BARRE DE RECHERCHE -->
                    <form action="pharmacies.php" method="GET" class="search-form mb-4">

                        <div class="input-group">

                            <input
                                type="search"
                                name="recherche"
                                class="form-control"
                                placeholder="Rechercher une pharmacie..."
                                required
                            >

                            <button type="submit" class="btn btn-primary">
                                Rechercher
                            </button>

                        </div>

                    </form>

                    <div class="hero-buttons">

                        <a href="#garde" class="btn btn-primary btn-lg">
                            Voir la pharmacie de garde
                        </a>

                        <a href="pharmacies.php" class="btn btn-outline-light btn-lg">
                            Toutes les pharmacies
                        </a>

                    </div>

                </div>

                <div class="col-lg-5 text-center mt-5 mt-lg-0">

                    <div class="hero-icon">

                        <div class="medical-symbol">✚</div>

                        <h3>Votre santé, notre priorité</h3>

                        <p>
                            Une information simple et accessible à tous.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- PHARMACIE DE GARDE -->
    <section class="garde-section" id="garde">

        <div class="container">

            <div class="section-heading text-center">

                <span>INFORMATION IMPORTANTE</span>

                <h2>Pharmacie de garde de la semaine</h2>

                <p>
                    Retrouvez ici la pharmacie actuellement désignée de garde.
                </p>

            </div>

            <?php if ($garde): ?>

                <div class="garde-card">

                    <div class="garde-status">
                        <span class="status-dot"></span>
                        Pharmacie de garde publiée
                    </div>

                    <h3>
                        <?= htmlspecialchars($garde['nom'], ENT_QUOTES, 'UTF-8') ?>
                    </h3>

                    <div class="garde-info">

                        <p>
                            <strong>Adresse :</strong>
                            <?= htmlspecialchars($garde['adresse'], ENT_QUOTES, 'UTF-8') ?>
                        </p>

                        <p>
                            <strong>Téléphone :</strong>
                            <?= htmlspecialchars($garde['telephone'], ENT_QUOTES, 'UTF-8') ?>
                        </p>

                        <p>
                            <strong>Propriétaire :</strong>
                            <?= htmlspecialchars($garde['proprietaire'], ENT_QUOTES, 'UTF-8') ?>
                        </p>

                        <p>
                            <strong>Du :</strong>
                            <?= date('d/m/Y', strtotime($garde['date_debut'])) ?>

                            <strong>Au :</strong>
                            <?= date('d/m/Y', strtotime($garde['date_fin'])) ?>
                        </p>

                    </div>

                    <a href="tel:<?= htmlspecialchars($garde['telephone'], ENT_QUOTES, 'UTF-8') ?>"
                       class="btn btn-primary">
                        Appeler la pharmacie
                    </a>

                </div>

            <?php else: ?>

                <div class="no-garde">

                    <h4>Aucune garde publiée</h4>

                    <p>
                        La pharmacie de garde de cette semaine
                        n'a pas encore été renseignée.
                    </p>

                </div>

            <?php endif; ?>

        </div>

    </section>
     

    <!-- NOS SERVICES -->
    <section class="services-section">

        <div class="container">

            <div class="section-heading text-center">

                <span>NOS SERVICES</span>

                <h2>Ce que notre plateforme vous propose</h2>

                <p>
                    PharmaGarde facilite l'accès aux informations
                    sur les pharmacies de Diamniadio.
                </p>

            </div>

            <div class="row g-4">

                <div class="col-md-4">

                    <div class="service-card h-100">

                        <div class="service-icon">💊</div>

                        <h4>Pharmacies de garde</h4>

                        <p>
                            Consultez rapidement la pharmacie
                            désignée de garde pour la semaine.
                        </p>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="service-card h-100">

                        <div class="service-icon">📍</div>

                        <h4>Recherche de pharmacies</h4>

                        <p>
                            Retrouvez les pharmacies de Diamniadio,
                            leurs adresses et leurs coordonnées.
                        </p>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="service-card h-100">

                        <div class="service-icon">📦</div>

                        <h4>Gestion des stocks</h4>

                        <p>
                            Les utilisateurs autorisés peuvent
                            consulter et gérer les informations
                            relatives aux stocks de médicaments.
                        </p>

                    </div>

                </div>

            </div>

            <div class="text-center mt-5">

                <a href="pharmacies.php" class="btn btn-primary btn-lg">
                    Découvrir nos pharmacies
                </a>

            </div>

        </div>

    </section>


    <!-- PIED DE PAGE -->
    <footer class="site-footer">

        <div class="container">

            <div class="row align-items-center">

                <div class="col-md-6 text-center text-md-start">

                    <h4 class="fw-bold">PharmaGarde</h4>

                    <p class="mb-0">
                        Plateforme des pharmacies de garde de Diamniadio.
                    </p>

                </div>

                <div class="col-md-6 text-center text-md-end mt-3 mt-md-0">

                    <a href="index.php">Accueil</a>

                    <span class="mx-2">|</span>

                    <a href="pharmacies.php">Nos pharmacies</a>

                    <p class="mt-2 mb-0">
                        &copy; <?= date('Y') ?> PharmaGarde.
                        Tous droits réservés.
                    </p>

                </div>

            </div>

        </div>

    </footer>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
