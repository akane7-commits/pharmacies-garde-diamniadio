<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../src/auth.php';

exiger_role('administrateur');

$utilisateur = utilisateur_actuel();
$flash = get_flash();

// Traitement des formulaires POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify()) {
        set_flash('danger', 'Requête invalide (jeton CSRF manquant ou expiré).');
        header('Location: admin.php');
        exit;
    }

    $action = $_POST['action'] ?? '';

    if ($action === 'ajouter_pharmacie') {
        $nom = trim($_POST['nom'] ?? '');
        $adresse = trim($_POST['adresse'] ?? '');
        $quartier = trim($_POST['quartier'] ?? '');
        $telephone = trim($_POST['telephone'] ?? '');
        $modeProprietaire = $_POST['mode_proprietaire'] ?? 'existant';

        if ($nom === '' || $adresse === '' || $quartier === '' || $telephone === '') {
            set_flash('danger', 'Veuillez remplir tous les champs de la pharmacie.');
            header('Location: admin.php');
            exit;
        }

        try {
            $pdo->beginTransaction();

            if ($modeProprietaire === 'nouveau') {
                $propNom = trim($_POST['nouveau_proprietaire_nom'] ?? '');
                $propEmail = trim($_POST['nouveau_proprietaire_email'] ?? '');
                $propMdp = $_POST['nouveau_proprietaire_mdp'] ?? '';

                if ($propNom === '' || $propEmail === '' || $propMdp === '') {
                    throw new RuntimeException('Veuillez remplir tous les champs du nouveau propriétaire.');
                }

                $stmtCheck = $pdo->prepare('SELECT id FROM utilisateurs WHERE email = :email LIMIT 1');
                $stmtCheck->execute([':email' => $propEmail]);
                if ($stmtCheck->fetch()) {
                    throw new RuntimeException('Un utilisateur avec cet email existe déjà.');
                }

                $stmtUser = $pdo->prepare(
                    'INSERT INTO utilisateurs (nom, email, mot_de_passe, role) VALUES (:nom, :email, :mdp, :role) RETURNING id'
                );
                $stmtUser->execute([
                    ':nom'   => $propNom,
                    ':email' => $propEmail,
                    ':mdp'   => password_hash($propMdp, PASSWORD_DEFAULT),
                    ':role'  => 'proprietaire',
                ]);
                $proprietaireId = (int) $stmtUser->fetchColumn();
            } else {
                $proprietaireId = (int) ($_POST['proprietaire_id'] ?? 0);
                if ($proprietaireId <= 0) {
                    throw new RuntimeException('Veuillez sélectionner un propriétaire existant.');
                }
            }

            $stmtPharm = $pdo->prepare(
                'INSERT INTO pharmacies (nom, adresse, quartier, telephone, proprietaire_id) VALUES (:nom, :adresse, :quartier, :telephone, :proprietaire_id)'
            );
            $stmtPharm->execute([
                ':nom'             => $nom,
                ':adresse'         => $adresse,
                ':quartier'        => $quartier,
                ':telephone'       => $telephone,
                ':proprietaire_id' => $proprietaireId,
            ]);

            $pdo->commit();
            set_flash('success', 'Pharmacie ajoutée avec succès.');
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            set_flash('danger', 'Erreur : ' . $e->getMessage());
        }

        header('Location: admin.php');
        exit;
    }

    if ($action === 'publier_garde') {
        $pharmacieId = (int) ($_POST['pharmacie_id'] ?? 0);
        $dateDebut = trim($_POST['date_debut'] ?? '');
        $dateFin = trim($_POST['date_fin'] ?? '');

        if ($pharmacieId <= 0 || $dateDebut === '' || $dateFin === '') {
            set_flash('danger', 'Veuillez sélectionner une pharmacie et les dates de garde.');
            header('Location: admin.php');
            exit;
        }

        if ($dateFin < $dateDebut) {
            set_flash('danger', 'La date de fin doit être postérieure ou égale à la date de début.');
            header('Location: admin.php');
            exit;
        }

        try {
            $stmtGarde = $pdo->prepare(
                'INSERT INTO gardes (pharmacie_id, date_debut, date_fin, statut, cree_par) VALUES (:pharmacie_id, :date_debut, :date_fin, :statut, :cree_par)'
            );
            $stmtGarde->execute([
                ':pharmacie_id' => $pharmacieId,
                ':date_debut'   => $dateDebut,
                ':date_fin'     => $dateFin,
                ':statut'       => 'active',
                ':cree_par'     => $utilisateur['id'],
            ]);
            set_flash('success', 'Garde hebdomadaire publiée avec succès.');
        } catch (PDOException $e) {
            set_flash('danger', 'Erreur lors de la publication de la garde : ' . $e->getMessage());
        }

        header('Location: admin.php');
        exit;
    }
}

// Récupération des données pour l'affichage
$proprietaires = $pdo->query("SELECT id, nom, email FROM utilisateurs WHERE role = 'proprietaire' ORDER BY nom")->fetchAll();
$pharmacies = $pdo->query(
    'SELECT p.id, p.nom, p.adresse, p.quartier, p.telephone, u.nom AS proprietaire_nom
     FROM pharmacies p
     JOIN utilisateurs u ON u.id = p.proprietaire_id
     ORDER BY p.cree_le DESC'
)->fetchAll();
$gardes = $pdo->query(
    'SELECT g.id, p.nom AS pharmacie_nom, p.quartier, g.date_debut, g.date_fin, g.statut, u.nom AS cree_par_nom
     FROM gardes g
     JOIN pharmacies p ON p.id = g.pharmacie_id
     LEFT JOIN utilisateurs u ON u.id = g.cree_par
     ORDER BY g.date_debut DESC'
)->fetchAll();

// Dates par défaut : lundi et dimanche de la semaine courante
$lundiCourant = date('Y-m-d', strtotime('monday this week'));
$dimancheCourant = date('Y-m-d', strtotime('sunday this week'));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Administrateur - Pharmacies de Garde Diamniadio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container">
        <a class="navbar-brand" href="admin.php">Admin - Pharmacies de Garde Diamniadio</a>
        <div class="d-flex align-items-center text-white">
            <span class="me-3">Connecté : <strong><?= htmlspecialchars($utilisateur['nom'], ENT_QUOTES, 'UTF-8') ?></strong></span>
            <a href="export.php" class="btn btn-outline-light btn-sm me-2">Exporter CSV</a>
            <a href="logout.php" class="btn btn-light btn-sm">Déconnexion</a>
        </div>
    </div>
</nav>

<div class="container py-4">
    <?php if ($flash): ?>
        <div class="alert alert-<?= htmlspecialchars($flash['type'], ENT_QUOTES, 'UTF-8') ?> alert-dismissible fade show">
            <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Formulaire : Ajouter une pharmacie -->
        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-header bg-white fw-bold">Ajouter une pharmacie</div>
                <div class="card-body">
                    <form method="POST" action="admin.php">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="ajouter_pharmacie">

                        <div class="mb-2">
                            <label class="form-label">Nom de la pharmacie</label>
                            <input type="text" name="nom" class="form-control" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Adresse</label>
                            <input type="text" name="adresse" class="form-control" required>
                        </div>
                        <div class="row mb-2">
                            <div class="col">
                                <label class="form-label">Quartier</label>
                                <input type="text" name="quartier" class="form-control" required>
                            </div>
                            <div class="col">
                                <label class="form-label">Téléphone</label>
                                <input type="text" name="telephone" class="form-control" required>
                            </div>
                        </div>

                        <hr>
                        <div class="mb-2">
                            <label class="form-label fw-bold">Propriétaire</label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="mode_proprietaire" id="modeExistant" value="existant" checked onchange="toggleProprietaire()">
                                <label class="form-check-label" for="modeExistant">Choisir un propriétaire existant</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="mode_proprietaire" id="modeNouveau" value="nouveau" onchange="toggleProprietaire()">
                                <label class="form-check-label" for="modeNouveau">Créer un nouveau propriétaire</label>
                            </div>
                        </div>

                        <div id="blocExistant" class="mb-3">
                            <select name="proprietaire_id" class="form-select">
                                <option value="">-- Sélectionner un propriétaire --</option>
                                <?php foreach ($proprietaires as $p): ?>
                                    <option value="<?= (int) $p['id'] ?>">
                                        <?= htmlspecialchars($p['nom'] . ' (' . $p['email'] . ')', ENT_QUOTES, 'UTF-8') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div id="blocNouveau" class="mb-3 d-none">
                            <div class="mb-2">
                                <input type="text" name="nouveau_proprietaire_nom" class="form-control" placeholder="Nom complet du propriétaire">
                            </div>
                            <div class="mb-2">
                                <input type="email" name="nouveau_proprietaire_email" class="form-control" placeholder="Email du propriétaire">
                            </div>
                            <div>
                                <input type="password" name="nouveau_proprietaire_mdp" class="form-control" placeholder="Mot de passe">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-success w-100">Enregistrer la pharmacie</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Formulaire : Publier la pharmacie de garde -->
        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-header bg-white fw-bold">Publier la pharmacie de garde (Lundi - Dimanche)</div>
                <div class="card-body">
                    <form method="POST" action="admin.php">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="publier_garde">

                        <div class="mb-3">
                            <label class="form-label">Pharmacie</label>
                            <select name="pharmacie_id" class="form-select" required>
                                <option value="">-- Sélectionner une pharmacie --</option>
                                <?php foreach ($pharmacies as $ph): ?>
                                    <option value="<?= (int) $ph['id'] ?>">
                                        <?= htmlspecialchars($ph['nom'] . ' - ' . $ph['quartier'], ENT_QUOTES, 'UTF-8') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="row mb-3">
                            <div class="col">
                                <label class="form-label">Date de début (Lundi)</label>
                                <input type="date" name="date_debut" class="form-control" value="<?= $lundiCourant ?>" required>
                            </div>
                            <div class="col">
                                <label class="form-label">Date de fin (Dimanche)</label>
                                <input type="date" name="date_fin" class="form-control" value="<?= $dimancheCourant ?>" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Publier la garde</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des pharmacies -->
    <div class="card shadow-sm mt-4">
        <div class="card-header bg-white fw-bold">Pharmacies enregistrées (<?= count($pharmacies) ?>)</div>
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Quartier</th>
                        <th>Adresse</th>
                        <th>Téléphone</th>
                        <th>Propriétaire</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pharmacies as $ph): ?>
                        <tr>
                            <td><?= htmlspecialchars($ph['nom'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($ph['quartier'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($ph['adresse'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($ph['telephone'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($ph['proprietaire_nom'], ENT_QUOTES, 'UTF-8') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Historique des gardes -->
    <div class="card shadow-sm mt-4">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <span class="fw-bold">Historique des gardes (<?= count($gardes) ?>)</span>
            <a href="export.php" class="btn btn-outline-success btn-sm">Télécharger CSV</a>
        </div>
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>Pharmacie</th>
                        <th>Quartier</th>
                        <th>Début</th>
                        <th>Fin</th>
                        <th>Statut</th>
                        <th>Publiée par</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($gardes as $g): ?>
                        <tr>
                            <td><?= htmlspecialchars($g['pharmacie_nom'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($g['quartier'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($g['date_debut'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($g['date_fin'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><span class="badge bg-success"><?= htmlspecialchars($g['statut'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td><?= htmlspecialchars($g['cree_par_nom'] ?? '—', ENT_QUOTES, 'UTF-8') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function toggleProprietaire() {
    const nouveau = document.getElementById('modeNouveau').checked;
    document.getElementById('blocExistant').classList.toggle('d-none', nouveau);
    document.getElementById('blocNouveau').classList.toggle('d-none', !nouveau);
}
</script>
</body>
</html>
