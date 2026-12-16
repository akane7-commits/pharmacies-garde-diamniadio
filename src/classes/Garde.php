<?php

class Garde
{
    public static function semaineCourante(): ?array
    {
        global $pdo;

        $sql = "
            SELECT
                p.nom,
                p.adresse,
                p.telephone,
                u.nom AS proprietaire,
                g.date_debut,
                g.date_fin
            FROM gardes g
            INNER JOIN pharmacies p
                ON g.pharmacie_id = p.id
            LEFT JOIN utilisateurs u
                ON p.proprietaire_id = u.id
            WHERE CURRENT_DATE BETWEEN g.date_debut AND g.date_fin
            AND g.statut = 'active'
            ORDER BY g.date_debut DESC
            LIMIT 1
        ";

        $stmt = $pdo->query($sql);

        $garde = $stmt->fetch();

        return $garde ?: null;
    }
}