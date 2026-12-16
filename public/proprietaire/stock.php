<?php
require_once __DIR__ . '/../../src/bootstrap.php';

exiger_role('proprietaire');

$utilisateur = $_SESSION['utilisateur'];

global $pdo;

// Récupérer la pharmacie du propriétaire
$stmt = $pdo->prepare("
    SELECT id, nom
    FROM pharmacies
    WHERE proprietaire_id = :id
    LIMIT 1
");
$stmt->execute(['id' => $utilisateur['id']]);
$pharmacie = $stmt->fetch();

$stocks = [];

$categorie_id = $_GET['categorie_id'] ?? '';

$categories = $pdo->query("
    SELECT id, nom
    FROM categories
    ORDER BY nom
")->fetchAll();

if ($pharmacie) {
    $sql = "
        SELECT
            m.nom AS medicament,
            c.nom AS categorie,
            m.prix,
            s.quantite,
            s.mis_a_jour_le
        FROM stocks s
        INNER JOIN medicaments m ON s.medicament_id = m.id
        LEFT JOIN categories c ON m.categorie_id = c.id
        WHERE s.pharmacie_id = :pharmacie_id
    ";

    $parametres = ['pharmacie_id' => $pharmacie['id']];

    if ($categorie_id !== '') {
        $sql .= " AND m.categorie_id = :categorie_id";
        $parametres['categorie_id'] = $categorie_id;
    }

    $sql .= " ORDER BY m.nom ASC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($parametres);
    $stocks = $stmt->fetchAll();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon stock - PharmaGarde</title>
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

    <h2>Gestion de mon stock</h2>

    <a href="index.php" class="btn btn-secondary mb-3">Retour</a>

    <?php if (!$pharmacie): ?>

        <div class="alert alert-warning">
            Aucune pharmacie n'est associée à votre compte.
        </div>

    <?php else: ?>

        <h5 class="mb-3">
            Pharmacie : <?= htmlspecialchars($pharmacie['nom']) ?>
        </h5>

        <form method="GET" class="row mb-4">

            <div class="col-md-5">
                <select name="categorie_id" class="form-select">
                    <option value="">Toutes les catégories</option>

                    <?php foreach ($categories as $categorie): ?>
                        <option value="<?= $categorie['id'] ?>"
                            <?= (string)$categorie_id === (string)$categorie['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($categorie['nom']) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div class="col-md-3">
                <button type="submit" class="btn btn-success">
                    Filtrer
                </button>

                <a href="stock.php" class="btn btn-secondary">
                    Réinitialiser
                </a>
            </div>

        </form>

        <div class="card shadow-sm">
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-striped">

                        <thead>
                            <tr>
                                <th>Médicament</th>
                                <th>Catégorie</th>
                                <th>Prix (FCFA)</th>
                                <th>Quantité</th>
                                <th>Dernière mise à jour</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (empty($stocks)): ?>

                                <tr>
                                    <td colspan="5" class="text-center">
                                        Aucun médicament trouvé.
                                    </td>
                                </tr>

                            <?php else: ?>

                                <?php foreach ($stocks as $stock): ?>

                                    <tr>
                                        <td><?= htmlspecialchars($stock['medicament']) ?></td>
                                        <td><?= htmlspecialchars($stock['categorie'] ?? 'Non classé') ?></td>
                                        <td><?= number_format((float)$stock['prix'], 0, ',', ' ') ?></td>
                                        <td><?= (int)$stock['quantite'] ?></td>
                                        <td><?= htmlspecialchars($stock['mis_a_jour_le']) ?></td>
                                    </tr>

                                <?php endforeach; ?>

                            <?php endif; ?>

                        </tbody>

                    </table>
                </div>

            </div>
        </div>

    <?php endif; ?>

</div>

</body>
</html>