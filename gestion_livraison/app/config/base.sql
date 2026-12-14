CREATE DATABASE gestion_livraison;
USE gestion_livraison;

CREATE OR REPLACE TABLE moto(
    id INT PRIMARY KEY AUTO_INCREMENT,
    marque VARCHAR(50),
    matriculation VARCHAR(20)

);
INSERT INTO moto (marque, matriculation) VALUES 
('Yamaha', 'ABC123'), ('Honda', 'DEF456'), ('Suzuki', 'GHI789'), ('Kawasaki', 'JKL012'), ('Ducati', 'MNO345');

CREATE OR REPLACE TABLE livreur(
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(50)

);
INSERT INTO livreur (nom) VALUES 
('Rakoto'), ('Rabe'), ('Andrianarisoa'), ('Rasoa'), ('Rajaonarison');

CREATE OR REPLACE TABLE tournee(
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_moto INT,
    id_livreur INT,
    date_debut DATETIME,
    date_fin DATETIME,
    id_depot INT,
    id_zone INT,
    montant_carburant DECIMAL,
    montant_encaisse DECIMAL

);
INSERT INTO tournee (id_moto, id_livreur, date_debut, date_fin, id_depot, id_zone, montant_carburant, montant_encaisse) VALUES 
(1, 1, '2024-06-01 08:00:00', '2024-06-01 12:00:00', 1, 1, 50.00, 200.00),
(2, 2, '2024-06-02 09:00:00', '2024-06-02 13:00:00', 2, 2, 60.00, 250.00),
(3, 3, '2024-06-03 10:00:00', '2024-06-03 14:00:00', 3, 3, 70.00, 300.00),
(4, 4, '2024-06-04 11:00:00', '2024-06-04 15:00:00', 4, 4, 80.00, 350.00),
(5, 5, '2024-06-05 12:00:00', '2024-06-05 16:00:00', 5, 5, 90.00, 400.00);

CREATE OR REPLACE TABLE distance(
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_depot INT,
    id_zone INT,
    kilometre DECIMAL
);
INSERT INTO distance (id_depot, id_zone, kilometre) VALUES 
(1, 1, 10),
(2, 2, 15),
(3, 3, 20.8),
(4, 4, 25),
(5, 5, 30.6);

CREATE OR REPLACE TABLE depot(
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(50)
);
INSERT INTO depot (nom) VALUES 
('Depot A'), ('Depot B'), ('Depot C'), ('Depot D');

CREATE OR REPLACE TABLE zone(
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(50)
);
INSERT INTO zone (nom) VALUES
('Zone A'), ('Zone B'), ('Zone C'), ('Zone D');

-- CREATE OR REPLACE TABLE panne_moto(
--     id INT PRIMARY KEY AUTO_INCREMENT,
--     id_moto INT,
--     periode DATETIME
-- );


