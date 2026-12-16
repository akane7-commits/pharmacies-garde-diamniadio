# Modèle Conceptuel de Données (MCD - Merise)

**Projet :** Plateforme des pharmacies de garde de Diamniadio  
**Auteur :** Mouhamed Top

---

## 1. Schéma Entité-Association (MCD)

```mermaid
erDiagram
    UTILISATEUR {
        int id PK
        string nom
        string email
        string mot_de_passe
        string role
        datetime cree_le
    }

    PHARMACIE {
        int id PK
        string nom
        string adresse
        string quartier
        string telephone
        datetime cree_le
    }

    CATEGORIE {
        int id PK
        string nom
        string description
    }

    MEDICAMENT {
        int id PK
        string nom
        string description
        decimal prix
    }

    STOCK {
        int id PK
        int quantite
        datetime mis_a_jour_le
    }

    GARDE {
        int id PK
        date date_debut
        date date_fin
        string statut
        datetime cree_le
    }

    UTILISATEUR ||--o{ PHARMACIE : "possede (1,N / 1,1)"
    PHARMACIE ||--o{ UTILISATEUR : "emploie_agent (0,N / 0,1)"
    UTILISATEUR ||--o{ GARDE : "publie (0,N / 0,1)"
    PHARMACIE ||--o{ GARDE : "effectue (0,N / 1,1)"
    CATEGORIE ||--o{ MEDICAMENT : "classe (0,N / 0,1)"
    PHARMACIE ||--o{ STOCK : "detient (0,N / 1,1)"
    MEDICAMENT ||--o{ STOCK : "est_stocke (0,N / 1,1)"
```

---

## 2. Dictionnaire des entités et cardinalités

| Association | Entité 1 (Cardinalité) | Entité 2 (Cardinalité) | Traduction SQL (MLD) |
| :--- | :--- | :--- | :--- |
| **Posséder** | `UTILISATEUR` (`0,N`) | `PHARMACIE` (`1,1`) | `pharmacies.proprietaire_id -> utilisateurs.id` |
| **Travailler dans** *(agent)* | `UTILISATEUR` (`0,1`) | `PHARMACIE` (`0,N`) | `utilisateurs.pharmacie_id -> pharmacies.id` |
| **Publier** | `UTILISATEUR` (`0,N`) | `GARDE` (`0,1`) | `gardes.cree_par -> utilisateurs.id` |
| **Effectuer** | `PHARMACIE` (`0,N`) | `GARDE` (`1,1`) | `gardes.pharmacie_id -> pharmacies.id` |
| **Classer** | `CATEGORIE` (`0,N`) | `MEDICAMENT` (`0,1`) | `medicaments.categorie_id -> categories.id` |
| **Stocker** | `PHARMACIE` (`0,N`) × `MEDICAMENT` (`0,N`) | Entité porteuse `STOCK` (`quantite`, `mis_a_jour_le`) | `stocks(pharmacie_id, medicament_id)` avec contrainte `UNIQUE(pharmacie_id, medicament_id)` |

---

## 3. Précision technique sur le rôle `agent`

Pour répondre au point technique de la répartition :
- Un **propriétaire** est relié à ses pharmacies via `pharmacies.proprietaire_id`.
- Un **agent** travaille dans une pharmacie précise via la clé étrangère nullable `utilisateurs.pharmacie_id` référençant `pharmacies(id)` (`ON DELETE SET NULL`).
- Cette relation permet à l'espace agent (`public/agent.php`) et à l'export CSV des stocks (`public/export_stocks.php`) de filtrer automatiquement les stocks de la pharmacie de l'agent connecté.
