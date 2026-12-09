CREATE TABLE role (
    id_role INTEGER PRIMARY KEY AUTOINCREMENT,
    nom_role VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE client (
    id_client INTEGER PRIMARY KEY AUTOINCREMENT,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100),
    telephone VARCHAR(30) NOT NULL
);

CREATE TABLE utilisateur (
    id_utilisateur INTEGER PRIMARY KEY AUTOINCREMENT,
    id_role INT NOT NULL REFERENCES role(id_role),
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100),
    telephone VARCHAR(30),
    email VARCHAR(150),
    identifiant VARCHAR(100) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    date_embauche DATE NOT NULL,
    date_retrait DATE,
    actif BOOLEAN DEFAULT TRUE,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE vehicule (
    id_vehicule INTEGER PRIMARY KEY AUTOINCREMENT,
    immatriculation VARCHAR(50) NOT NULL UNIQUE,
    marque VARCHAR(100) NOT NULL,
    modele VARCHAR(100) NOT NULL,
    capacite INT NOT NULL,
    kilometrage_actuel INT DEFAULT 0,
    etat VARCHAR(30) DEFAULT 'ACTIF',
    date_expiration_assurance DATE
);

CREATE TABLE chauffeur (
    id_chauffeur INTEGER PRIMARY KEY AUTOINCREMENT,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100),
    telephone VARCHAR(30),
    numero_permis VARCHAR(100) NOT NULL UNIQUE,
    date_expiration_permis DATE,
    id_vehicule_habituel INT REFERENCES vehicule(id_vehicule),
    actif BOOLEAN DEFAULT TRUE
);

CREATE TABLE ville (
    id_ville INTEGER PRIMARY KEY AUTOINCREMENT,
    nom_ville VARCHAR(100) NOT NULL UNIQUE,
    province VARCHAR(100),
    actif BOOLEAN DEFAULT TRUE
);

CREATE TABLE trajet (
    id_trajet INTEGER PRIMARY KEY AUTOINCREMENT,
    id_ville_depart INT NOT NULL REFERENCES ville(id_ville),
    id_ville_arrivee INT NOT NULL REFERENCES ville(id_ville),
    distance_km NUMERIC(10,2),
    duree_estimee VARCHAR(50),
    tarif_base NUMERIC(12,2) NOT NULL,
    actif BOOLEAN DEFAULT TRUE,

    CONSTRAINT ville_differente
    CHECK (id_ville_depart <> id_ville_arrivee)
);

CREATE TABLE depart (
    id_depart INTEGER PRIMARY KEY AUTOINCREMENT,
    id_trajet INT NOT NULL REFERENCES trajet(id_trajet),
    id_vehicule INT NOT NULL REFERENCES vehicule(id_vehicule),
    id_chauffeur INT NOT NULL REFERENCES chauffeur(id_chauffeur),
    date_depart DATE NOT NULL,
    heure_depart TIME NOT NULL,
    statut VARCHAR(30) DEFAULT 'PLANIFIE'
);

CREATE TABLE reservation (
    id_reservation INTEGER PRIMARY KEY AUTOINCREMENT,
    numero_reservation VARCHAR(50) UNIQUE NOT NULL,
    id_client INT NOT NULL REFERENCES client(id_client),
    id_depart INT NOT NULL REFERENCES depart(id_depart),
    nombre_places INT NOT NULL,
    statut VARCHAR(30) NOT NULL DEFAULT 'CONFIRMEE',
    motif_annulation TEXT,
    date_reservation TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    id_caissier INT REFERENCES utilisateur(id_utilisateur),

    CHECK (nombre_places > 0)
);

CREATE TABLE paiement (
    id_paiement INTEGER PRIMARY KEY AUTOINCREMENT,
    id_reservation INT NOT NULL REFERENCES reservation(id_reservation),
    montant NUMERIC(12,2) NOT NULL,
    mode_paiement VARCHAR(50) NOT NULL,
    statut VARCHAR(30) DEFAULT 'PAYE',
    date_paiement TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
