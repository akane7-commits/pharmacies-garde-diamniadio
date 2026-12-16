<?php
require_once __DIR__ . '/../../src/bootstrap.php';

exiger_role('proprietaire');

$utilisateur = $_SESSION['utilisateur'];
$erreurs = [];
$succes = '';

global $pdo;

// Récupérer la pharmacie du propriétaire
$stmt = $pdo->prepare("
    SELECT id, nom
    FROM pharmacies
    WHERE proprietaire_id = :proprietaire_id
    LIMIT 1
");
$stmt->execute(['proprietaire_id' => $utilisateur['id']]);
$pharmacie = $stmt->fetch();

// Récupérer les catégories
$categories = $pdo->query("
    SELECT id, nom FROM categories ORDER BY nom
")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = trim($_POST['nom'] ?? '');
    $categorie_id = (int) ($_POST['categorie_id'] ?? 0);
    $prix = (float) ($_POST['prix'] ?? 0);
    $quantite = (int) ($_POST['quantite'] ?? 0);

    if (!$pharmacie) {
        $erreurs[] = "Aucune pharmacie n'est associée à votre compte.";
    }

    if ($nom === '') {
        $erreurs[] = "Le nom du médicament est obligatoire.";
    }

    if ($categorie_id <= 0) {
        $erreurs[] = "Veuillez choisir une catégorie.";
    }

    if ($prix < 0) {
        $erreurs[] = "Le prix doit être positif ou nul.";
    }

    if ($quantite < 0) {
        $erreurs[] = "La quantité doit être positive ou nulle.";
    }

    if (empty($erreurs)) {
        try {
            $pdo->beginTransaction();

            // Ajouter le médicament
            $stmt = $pdo->prepare("
                INSERT INTO medicaments (nom, categorie_id, prix)
                VALUES (:nom, :categorie_id, :prix)
                RETURNING id
            ");

            $stmt->execute([
                'nom' => $nom,
                'categorie_id' => $categorie_id,
                'prix' => $prix
            ]);

            $medicament_id = $stmt->fetchColumn();

            // Ajouter son stock dans la pharmacie
            $stmt = $pdo->prepare("
                INSERT INTO stocks (pharmacie_id, medicament_id, quantite)
                VALUES (:pharmacie_id, :medicament_id, :quantite)
            ");

            $stmt->execute([
                'pharmacie_id' => $pharmacie['id'],
                'medicament_id' => $medicament_id,
                'quantite' => $quantite
            ]);

            $pdo->commit();

            $succes = "Le médicament a été ajouté avec succès.";

        } catch (PDOException $e) {
            $pdo->rollBack();
            $erreurs[] = "Une erreur est survenue lors de l'ajout.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un médicament - PharmaGarde</title>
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

    <h2>Ajouter un médicament</h2>

    <a href="index.php" class="btn btn-secondary mb-3">Retour</a>

    <?php if ($succes): ?>
        <div class="alert alert-success">
            <?= htmlspecialchars($succes) ?>
        </div>
    <?php endif; ?>

    <?php foreach ($erreurs as $erreur): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($erreur) ?>
        </div>
    <?php endforeach; ?>

    <?php if (!$pharmacie): ?>
        <div class="alert alert-warning">
            Aucune pharmacie n'est associée à votre compte.
            Contactez l'administrateur.
        </div>
    <?php else: ?>

        <div class="card shadow-sm">
            <div class="card-body">

                <form method="POST">

                    <div class="mb-3">
                        <label class="form-label">Nom du médicament</label>
                        <input type="text" name="nom" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Catégorie</label>
                        <select name="categorie_id" class="form-select" required>
                            <option value="">Choisir une catégorie</option>

                            <?php foreach ($categories as $categorie): ?>
                                <option value="<?= $categorie['id'] ?>">
                                    <?= htmlspecialchars($categorie['nom']) ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Prix (FCFA)</label>
                        <input type="number" name="prix" class="form-control"
                               min="0" step="0.01" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Quantité en stock</label>
                        <input type="number" name="quantite" class="form-control"
                               min="0" required>
                    </div>

                    <button type="submit" class="btn btn-success">
                        Enregistrer le médicament
                    </button>

                </form>

            </div>
        </div>

    <?php endif; ?>

</div>

</body>
</html>