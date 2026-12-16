<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Connexion - PharmaGarde</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container">

        <a class="navbar-brand fw-bold" href="index.php">
            PharmaGarde
        </a>

        <a href="index.php" class="btn btn-outline-light">
            Retour à l'accueil
        </a>

    </div>
</nav>

<section class="container py-5">

    <div class="row justify-content-center">

        <div class="col-md-6 col-lg-5">

            <div class="card shadow border-0">

                <div class="card-body p-4">

                    <div class="text-center mb-3">
                        <div style="font-size: 45px;">💊</div>
                    </div>

                    <h2 class="text-center mb-2">Connexion</h2>

                    <p class="text-center text-muted mb-4">
                        Accédez à votre espace PharmaGarde.
                    </p>

                    <form method="POST" action="">

                        <div class="mb-3">

                            <label for="email" class="form-label">
                                Adresse e-mail
                            </label>

                            <input
                                type="email"
                                class="form-control"
                                id="email"
                                name="email"
                                placeholder="Exemple : nom@email.com"
                                required
                            >

                        </div>

                        <div class="mb-3">

                            <label for="mot_de_passe" class="form-label">
                                Mot de passe
                            </label>

                            <div class="input-group">

                                <input
                                    type="password"
                                    class="form-control"
                                    id="mot_de_passe"
                                    name="mot_de_passe"
                                    placeholder="Votre mot de passe"
                                    required
                                >

                                <button
                                    class="btn btn-outline-secondary"
                                    type="button"
                                    id="afficherMotDePasse"
                                    aria-label="Afficher le mot de passe"
                                >
                                    👁
                                </button>

                            </div>

                        </div>

                        <button type="submit" class="btn btn-success w-100">
                            Se connecter
                        </button>

                    </form>

                    <p class="text-center text-muted mt-4 mb-0">
                        Plateforme de gestion des pharmacies de garde de Diamniadio.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<script>
    const motDePasse = document.getElementById('mot_de_passe');
    const boutonAfficher = document.getElementById('afficherMotDePasse');

    boutonAfficher.addEventListener('click', function () {

        if (motDePasse.type === 'password') {

            motDePasse.type = 'text';
            boutonAfficher.textContent = '🙈';
            boutonAfficher.setAttribute('aria-label', 'Masquer le mot de passe');

        } else {

            motDePasse.type = 'password';
            boutonAfficher.textContent = '👁';
            boutonAfficher.setAttribute('aria-label', 'Afficher le mot de passe');

        }

    });
</script>

</body>
</html>
