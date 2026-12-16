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

-- Rattacher l'agent Fatou Ndiaye à la Pharmacie du Lac Rose
UPDATE utilisateurs
SET pharmacie_id = (SELECT id FROM pharmacies WHERE nom = 'Pharmacie du Lac Rose' LIMIT 1)
WHERE email = 'fatou.ndiaye@diamniadio.sn' AND pharmacie_id IS NULL;

-- Catégories et médicaments de test
INSERT INTO categories (nom, description) VALUES
    ('Antalgiques', 'Médicaments contre la douleur et la fièvre'),
    ('Antibiotiques', 'Médicaments contre les infections bactériennes'),
    ('Antipaludéens', 'Médicaments contre le paludisme')
ON CONFLICT (nom) DO NOTHING;

INSERT INTO medicaments (nom, description, categorie_id, prix)
SELECT 'Paracétamol 500mg', 'Boîte de 16 comprimés', c.id, 1000.00
FROM categories c WHERE c.nom = 'Antalgiques'
AND NOT EXISTS (SELECT 1 FROM medicaments WHERE nom = 'Paracétamol 500mg');

INSERT INTO medicaments (nom, description, categorie_id, prix)
SELECT 'Amoxicilline 500mg', 'Boîte de 12 gélules', c.id, 2500.00
FROM categories c WHERE c.nom = 'Antibiotiques'
AND NOT EXISTS (SELECT 1 FROM medicaments WHERE nom = 'Amoxicilline 500mg');

INSERT INTO medicaments (nom, description, categorie_id, prix)
SELECT 'Coartem 20/120mg', 'Traitement antipaludique', c.id, 3000.00
FROM categories c WHERE c.nom = 'Antipaludéens'
AND NOT EXISTS (SELECT 1 FROM medicaments WHERE nom = 'Coartem 20/120mg');

-- Stocks de test pour la Pharmacie du Lac Rose
INSERT INTO stocks (pharmacie_id, medicament_id, quantite)
SELECT p.id, m.id, 45
FROM pharmacies p, medicaments m
WHERE p.nom = 'Pharmacie du Lac Rose' AND m.nom = 'Paracétamol 500mg'
ON CONFLICT (pharmacie_id, medicament_id) DO NOTHING;

INSERT INTO stocks (pharmacie_id, medicament_id, quantite)
SELECT p.id, m.id, 20
FROM pharmacies p, medicaments m
WHERE p.nom = 'Pharmacie du Lac Rose' AND m.nom = 'Amoxicilline 500mg'
ON CONFLICT (pharmacie_id, medicament_id) DO NOTHING;

INSERT INTO stocks (pharmacie_id, medicament_id, quantite)
SELECT p.id, m.id, 15
FROM pharmacies p, medicaments m
WHERE p.nom = 'Pharmacie du Lac Rose' AND m.nom = 'Coartem 20/120mg'
ON CONFLICT (pharmacie_id, medicament_id) DO NOTHING;
