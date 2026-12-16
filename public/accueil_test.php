<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PharmaGarde | Diamniadio</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<header>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">

            <a class="navbar-brand fw-bold" href="accueil_test.php">
                Pharma<span>Garde</span>
            </a>

            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto align-items-lg-center">

                    <li class="nav-item">
                        <a class="nav-link active" href="accueil_test.php">Accueil</a>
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

    <section class="hero">

        <div class="container">

            <div class="row align-items-center">

                <div class="col-lg-7">

                    <span class="badge-custom">DIAMNIADIO • SERVICE PUBLIC</span>

                    <h1>
                        Trouvez votre pharmacie de garde à
                        <span>Diamniadio.</span>
                    </h1>

                    <p class="hero-description">
                        Besoin de médicaments en urgence ?
                        Retrouvez facilement les pharmacies de notre commune.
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

                        <a href="pharmacies.php" class="btn btn-outline-light btn-lg">
                            Toutes les pharmacies
                        </a>

                    </div>

                </div>

                <div class="col-lg-5 text-center mt-5 mt-lg-0">

                    <div class="hero-icon">

                        <div class="medical-symbol">✚</div>

                        <h3>Votre santé, notre priorité</h3>

                        <p>Une information simple et accessible à tous.</p>

                    </div>

                </div>

            </div>
        </div>

    </section>

    <!-- SECTION INFORMATION -->
    <section class="garde-section">

        <div class="container">

            <div class="section-heading text-center">

                <span>PHARMAGARDE</span>

                <h2>Bienvenue sur notre plateforme</h2>

                <p>
                    Retrouvez les informations sur les pharmacies
                    de garde et les pharmacies de Diamniadio.
                </p>

                <a href="pharmacies.php" class="btn btn-primary mt-3">
                    Consulter les pharmacies
                </a>

            </div>

        </div>

    </section>

    <!-- SERVICES -->
    <section class="services-section">

        <div class="container">

            <div class="section-heading text-center">

                <span>NOS SERVICES</span>

                <h2>Ce que notre plateforme vous propose</h2>

            </div>

            <div class="row g-4">

                <div class="col-md-4">

                    <div class="service-card h-100">

                        <div class="service-icon">💊</div>

                        <h4>Pharmacies de garde</h4>

                        <p>
                            Consultez la pharmacie désignée de garde
                            pour la semaine.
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
                            consulter et gérer les stocks de médicaments.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <footer class="site-footer">

        <div class="container text-center">

            <h4>PharmaGarde</h4>

            <p>
                Plateforme des pharmacies de garde de Diamniadio.
            </p>

            <p class="mb-0">
                &copy; <?= date('Y') ?> PharmaGarde. Tous droits réservés.
            </p>

        </div>

    </footer>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
