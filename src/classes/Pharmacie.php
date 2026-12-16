<?php

class Pharmacie
{
    public static function rechercher(string $recherche = ''): array
    {
        global $pdo;

        $sql = "
            SELECT
                p.id,
                p.nom,
                p.adresse,
                p.quartier,
                p.telephone,
                u.nom AS proprietaire
            FROM pharmacies p
            LEFT JOIN utilisateurs u
                ON p.proprietaire_id = u.id
        ";

        if ($recherche !== '') {
            $sql .= "
                WHERE p.nom ILIKE :recherche
                OR p.adresse ILIKE :recherche
                OR p.quartier ILIKE :recherche
            ";
        }

        $sql .= " ORDER BY p.nom ASC";

        $stmt = $pdo->prepare($sql);

        if ($recherche !== '') {
            $stmt->execute([
                'recherche' => '%' . $recherche . '%'
            ]);
        } else {
            $stmt->execute();
        }

        return $stmt->fetchAll();
    }
}