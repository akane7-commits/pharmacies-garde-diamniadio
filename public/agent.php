<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../src/auth.php';

exiger_role('agent');

$utilisateur = utilisateur_actuel();
$pharmacieId = $utilisateur['pharmacie_id'] ?? null;

// Récupérer les informations de la pharmacie de l'agent
$pharmacie = null;
if ($pharmacieId) {
    $stmtPharm = $pdo->prepare('SELECT id, nom, adresse, quartier, telephone FROM pharmacies WHERE id = :id LIMIT 1');
    $stmtPharm->execute([':id' => $pharmacieId]);
    $pharmacie = $stmtPharm->fetch();
}

// Récupérer la pharmacie de garde de la semaine en cours
$stmtGarde = $pdo->query(
    "SELECT p.nom, p.adresse, p.quartier, p.telephone, g.date_debut, g.date_fin
     FROM gardes g
     JOIN pharmacies p ON p.id = g.pharmacie_id
     WHERE g.statut = 'active' AND CURRENT_DATE BETWEEN g.date_debut AND g.date_fin
     ORDER BY g.date_debut DESC
     LIMIT 1"
);
$gardeActuelle = $stmtGarde->fetch();

// Récupérer toutes les catégories pour le filtre
$categories = $pdo->query('SELECT id, nom FROM categories ORDER BY nom')->fetchAll();
$categorieId = isset($_GET['categorie_id']) && $_GET['categorie_id'] !== '' ? (int) $_GET['categorie_id'] : null;

// Récupérer les stocks de la pharmacie de l'agent (filtrés par catégorie si demandé)
$stocks = [];
if ($pharmacieId) {
    $sql = 'SELECT s.id, m.nom AS medicament, m.prix, c.nom AS categorie, s.quantite, s.mis_a_jour_le
            FROM stocks s
            JOIN medicaments m ON m.id = s.medicament_id
            LEFT JOIN categories c ON c.id = m.categorie_id
            WHERE s.pharmacie_id = :pharmacie_id';
    $params = [':pharmacie_id' => $pharmacieId];

    if ($categorieId !== null) {
        $sql .= ' AND m.categorie_id = :categorie_id';
        $params[':categorie_id'] = $categorieId;
    }

    $sql .= ' ORDER BY c.nom ASC, m.nom ASC';
    $stmtStocks = $pdo->prepare($sql);
    $stmtStocks->execute($params);
    $stocks = $stmtStocks->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Agent - Pharmacies de Garde Diamniadio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container">
        <a class="navbar-brand" href="agent.php">Agent - Pharmacies de Garde Diamniadio</a>
        <div class="d-flex align-items-center text-white">
            <span class="me-3">Connecté : <strong><?= htmlspecialchars($utilisateur['nom'], ENT_QUOTES, 'UTF-8') ?></strong></span>
            <?php if ($pharmacie): ?>
                <a href="export_stocks.php<?= $categorieId ? '?categorie_id=' . $categorieId : '' ?>" class="btn btn-outline-light btn-sm me-2">Exporter CSV Stocks</a>
            <?php endif; ?>
            <a href="logout.php" class="btn btn-light btn-sm">Déconnexion</a>
        </div>
    </div>
</nav>

<div class="container py-4">
    <div class="row g-4 mb-4">
        <!-- Pharmacie de l'agent -->
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white fw-bold">Ma pharmacie</div>
                <div class="card-body">
                    <?php if ($pharmacie): ?>
                        <h5 class="card-title text-success"><?= htmlspecialchars($pharmacie['nom'], ENT_QUOTES, 'UTF-8') ?></h5>
                        <p class="mb-1"><strong>Quartier :</strong> <?= htmlspecialchars($pharmacie['quartier'], ENT_QUOTES, 'UTF-8') ?></p>
                        <p class="mb-1"><strong>Adresse :</strong> <?= htmlspecialchars($pharmacie['adresse'], ENT_QUOTES, 'UTF-8') ?></p>
                        <p class="mb-0"><strong>Téléphone :</strong> <?= htmlspecialchars($pharmacie['telephone'], ENT_QUOTES, 'UTF-8') ?></p>
                    <?php else: ?>
                        <div class="alert alert-warning mb-0">
                            Aucune pharmacie n'est encore associée à votre compte agent. Contactez l'administrateur.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Pharmacie de garde de la semaine -->
        <div class="col-md-6">
            <div class="card shadow-sm h-100 border-primary">
                <div class="card-header bg-primary text-white fw-bold">Pharmacie de garde cette semaine</div>
                <div class="card-body">
                    <?php if ($gardeActuelle): ?>
                        <h5 class="card-title text-primary"><?= htmlspecialchars($gardeActuelle['nom'], ENT_QUOTES, 'UTF-8') ?></h5>
                        <p class="mb-1"><strong>Période :</strong> du <?= htmlspecialchars($gardeActuelle['date_debut'], ENT_QUOTES, 'UTF-8') ?> au <?= htmlspecialchars($gardeActuelle['date_fin'], ENT_QUOTES, 'UTF-8') ?></p>
                        <p class="mb-1"><strong>Quartier :</strong> <?= htmlspecialchars($gardeActuelle['quartier'], ENT_QUOTES, 'UTF-8') ?> — <?= htmlspecialchars($gardeActuelle['adresse'], ENT_QUOTES, 'UTF-8') ?></p>
                        <p class="mb-0"><strong>Téléphone :</strong> <?= htmlspecialchars($gardeActuelle['telephone'], ENT_QUOTES, 'UTF-8') ?></p>
                    <?php else: ?>
                        <p class="text-muted mb-0">Aucune pharmacie de garde publiée pour la semaine en cours.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Consultation des stocks par catégorie -->
    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span class="fw-bold">Consultation des stocks (<?= count($stocks) ?>)</span>
            <form method="GET" action="agent.php" class="d-flex align-items-center gap-2">
                <select name="categorie_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Toutes les catégories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= (int) $cat['id'] ?>" <?= $categorieId === (int) $cat['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['nom'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if ($pharmacie): ?>
                    <a href="export_stocks.php<?= $categorieId ? '?categorie_id=' . $categorieId : '' ?>" class="btn btn-outline-success btn-sm text-nowrap">Télécharger CSV</a>
                <?php endif; ?>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>Médicament</th>
                        <th>Catégorie</th>
                        <th>Prix (FCFA)</th>
                        <th>Quantité en stock</th>
                        <th>Dernière mise à jour</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($stocks)): ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-3">Aucun médicament en stock pour cette sélection.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($stocks as $s): ?>
                            <tr>
                                <td><?= htmlspecialchars($s['medicament'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($s['categorie'] ?? 'Sans catégorie', ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= number_format((float) $s['prix'], 0, ',', ' ') ?></td>
                                <td>
                                    <span class="badge <?= (int) $s['quantite'] > 0 ? 'bg-success' : 'bg-danger' ?>">
                                        <?= (int) $s['quantite'] ?>
                                    </span>
                                </td>
                                <td><?= htmlspecialchars($s['mis_a_jour_le'], ENT_QUOTES, 'UTF-8') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
