-- Schéma de la base de données : pharmacie_garde
-- Plateforme des pharmacies de garde de Diamniadio

CREATE TABLE IF NOT EXISTS utilisateurs (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL CHECK (role IN ('administrateur', 'proprietaire', 'agent')),
    cree_le TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS pharmacies (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(150) NOT NULL,
    adresse VARCHAR(255) NOT NULL,
    quartier VARCHAR(100) NOT NULL,
    telephone VARCHAR(30) NOT NULL,
    proprietaire_id INTEGER NOT NULL REFERENCES utilisateurs(id) ON DELETE RESTRICT,
    cree_le TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Lien optionnel vers la pharmacie pour les utilisateurs de rôle 'agent'
ALTER TABLE utilisateurs
    ADD COLUMN IF NOT EXISTS pharmacie_id INTEGER REFERENCES pharmacies(id) ON DELETE SET NULL;

CREATE TABLE IF NOT EXISTS categories (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE,
    description TEXT
);

CREATE TABLE IF NOT EXISTS medicaments (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(150) NOT NULL,
    description TEXT,
    categorie_id INTEGER REFERENCES categories(id) ON DELETE SET NULL,
    prix NUMERIC(10, 2) NOT NULL DEFAULT 0 CHECK (prix >= 0)
);

CREATE TABLE IF NOT EXISTS stocks (
    id SERIAL PRIMARY KEY,
    pharmacie_id INTEGER NOT NULL REFERENCES pharmacies(id) ON DELETE CASCADE,
    medicament_id INTEGER NOT NULL REFERENCES medicaments(id) ON DELETE CASCADE,
    quantite INTEGER NOT NULL DEFAULT 0 CHECK (quantite >= 0),
    mis_a_jour_le TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE (pharmacie_id, medicament_id)
);

CREATE TABLE IF NOT EXISTS gardes (
    id SERIAL PRIMARY KEY,
    pharmacie_id INTEGER NOT NULL REFERENCES pharmacies(id) ON DELETE CASCADE,
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,
    statut VARCHAR(20) NOT NULL DEFAULT 'active' CHECK (statut IN ('active', 'terminee', 'annulee')),
    cree_par INTEGER REFERENCES utilisateurs(id) ON DELETE SET NULL,
    cree_le TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CHECK (date_fin >= date_debut)
);
