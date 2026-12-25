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
('Ziani', 'Lina', 'lina@example.com', '0600000010')
ON CONFLICT (email) DO NOTHING;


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
('Apprendre Python', 'Auteur fictif', 'TEST020', 2025, 4)
ON CONFLICT (isbn) DO NOTHING;


INSERT INTO categorie (libelle, description)
VALUES
('Roman', 'Romans et litterature'),
('Theatre', 'Pieces de theatre'),
('Informatique', 'Programmation et bases de donnees'),
('Poesie', 'Recueils de poemes'),
('Classique', 'Ouvrages classiques')
ON CONFLICT (libelle) DO NOTHING;


INSERT INTO ouvrage_categorie (id_ouvrage, id_categorie)
SELECT o.id_ouvrage, c.id_categorie
FROM ouvrage o
CROSS JOIN categorie c
WHERE (o.isbn, c.libelle) IN (
    ('TEST001', 'Roman'),
    ('TEST001', 'Classique'),
    ('TEST002', 'Roman'),
    ('TEST002', 'Classique'),
    ('TEST003', 'Roman'),
    ('TEST004', 'Roman'),
    ('TEST005', 'Roman'),
    ('TEST006', 'Classique'),
    ('TEST007', 'Roman'),
    ('TEST008', 'Theatre'),
    ('TEST009', 'Theatre'),
    ('TEST010', 'Theatre'),
    ('TEST011', 'Roman'),
    ('TEST012', 'Roman'),
    ('TEST013', 'Roman'),
    ('TEST014', 'Theatre'),
    ('TEST015', 'Roman'),
    ('TEST016', 'Roman'),
    ('TEST017', 'Roman'),
    ('TEST018', 'Poesie'),
    ('TEST019', 'Informatique'),
    ('TEST020', 'Informatique')
)
ON CONFLICT DO NOTHING;


INSERT INTO pret
(id_adherent, id_ouvrage, date_sortie,
 date_retour_prevue, date_retour_reelle)

SELECT a.id_adherent,
       o.id_ouvrage,
       v.sortie::DATE,
       v.retour_prevu::DATE,
       v.retour_reel::DATE

FROM (
    VALUES
    ('yassine@example.com','TEST001','2026-12-01','2026-12-15',NULL),
    ('sara@example.com','TEST002','2026-12-02','2026-12-16',NULL),
    ('omar@example.com','TEST003','2026-12-03','2026-12-17',NULL),
    ('salma@example.com','TEST004','2026-12-04','2026-12-18',NULL),
    ('adam@example.com','TEST005','2026-12-05','2026-12-19',NULL),
    ('imane@example.com','TEST006','2026-12-01','2026-12-15','2026-12-10'),
    ('hamza@example.com','TEST007','2026-12-02','2026-12-16','2026-12-12'),
    ('aya@example.com','TEST008','2026-12-03','2026-12-17',NULL),
    ('mehdi@example.com','TEST009','2026-12-04','2026-12-18',NULL),
    ('lina@example.com','TEST010','2026-12-05','2026-12-19',NULL),
    ('yassine@example.com','TEST011','2026-11-01','2026-11-15',NULL),
    ('sara@example.com','TEST012','2026-11-02','2026-11-16',NULL),
    ('omar@example.com','TEST013','2026-11-03','2026-11-17','2026-11-12'),
    ('salma@example.com','TEST014','2026-11-04','2026-11-18',NULL),
    ('adam@example.com','TEST015','2026-11-05','2026-11-19',NULL)

) AS v(email, isbn, sortie, retour_prevu, retour_reel)

INNER JOIN adherent a ON a.email = v.email
INNER JOIN ouvrage o ON o.isbn = v.isbn

WHERE NOT EXISTS (
    SELECT 1 FROM pret p
    WHERE p.id_adherent = a.id_adherent
    AND p.id_ouvrage = o.id_ouvrage
    AND p.date_sortie = v.sortie::DATE
);

COMMIT;