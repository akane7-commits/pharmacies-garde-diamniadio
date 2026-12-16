<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../src/auth.php';

if (est_connecte()) {
    $role = utilisateur_actuel()['role'];
    if ($role === 'administrateur') {
        header('Location: admin.php');
    } elseif ($role === 'agent') {
        header('Location: agent.php');
    } else {
        header('Location: index.php');
    }
    exit;
}

$erreur = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify()) {
        $erreur = 'Requête invalide (jeton CSRF manquant ou expiré).';
    } else {
        $email = trim($_POST['email'] ?? '');
        $motDePasse = $_POST['mot_de_passe'] ?? '';

        if ($email === '' || $motDePasse === '') {
            $erreur = 'Veuillez remplir tous les champs.';
        } else {
            $stmt = $pdo->prepare('SELECT id, nom, email, mot_de_passe, role, pharmacie_id FROM utilisateurs WHERE email = :email LIMIT 1');
            $stmt->execute([':email' => $email]);
            $utilisateur = $stmt->fetch();

            if ($utilisateur && password_verify($motDePasse, $utilisateur['mot_de_passe'])) {
                session_regenerate_id(true);
                $_SESSION['utilisateur'] = [
                    'id'           => (int) $utilisateur['id'],
                    'nom'          => $utilisateur['nom'],
                    'email'        => $utilisateur['email'],
                    'role'         => $utilisateur['role'],
                    'pharmacie_id' => $utilisateur['pharmacie_id'] ? (int) $utilisateur['pharmacie_id'] : null,
                ];

                if ($utilisateur['role'] === 'administrateur') {
                    header('Location: admin.php');
                } elseif ($utilisateur['role'] === 'agent') {
                    header('Location: agent.php');
                } else {
                    header('Location: index.php');
                }
                exit;
            } else {
                $erreur = 'Email ou mot de passe incorrect.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - PharmaGarde</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">PharmaGarde</a>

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

                    <h2 class="text-center mb-2">Connexion</h2>

                    <p class="text-center text-muted mb-4">
                        Accédez à votre espace PharmaGarde.
                    </p>

                    <form method="POST" action="login.php">
                        <?= csrf_field() ?>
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

                            <input
                                type="password"
                                class="form-control"
                                id="mot_de_passe"
                                name="mot_de_passe"
                                placeholder="Votre mot de passe"
                                required
                            >
                        </div>
                        <button type="submit" class="btn btn-success w-100">Se connecter</button>
                    </form>
                </div>

            </div>
        </div>

    </div>

</section>

</body>
</html>
