<?php

require_once __DIR__ . '/../src/bootstrap.php';

// Récupérer toutes les pharmacies
$pharmacies = Pharmacie::rechercher();

// Préparer le téléchargement
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="pharmacies_diamniadio.csv"');

// Ouvrir le fichier de sortie
$fichier = fopen('php://output', 'w');

// Ajouter le BOM pour afficher correctement les accents dans Excel
fwrite($fichier, "\xEF\xBB\xBF");

// Ajouter les en-têtes
fputcsv(
    $fichier,
    ['ID', 'Nom', 'Adresse', 'Téléphone', 'Propriétaire'],
    ';',
    '"',
    ''
);

// Ajouter les données
foreach ($pharmacies as $pharmacie) {

    fputcsv(
        $fichier,
        [
            $pharmacie['id'],
            $pharmacie['nom'],
            $pharmacie['adresse'],
            $pharmacie['telephone'],
            $pharmacie['proprietaire']
        ],
        ';',
        '"',
        ''
    );
}

fclose($fichier);
exit;