# 📚 BiblioTech — Application de gestion de médiathèque

## Présentation du projet

**BiblioTech** est une application web permettant de gérer une médiathèque.

Elle facilite la gestion des ouvrages, des adhérents et des prêts grâce à une interface accessible aux bibliothécaires et aux responsables.

## Technologies utilisées

- **PHP** : développement de l'application web.
- **PostgreSQL** : gestion de la base de données.
- **PDO** : connexion sécurisée à PostgreSQL.
- **HTML / CSS** : création de l'interface utilisateur.
- **Docker / Docker Compose** : environnement de développement.
- **Git / GitHub** : gestion des versions du projet.

## Objectifs

- Mettre en place une authentification sécurisée.
- Gérer les ouvrages de la médiathèque.
- Gérer les adhérents.
- Enregistrer et suivre les prêts.
- Contrôler les accès selon les rôles.
- Tester les fonctionnalités de l'application.

## Planning de réalisation — 6 jours

| Jour | Travail prévu | Livrable |
|---|---|---|
| Jour 1 | Analyse du besoin, organisation du projet et configuration Docker | Structure du projet et environnement fonctionnel |
| Jour 2 | Création de la base PostgreSQL et connexion PDO | `schema.sql` et `db.php` |
| Jour 3 | Développement de l'authentification et gestion des rôles | Connexion, déconnexion et sessions |
| Jour 4 | Développement de la gestion des ouvrages et des adhérents | Pages de consultation et de gestion |
| Jour 5 | Développement de la gestion des prêts | Enregistrement et suivi des prêts |
| Jour 6 | Tests, corrections, amélioration du CSS et documentation | Application testée et README finalisé |

## Structure du projet

bibliotech-web-/
├── config/
│   └── db.php
├── includes/
│   └── auth.php
├── repositories/
│   ├── ouvrageRepository.php
│   ├── pretRepository.php
│   └── adherentRepository.php
├── public/
│   ├── index.php
│   ├── login.php
│   ├── ouvrages.php
│   ├── prets.php
│   └── style.css
├── docker-compose.yml
└── README.md

## Lancement du projet

Démarrer les conteneurs Docker :

```bash
docker compose up -d --build
```

Accéder à l'application :

`http://localhost:8082/login.php`

Arrêter les conteneurs :

```bash
docker compose down
```

