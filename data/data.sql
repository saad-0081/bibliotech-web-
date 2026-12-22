BEGIN;

INSERT INTO adherent (nom, prenom, email, telephone)
VALUES
('Alaoui', 'Yassine', 'yassine@example.com', '0600000001'),
('Benali', 'Sara', 'sara@example.com', '0600000002'),
('Amrani', 'Omar', 'omar@example.com', '0600000003'),
('Idrissi', 'Salma', 'salma@example.com', '0600000004'),
('Bennani', 'Adam', 'adam@example.com', '0600000005'),
('Tazi', 'Imane', 'imane@example.com', '0600000006'),
('Fassi', 'Hamza', 'hamza@example.com', '0600000007'),
('Rami', 'Aya', 'aya@example.com', '0600000008'),
('Naciri', 'Mehdi', 'mehdi@example.com', '0600000009'),
('Ziani', 'Lina', 'lina@example.com', '0600000010');

INSERT INTO ouvrage
(titre, auteur, isbn, annee_publication, nb_exemplaires)
VALUES
('Le Petit Prince', 'Saint-Exupery', 'TEST001', 1943, 5),
('Les Miserables', 'Victor Hugo', 'TEST002', 1862, 4),
('Germinal', 'Emile Zola', 'TEST003', 1885, 3),
('L Etranger', 'Albert Camus', 'TEST004', 1942, 5),
('La Peste', 'Albert Camus', 'TEST005', 1947, 3),
('Candide', 'Voltaire', 'TEST006', 1759, 4),
('Notre-Dame de Paris', 'Victor Hugo', 'TEST007', 1831, 3),
('Le Cid', 'Pierre Corneille', 'TEST008', 1637, 2),
('Tartuffe', 'Moliere', 'TEST009', 1669, 4),
('Le Malade imaginaire', 'Moliere', 'TEST010', 1673, 3),
('Madame Bovary', 'Gustave Flaubert', 'TEST011', 1857, 2),
('Bel-Ami', 'Guy de Maupassant', 'TEST012', 1885, 3),
('Le Horla', 'Guy de Maupassant', 'TEST013', 1887, 4),
('Antigone', 'Jean Anouilh', 'TEST014', 1944, 5),
('La Boite a merveilles', 'Ahmed Sefrioui', 'TEST015', 1954, 6),
('1984', 'George Orwell', 'TEST016', 1949, 3),
('L Alchimiste', 'Paulo Coelho', 'TEST017', 1988, 4),
('Les Fleurs du mal', 'Charles Baudelaire', 'TEST018', 1857, 2),
('SQL pour debutants', 'Auteur fictif', 'TEST019', 2024, 5),
('Apprendre Python', 'Auteur fictif', 'TEST020', 2025, 4);

INSERT INTO categorie (libelle, description)
VALUES
('Roman', 'Romans et litterature'),
('Theatre', 'Pieces de theatre'),
('Informatique', 'Programmation et bases de donnees'),
('Poesie', 'Recueils de poemes'),
('Classique', 'Ouvrages classiques');

INSERT INTO ouvrage_categorie
(id_ouvrage, id_categorie)
VALUES
(1,1), (1,5), (2,1), (2,5),
(3,1), (4,1), (5,1), (6,5),
(7,1), (8,2), (9,2), (10,2),
(11,1), (12,1), (13,1), (14,2),
(15,1), (16,1), (17,1), (18,4),
(19,3), (20,3);

INSERT INTO pret
(id_adherent, id_ouvrage, date_sortie,
 date_retour_prevue, date_retour_reelle)
VALUES
(1,1,'2026-12-01','2026-12-15',NULL),
(2,2,'2026-12-02','2026-12-16',NULL),
(3,3,'2026-12-03','2026-12-17',NULL),
(4,4,'2026-12-04','2026-12-18',NULL),
(5,5,'2026-12-05','2026-12-19',NULL),
(6,6,'2026-12-01','2026-12-15','2026-12-10'),
(7,7,'2026-12-02','2026-12-16','2026-12-12'),
(8,8,'2026-12-03','2026-12-17',NULL),
(9,9,'2026-12-04','2026-12-18',NULL),
(10,10,'2026-12-05','2026-12-19',NULL),
(1,11,'2026-11-01','2026-11-15',NULL),
(2,12,'2026-11-02','2026-11-16',NULL),
(3,13,'2026-11-03','2026-11-17','2026-11-12'),
(4,14,'2026-11-04','2026-11-18',NULL),
(5,15,'2026-11-05','2026-11-19',NULL);

COMMIT;