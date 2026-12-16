<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../src/auth.php';

exiger_role('agent');

$utilisateur = utilisateur_actuel();
$pharmacieId = $utilisateur['pharmacie_id'] ?? null;

if (!$pharmacieId) {
    http_response_code(400);
    die('Aucune pharmacie associée à votre compte agent.');
}

$categorieId = isset($_GET['categorie_id']) && $_GET['categorie_id'] !== '' ? (int) $_GET['categorie_id'] : null;

$sql = 'SELECT s.id, p.nom AS pharmacie, m.nom AS medicament, COALESCE(c.nom, \'Sans catégorie\') AS categorie, m.prix, s.quantite, s.mis_a_jour_le
        FROM stocks s
        JOIN pharmacies p ON p.id = s.pharmacie_id
        JOIN medicaments m ON m.id = s.medicament_id
        LEFT JOIN categories c ON c.id = m.categorie_id
        WHERE s.pharmacie_id = :pharmacie_id';
$params = [':pharmacie_id' => $pharmacieId];

if ($categorieId !== null) {
    $sql .= ' AND m.categorie_id = :categorie_id';
    $params[':categorie_id'] = $categorieId;
}

$sql .= ' ORDER BY c.nom ASC, m.nom ASC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$stocks = $stmt->fetchAll();

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="stocks_pharmacie_' . date('Y-m-d') . '.csv"');

$output = fopen('php://output', 'w');
// BOM UTF-8 pour Excel
fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

fputcsv($output, ['ID', 'Pharmacie', 'Médicament', 'Catégorie', 'Prix (FCFA)', 'Quantité', 'Mis à jour le'], ';');

foreach ($stocks as $s) {
    fputcsv($output, [
        $s['id'],
        $s['pharmacie'],
        $s['medicament'],
        $s['categorie'],
        $s['prix'],
        $s['quantite'],
        $s['mis_a_jour_le'],
    ], ';');
}

fclose($output);
exit;
