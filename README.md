# BiblioTech — Application de gestion de médiathèque

## Présentation

BiblioTech est une application web permettant de gérer les ouvrages,
les adhérents et les prêts d'une médiathèque, avec un système
d'authentification sécurisé.

## Technologies utilisées

- HTML / CSS natif
- PHP procédural
- PostgreSQL 18
- PDO
- Apache
- Docker / Docker Compose
- Git / GitHub

## Planning du projet — 6 jours

| Jour | Travail prévu |
|---|---|
| Jour 1 | Configuration Docker et organisation du projet. |
| Jour 2 | Création de la base de données et connexion PDO. |
| Jour 3 | Authentification et gestion des sessions. |
| Jour 4 | Gestion des ouvrages et consultation des adhérents. |
| Jour 5 | Gestion des prêts et des retours. |
| Jour 6 | Sécurité, tests et documentation. |

## Fonctionnalités

- Connexion et déconnexion.
- Protection des pages par session.
- Recherche des ouvrages par titre ou auteur.
- Ajout, modification et suppression des ouvrages.
- Consultation des catégories et des adhérents.
- Enregistrement des prêts.
- Calcul automatique de la date de retour prévue.
- Gestion des retours et historique des prêts.

## Installation

### 1. Prérequis

- Docker Desktop
- Git

### 2. Configuration

Créer un fichier `.env` à la racine du projet :

```env
POSTGRES_PASSWORD=VotreMotDePasseLocal
```

### 3. Démarrer Docker

```bash
docker compose up -d --build
```

Vérifier les conteneurs :

```bash
docker compose ps
```

### 4. Initialiser la base de données

Nom de la base : `mediatheque`.

Exécuter avec PowerShell sur une base neuve :

```powershell
Get-Content data/schema.sql | docker compose exec -T db psql -U postgres -d mediatheque -v ON_ERROR_STOP=1
```

Importer les données de test :

```powershell
Get-Content data/data.sql | docker compose exec -T db psql -U postgres -d mediatheque -v ON_ERROR_STOP=1
```

Ne pas réimporter les données si la base est déjà initialisée.

### 5. Créer un compte de test local

- Email : test@example.com
- Mot de passe : BiblioTest2026!
- Rôle : responsable

Générer le hash du mot de passe :

```powershell
docker compose exec web php -r "echo password_hash('BiblioTest2026!', PASSWORD_DEFAULT);"
```

Accéder à PostgreSQL :

```bash
docker compose exec db psql -U postgres -d mediatheque
```

Créer le compte en remplaçant HASH_A_REMPLACER par le hash généré :

```sql
INSERT INTO utilisateur (nom, email, mot_de_passe, role)
VALUES ('Test', 'test@example.com', 'HASH_A_REMPLACER', 'responsable');
```

Ce compte est réservé aux tests locaux.

### 6. Accéder à l'application

http://localhost:8082

## Sécurité

- Requêtes préparées avec PDO.
- Protection XSS avec htmlspecialchars().
- Validation des données côté serveur.
- Hachage des mots de passe.
- Gestion des sessions.
- Protection CSRF des formulaires d'ouvrages et de prêts.
- Journalisation des erreurs techniques hors du dossier public.
- Protection du fichier .env avec .gitignore.

## Arrêter le projet

```bash
docker compose down
```

## Objectif

Développer une application simple, fonctionnelle et sécurisée
pour faciliter la gestion quotidienne d'une médiathèque.
## Rôles et comptes de l'export

- Bibliothécaire : consultation, prêts, retours, ajout et modification des ouvrages et adhérents.
- Responsable : en plus, suppressions et gestion des catégories.

Après restauration de `data/export.sql` sur une base vide (à la place de schema.sql et data.sql) :
`test@example.com` (responsable) et `bibliothecaire@test.local`, mot de passe `BiblioTest2026!`.
