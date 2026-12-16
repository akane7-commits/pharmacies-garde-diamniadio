<?php
require_once __DIR__ . '/../config/config.php';

// Récupérer les pharmacies
$sql = "
    SELECT nom, adresse, quartier, telephone
    FROM pharmacies
    ORDER BY nom ASC
";

$stmt = $pdo->query($sql);
$pharmacies = $stmt->fetchAll();

// Préparer le téléchargement CSV
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="liste_pharmacies.csv"');

$output = fopen('php://output', 'w');

// BOM UTF-8 pour Excel
fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

// En-têtes
fputcsv($output, [
    'Nom',
    'Adresse',
    'Quartier',
    'Téléphone'
], ';');

// Données
foreach ($pharmacies as $pharmacie) {
    fputcsv($output, [
        $pharmacie['nom'],
        $pharmacie['adresse'],
        $pharmacie['quartier'],
        $pharmacie['telephone']
    ], ';');
}

fclose($output);
exit;