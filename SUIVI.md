# MédiathèqueConnect — Suivi du sprint POO

| Jour | Étape | Travail réalisé | Validation |
| --- | --- | --- | --- |
| Jour 1 | Conception | Démarrage vérifié sur `main` et `poo`. Branche `poo` créée à partir de `main`, qui reste inchangée. Deux diagrammes UML préparés. | À présenter au formateur |

## Vérification de l’application

Le 1er janvier 2027, les 20 contrôles dans Chromium ont réussi sur une copie de la base de test avec PHP 8.4 et PostgreSQL 18. La configuration Docker Compose a été vérifiée. Les services ont été lancés directement, sans moteur Docker.

- Sur `main`, les 11 contrôles couvrent notamment la connexion du responsable, le catalogue, les adhérents, les catégories, un prêt, son retour, l’historique et la déconnexion.
- Sur `poo`, les 9 contrôles couvrent notamment la connexion du bibliothécaire, la recherche par titre et par auteur, le message en l’absence de résultat et la consultation des prêts.

## Diagrammes à présenter au formateur

Les diagrammes décrivent la conception prévue pour les six user stories. Le catalogue de l’US-01 est déjà présent dans [catalogue.php](public/catalogue.php).

### 1. Cas d’utilisation

Le responsable dispose des droits du bibliothécaire et gère aussi les ouvrages.

[![Cas d’utilisation du bibliothécaire et du responsable](docs/cas-utilisation.png)](docs/cas-utilisation.png)

### 2. Classes

Chaque prêt relie un adhérent à un ouvrage. Les classes `Livre` et `Dvd` héritent de `Ouvrage` et définissent leur durée de prêt avec `getDureePret()`.

[![Classes, attributs, méthodes, relations et cardinalités](docs/classes.png)](docs/classes.png)

- [ ] Présenter les deux diagrammes au formateur et noter ses remarques.
