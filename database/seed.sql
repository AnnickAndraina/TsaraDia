INSERT INTO role (nom_role) VALUES
('UTILISATEUR'),
('GESTIONNAIRE'),
('ADMINISTRATEUR');


INSERT INTO client (nom, prenom, telephone) VALUES
('Rakoto', 'Jean', '0341200101'),
('Rabe', 'Marie', '0341200102'),
('Andria', 'Hery', '0341200103'),
('Razafy', 'Sarah', '0341200104'),
('Randria', 'Mickael', '0341200105'),
('Rasolofoniaina', 'Lina', '0341200106'),
('Rajaonarison', 'Paul', '0341200107');



INSERT INTO utilisateur (
    id_role, nom, prenom, telephone, email,
    identifiant, mot_de_passe, date_embauche
) VALUES
(1, 'Rakoto', 'Andry', '0342200101', 'andry@gmail.com',
 'andry01', 'hash_test_01', '2025-01-10'),

(1, 'Rabe', 'Nadia', '0342200102', 'nadia@gmail.com',
 'nadia02', 'hash_test_02', '2025-03-15'),

(2, 'Andria', 'Patrick', '0342200103', 'patrick@gmail.com',
 'patrick03', 'hash_test_03', '2024-06-01'),

(2, 'Razafy', 'Clara', '0342200104', 'clara@gmail.com',
 'clara04', 'hash_test_04', '2024-08-20'),

(3, 'Randria', 'Michel', '0342200105', 'michel@gmail.com',
 'admin01', 'hash_test_05', '2023-02-01');



INSERT INTO vehicule (
    immatriculation, marque, modele, capacite,
    kilometrage_actuel, etat, date_expiration_assurance
) VALUES
('1234 TBA', 'Mercedes', 'Sprinter', 18, 85000, 'ACTIF', '2027-06-15'),

('5678 TBA', 'Toyota', 'Hiace', 15, 62000, 'ACTIF', '2027-08-20'),

('9012 TBA', 'Ford', 'Transit', 25, 120000, 'ACTIF', '2027-10-10');




INSERT INTO chauffeur (
    nom, prenom, telephone, numero_permis,
    date_expiration_permis, id_vehicule_habituel
) VALUES
('Rakoto', 'Paul', '0343300101', 'PERMIS001', '2028-05-10', 1),

('Rabe', 'Jean', '0343300102', 'PERMIS002', '2027-09-15', 2),

('Andria', 'Michel', '0343300103', 'PERMIS003', '2029-02-20', 3);



INSERT INTO ville (nom_ville, province) VALUES
('Antananarivo', 'Analamanga'),
('Fianarantsoa', 'Haute Matsiatra'),
('Toamasina', 'Atsinanana'),
('Mahajanga', 'Boeny'),
('Antsirabe', 'Vakinankaratra'),
('Toliara', 'Atsimo-Andrefana');



INSERT INTO trajet (
    id_ville_depart, id_ville_arrivee,
    distance_km, duree_estimee, tarif_base
) VALUES
(1, 2, 410, '9 heures', 35000),

(1, 3, 350, '7 heures', 30000),

(1, 4, 570, '10 heures', 45000),

(1, 5, 170, '4 heures', 15000),

(2, 1, 410, '9 heures', 35000),

(1, 6, 940, '18 heures', 75000);



INSERT INTO depart (
    id_trajet, id_vehicule, id_chauffeur,
    date_depart, heure_depart, statut
) VALUES
(1, 1, 1, '2026-12-10', '06:00:00', 'PLANIFIE'),

(1, 2, 2, '2026-12-10', '14:00:00', 'PLANIFIE'),

(2, 3, 3, '2026-12-11', '07:00:00', 'PLANIFIE'),

(3, 1, 1, '2026-12-12', '05:30:00', 'PLANIFIE'),

(5, 2, 2, '2026-12-13', '06:00:00', 'PLANIFIE'),

(4, 3, 3, '2026-12-14', '08:00:00', 'PLANIFIE');



INSERT INTO reservation (
    numero_reservation, id_client, id_depart,
    nombre_places, statut, motif_annulation, id_caissier
) VALUES
('RES001', 1, 1, 3, 'CONFIRMEE', NULL, 3),

('RES002', 2, 1, 2, 'CONFIRMEE', NULL, 3),

('RES003', 3, 1, 4, 'CONFIRMEE', NULL, 4),

('RES004', 1, 2, 2, 'CONFIRMEE', NULL, 3),

('RES005', 4, 2, 5, 'CONFIRMEE', NULL, 4),

('RES006', 5, 3, 6, 'CONFIRMEE', NULL, 3),

('RES007', 6, 3, 3, 'ANNULEE', 'Changement de programme', 4),

('RES008', 2, 4, 4, 'CONFIRMEE', NULL, 3),

('RES009', 7, 5, 2, 'CONFIRMEE', NULL, 4),

('RES010', 1, 6, 3, 'CONFIRMEE', NULL, 3);



INSERT INTO paiement (
    id_reservation, montant, mode_paiement, statut
) VALUES
-- RES001 : 3 places × 35 000 Ar
(1, 105000, 'ESPECES', 'PAYE'),

-- RES002 : 2 places × 35 000 Ar
(2, 70000, 'MOBILE_MONEY', 'PAYE'),

-- RES003 : paiement partiel
(3, 70000, 'ESPECES', 'PAYE'),
(3, 70000, 'MOBILE_MONEY', 'PAYE'),

-- RES004 : 2 places × 35 000 Ar
(4, 70000, 'ESPECES', 'PAYE'),

-- RES005 : 5 places × 35 000 Ar
(5, 175000, 'MOBILE_MONEY', 'PAYE'),

-- RES006 : 6 places × 30 000 Ar
(6, 180000, 'ESPECES', 'PAYE'),

-- RES008 : paiement en attente
(8, 140000, 'MOBILE_MONEY', 'EN_ATTENTE'),

-- RES009 : 2 places × 35 000 Ar
(9, 70000, 'ESPECES', 'PAYE'),

-- RES010 : 3 places × 15 000 Ar
(10, 45000, 'MOBILE_MONEY', 'PAYE');