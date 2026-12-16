<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../src/auth.php';

exiger_role('administrateur');

$stmt = $pdo->query(
    'SELECT g.id, p.nom AS pharmacie, p.quartier, p.telephone, g.date_debut, g.date_fin, g.statut, u.nom AS cree_par, g.cree_le
     FROM gardes g
     JOIN pharmacies p ON p.id = g.pharmacie_id
     LEFT JOIN utilisateurs u ON u.id = g.cree_par
     ORDER BY g.date_debut DESC'
);
$gardes = $stmt->fetchAll();

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="historique_gardes_' . date('Y-m-d') . '.csv"');

$output = fopen('php://output', 'w');
// BOM UTF-8 pour Excel
fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

fputcsv($output, ['ID', 'Pharmacie', 'Quartier', 'Téléphone', 'Date début', 'Date fin', 'Statut', 'Publiée par', 'Créée le'], ';');

foreach ($gardes as $g) {
    fputcsv($output, [
        $g['id'],
        $g['pharmacie'],
        $g['quartier'],
        $g['telephone'],
        $g['date_debut'],
        $g['date_fin'],
        $g['statut'],
        $g['cree_par'] ?? '',
        $g['cree_le'],
    ], ';');
}

fclose($output);
exit;
