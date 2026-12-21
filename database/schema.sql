

CREATE TABLE IF NOT EXISTS adherent (
    id_adherent INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    telephone VARCHAR(20),
    date_inscription DATE NOT NULL DEFAULT CURRENT_DATE,
    statut VARCHAR(20) NOT NULL DEFAULT 'actif',
    CHECK (statut IN ('actif', 'suspendu'))
);

CREATE TABLE IF NOT EXISTS ouvrage (
    id_ouvrage INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    titre VARCHAR(200) NOT NULL,
    auteur VARCHAR(150) NOT NULL,
    isbn VARCHAR(20) NOT NULL UNIQUE,
    annee_publication SMALLINT,
    nb_exemplaires INTEGER NOT NULL DEFAULT 1,
    CHECK (nb_exemplaires >= 0)
);

CREATE TABLE IF NOT EXISTS categorie (
    id_categorie INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    libelle VARCHAR(100) NOT NULL UNIQUE,
    description TEXT
);

CREATE TABLE IF NOT EXISTS pret (
    id_pret INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    date_sortie DATE NOT NULL DEFAULT CURRENT_DATE,
    date_retour_prevue DATE NOT NULL,
    date_retour_reelle DATE,
    id_adherent INTEGER NOT NULL,
    id_ouvrage INTEGER NOT NULL,

    FOREIGN KEY (id_adherent)
        REFERENCES adherent(id_adherent)
        ON DELETE RESTRICT,

    FOREIGN KEY (id_ouvrage)
        REFERENCES ouvrage(id_ouvrage)
        ON DELETE RESTRICT,

    CHECK (date_retour_prevue >= date_sortie),
    CHECK (
        date_retour_reelle IS NULL
        OR date_retour_reelle >= date_sortie
    )
);

CREATE TABLE IF NOT EXISTS ouvrage_categorie (
    id_ouvrage INTEGER NOT NULL,
    id_categorie INTEGER NOT NULL,

    PRIMARY KEY (id_ouvrage, id_categorie),

    FOREIGN KEY (id_ouvrage)
        REFERENCES ouvrage(id_ouvrage)
        ON DELETE CASCADE,

    FOREIGN KEY (id_categorie)
        REFERENCES categorie(id_categorie)
        ON DELETE CASCADE
);


CREATE TABLE IF NOT EXISTS utilisateur (
    id_utilisateur INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL
        CHECK (role IN ('bibliothecaire', 'responsable'))
);
