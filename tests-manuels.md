# BiblioTech — Journal de tests manuels

## Objectif

Vérifier le fonctionnement de l'application, la validation
des formulaires et les protections de sécurité.

## Résultats des tests
ID	Cas testé	Résultat attendu	Résultat obtenu si le test réussit
T01	Connexion PDO	Connexion réussie	✅ Connexion établie
T02	Identifiants valides	Accès à l'accueil	✅ Redirection réussie
T03	Identifiants invalides	Message d'erreur	✅ Connexion refusée
T04	Accès sans session	Redirection vers login	✅ Accès bloqué
T05	Déconnexion	Destruction de la session	✅ Session détruite
T06	Affichage des ouvrages	Liste des ouvrages	✅ Liste affichée
T07	Recherche par titre	Résultats correspondants	✅ Recherche fonctionnelle
T08	Recherche par auteur	Résultats correspondants	✅ Recherche fonctionnelle
T09	Recherche inexistante	Message informatif	✅ Message affiché
T10	Ajout d'un ouvrage	Enregistrement en base	✅ Ouvrage ajouté
T11	Modification d'un ouvrage	Mise à jour des données	✅ Ouvrage modifié
T12	Suppression d'un ouvrage	Suppression après confirmation	✅ Ouvrage supprimé
T13	Champ obligatoire vide	Refus du formulaire	✅ Formulaire rejeté
T14	ISBN invalide	Refus de l'ajout	✅ ISBN rejeté
T15	ISBN en double	Message d'erreur	✅ Doublon refusé
T16	Exemplaires négatifs	Refus de la valeur	✅ Valeur rejetée
T17	Affichage des catégories	Liste des catégories	✅ Catégories affichées
T18	Affichage des adhérents	Liste des adhérents	✅ Adhérents affichés
T19	Enregistrement d'un prêt	Création du prêt	✅ Prêt enregistré
T20	Calcul du retour prévu	Date de sortie + 14 jours	✅ Date correcte
T21	Affichage des prêts en cours	Liste des prêts actifs	✅ Liste affichée
T22	Retour d'un ouvrage	Date réelle enregistrée	✅ Retour enregistré
T23	Historique des prêts	Conservation des anciens prêts	✅ Historique conservé
T24	Protection XSS	Échappement des données HTML	✅ Texte affiché sans exécution HTML
T25	Protection SQL	Requêtes préparées	✅ Paramètres transmis séparément
T26	Protection CSRF	Refus d'un formulaire sans token valide	✅ Requête rejetée
T27	Arrêt de PostgreSQL	Message d'erreur simple	✅ Erreur technique masquée
T28	Journalisation	Enregistrement dans errors.log	✅ Erreur journalisée
T29	Protection des logs	Fichier inaccessible par URL	✅ Accès impossible
T30	Export SQL	Génération et restauration de la sauvegarde	✅ Export restauré

## Nouveaux tests (à exécuter et à remplir)

| ID | Cas testé | Résultat obtenu |
|---|---|---|
| T31 | Ajout, modification, suppression d'un adhérent | |
| T32 | Ajout, modification, suppression d'une catégorie | |
| T33 | Modification et suppression d'un prêt | |
| T34 | Prêt sans exemplaire ou adhérent suspendu : refusé | |
| T35 | Bibliothécaire : suppression et catégories refusées | |
| T36 | Restauration de export.sql sur une base vide | |
