-- Données initiales de test pour la base pharmacie_garde
-- Mot de passe par défaut pour tous les comptes de test : Admin123!

INSERT INTO utilisateurs (nom, email, mot_de_passe, role) VALUES
    ('Administrateur Principal', 'admin@diamniadio.sn', '$2y$10$owFf47rt6v3feKzacGhHkO//ijLScDdKPwDRiJk1VSrZS7H8Dd8/K', 'administrateur'),
    ('Moussa Diop', 'moussa.diop@diamniadio.sn', '$2y$10$owFf47rt6v3feKzacGhHkO//ijLScDdKPwDRiJk1VSrZS7H8Dd8/K', 'proprietaire'),
    ('Fatou Ndiaye', 'fatou.ndiaye@diamniadio.sn', '$2y$10$owFf47rt6v3feKzacGhHkO//ijLScDdKPwDRiJk1VSrZS7H8Dd8/K', 'agent')
ON CONFLICT (email) DO NOTHING;

INSERT INTO pharmacies (nom, adresse, quartier, telephone, proprietaire_id)
SELECT 'Pharmacie du Lac Rose', 'Avenue Principale, Lot 12', 'Diamniadio Centre', '33 836 10 20', id
FROM utilisateurs WHERE email = 'moussa.diop@diamniadio.sn'
AND NOT EXISTS (SELECT 1 FROM pharmacies WHERE nom = 'Pharmacie du Lac Rose');
