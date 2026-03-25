# Mediatekformation

## Contexte
Mediatekformation est une application Symfony 6.4 développée pour une chaîne de médiathèques afin de consulter des vidéos de formation et d'administrer le catalogue.

Le projet est structuré autour de plusieurs missions :
- création du front office
- création du back office
- ajout des tests
- préparation des outils techniques autour du projet

Ce README résume l'ensemble des missions, des tâches et des fonctionnalités réellement intégrées dans le code du dépôt.

---

## Mission 1 - Construire le front office

### Tâche 1 - Page d'accueil
**Demande :** afficher une page d'accueil présentant le site et les dernières formations publiées.

**Réalisé :** la page d'accueil affiche le texte de présentation, la bannière, le menu et les deux dernières formations.

**Fichiers principaux :**
- [src/Controller/AccueilController.php](/C:/Users/demoo/mediatekformation-master/src/Controller/AccueilController.php)
- [templates/pages/accueil.html.twig](/C:/Users/demoo/mediatekformation-master/templates/pages/accueil.html.twig)
- [templates/basefront.html.twig](/C:/Users/demoo/mediatekformation-master/templates/basefront.html.twig)

### Tâche 2 - Liste des formations
**Demande :** afficher les formations avec tri, filtre, playlist, catégories, date et miniature.

**Réalisé :** la liste des formations est accessible avec tri croissant/décroissant, filtre texte, filtre par catégorie et lien vers le détail.

**Fichiers principaux :**
- [src/Controller/FormationsController.php](/C:/Users/demoo/mediatekformation-master/src/Controller/FormationsController.php)
- [src/Repository/FormationRepository.php](/C:/Users/demoo/mediatekformation-master/src/Repository/FormationRepository.php)
- [templates/pages/formations.html.twig](/C:/Users/demoo/mediatekformation-master/templates/pages/formations.html.twig)

### Tâche 3 - Détail d'une formation
**Demande :** afficher le détail d'une formation avec vidéo, date, playlist, catégories et description.

**Réalisé :** une page détail formation est disponible depuis la liste et l'accueil.

**Fichiers principaux :**
- [src/Controller/FormationsController.php](/C:/Users/demoo/mediatekformation-master/src/Controller/FormationsController.php)
- [templates/pages/formation.html.twig](/C:/Users/demoo/mediatekformation-master/templates/pages/formation.html.twig)
- [src/Entity/Formation.php](/C:/Users/demoo/mediatekformation-master/src/Entity/Formation.php)

### Tâche 4 - Liste des playlists
**Demande :** afficher les playlists avec tri, filtre, catégories et accès au détail.

**Réalisé :** la liste des playlists affiche les catégories, le nombre de formations et le bouton d'accès au détail.

**Fichiers principaux :**
- [src/Controller/PlaylistsController.php](/C:/Users/demoo/mediatekformation-master/src/Controller/PlaylistsController.php)
- [src/Repository/PlaylistRepository.php](/C:/Users/demoo/mediatekformation-master/src/Repository/PlaylistRepository.php)
- [templates/pages/playlists.html.twig](/C:/Users/demoo/mediatekformation-master/templates/pages/playlists.html.twig)

### Tâche 5 - Détail d'une playlist
**Demande :** afficher les informations d'une playlist et la liste des formations qu'elle contient.

**Réalisé :** la page détail playlist affiche le nom, la description, les catégories, le nombre de formations et les formations rattachées.

**Fichiers principaux :**
- [src/Controller/PlaylistsController.php](/C:/Users/demoo/mediatekformation-master/src/Controller/PlaylistsController.php)
- [templates/pages/playlist.html.twig](/C:/Users/demoo/mediatekformation-master/templates/pages/playlist.html.twig)
- [src/Entity/Playlist.php](/C:/Users/demoo/mediatekformation-master/src/Entity/Playlist.php)

### Tâche 6 - Page des CGU
**Demande :** fournir une page de conditions générales d'utilisation accessible depuis le site.

**Réalisé :** une page dédiée aux CGU est présente et reliée au footer.

**Fichiers principaux :**
- [src/Controller/AccueilController.php](/C:/Users/demoo/mediatekformation-master/src/Controller/AccueilController.php)
- [templates/pages/cgu.html.twig](/C:/Users/demoo/mediatekformation-master/templates/pages/cgu.html.twig)
- [templates/basefront.html.twig](/C:/Users/demoo/mediatekformation-master/templates/basefront.html.twig)

---

## Mission 2 - Construire le back office

### Tâche 1 - Gérer les formations
**Demande :** créer le back office des formations avec liste, ajout, modification, suppression, tris, filtres et contrôles de saisie.

**Réalisé :** un back office complet a été ajouté pour gérer les formations, avec formulaire Symfony, validations, tris, filtres et suppression sécurisée.

**Fichiers principaux :**
- [src/Controller/AdminFormationController.php](/C:/Users/demoo/mediatekformation-master/src/Controller/AdminFormationController.php)
- [src/Form/FormationType.php](/C:/Users/demoo/mediatekformation-master/src/Form/FormationType.php)
- [templates/admin/formations.html.twig](/C:/Users/demoo/mediatekformation-master/templates/admin/formations.html.twig)
- [templates/admin/formation.form.html.twig](/C:/Users/demoo/mediatekformation-master/templates/admin/formation.form.html.twig)

### Tâche 2 - Gérer les playlists
**Demande :** créer le back office des playlists avec ajout, modification, suppression conditionnelle, tris et filtres.

**Réalisé :** la gestion admin des playlists a été ajoutée, avec blocage de suppression si des formations sont encore rattachées.

**Fichiers principaux :**
- [src/Controller/AdminPlaylistController.php](/C:/Users/demoo/mediatekformation-master/src/Controller/AdminPlaylistController.php)
- [src/Form/PlaylistType.php](/C:/Users/demoo/mediatekformation-master/src/Form/PlaylistType.php)
- [src/Repository/PlaylistRepository.php](/C:/Users/demoo/mediatekformation-master/src/Repository/PlaylistRepository.php)
- [templates/admin/playlists.html.twig](/C:/Users/demoo/mediatekformation-master/templates/admin/playlists.html.twig)
- [templates/admin/playlist.form.html.twig](/C:/Users/demoo/mediatekformation-master/templates/admin/playlist.form.html.twig)

### Tâche 3 - Gérer les catégories
**Demande :** créer une page d'administration des catégories avec ajout direct et suppression seulement si aucune formation n'est liée.

**Réalisé :** une page admin dédiée a été ajoutée avec mini formulaire, contrôle d'unicité du nom et suppression conditionnelle.

**Fichiers principaux :**
- [src/Controller/AdminCategorieController.php](/C:/Users/demoo/mediatekformation-master/src/Controller/AdminCategorieController.php)
- [src/Form/CategorieType.php](/C:/Users/demoo/mediatekformation-master/src/Form/CategorieType.php)
- [src/Repository/CategorieRepository.php](/C:/Users/demoo/mediatekformation-master/src/Repository/CategorieRepository.php)
- [templates/admin/categories.html.twig](/C:/Users/demoo/mediatekformation-master/templates/admin/categories.html.twig)

### Tâche 4 - Ajouter l'accès avec authentification
**Demande :** sécuriser le back office avec un accès administrateur unique, une page de connexion et une déconnexion.

**Réalisé :** la sécurité Symfony a été configurée avec login `/admin`, protection des routes admin et lien de déconnexion.

**Fichiers principaux :**
- [config/packages/security.yaml](/C:/Users/demoo/mediatekformation-master/config/packages/security.yaml)
- [src/Controller/SecurityController.php](/C:/Users/demoo/mediatekformation-master/src/Controller/SecurityController.php)
- [templates/security/login.html.twig](/C:/Users/demoo/mediatekformation-master/templates/security/login.html.twig)
- [templates/base.html.twig](/C:/Users/demoo/mediatekformation-master/templates/base.html.twig)
- [templates/baseadmin.html.twig](/C:/Users/demoo/mediatekformation-master/templates/baseadmin.html.twig)

---

## Mission 3 - Qualité, tests et documentation

### Tâche 1 - Gérer les tests
**Demande :** ajouter des tests unitaires, d'intégration et fonctionnels sur les règles métier, les repositories et les pages principales.

**Réalisé :** une base de tests complète a été ajoutée avec jeu de données dédié, tests PHPUnit et base SQLite de test.

**Fichiers principaux :**
- [tests/Support/DatabaseTestTrait.php](/C:/Users/demoo/mediatekformation-master/tests/Support/DatabaseTestTrait.php)
- [tests/Unit/FormationTest.php](/C:/Users/demoo/mediatekformation-master/tests/Unit/FormationTest.php)
- [tests/Integration/FormationTypeValidationTest.php](/C:/Users/demoo/mediatekformation-master/tests/Integration/FormationTypeValidationTest.php)
- [tests/Integration/Repository/RepositoryTest.php](/C:/Users/demoo/mediatekformation-master/tests/Integration/Repository/RepositoryTest.php)
- [tests/Functional/ApplicationTest.php](/C:/Users/demoo/mediatekformation-master/tests/Functional/ApplicationTest.php)
- [.env.test](/C:/Users/demoo/mediatekformation-master/.env.test)

### Tâche 2 - Créer la documentation technique
**Demande :** préparer une documentation technique centrée sur le code développé.

**Réalisé :** la structure de documentation a été préparée dans le projet avec un README propre et des notes techniques locales.

**Fichiers principaux :**
- [README.md](/C:/Users/demoo/mediatekformation-master/README.md)
- [docs/deployment_notes.md](/C:/Users/demoo/mediatekformation-master/docs/deployment_notes.md)
- [docs/backup_restore.md](/C:/Users/demoo/mediatekformation-master/docs/backup_restore.md)
- [docs/github_setup.md](/C:/Users/demoo/mediatekformation-master/docs/github_setup.md)

### Tâche 3 - Créer la documentation utilisateur
**Demande :** produire une vidéo courte de démonstration des fonctionnalités.

**Réalisé :** cette partie n'est pas codée dans le projet ; elle doit être produite manuellement en dehors du dépôt.

---

## Mission 4 - Préparer la mise en production

### Tâche 1 - Déployer le site
**Demande :** préparer la mise en ligne du site, de la base et de la documentation.

**Réalisé :** la préparation au déploiement a été documentée localement, avec les variables attendues et les vérifications à faire.

**Fichiers principaux :**
- [docs/deployment_notes.md](/C:/Users/demoo/mediatekformation-master/docs/deployment_notes.md)

### Tâche 2 - Sauvegarde et restauration de la BDD
**Demande :** mettre en place une sauvegarde automatisée et une restauration manuelle.

**Réalisé :** des scripts PowerShell de sauvegarde et de restauration ont été ajoutés, avec une documentation d'utilisation.

**Fichiers principaux :**
- [scripts/backup_database.ps1](/C:/Users/demoo/mediatekformation-master/scripts/backup_database.ps1)
- [scripts/restore_database.ps1](/C:/Users/demoo/mediatekformation-master/scripts/restore_database.ps1)
- [docs/backup_restore.md](/C:/Users/demoo/mediatekformation-master/docs/backup_restore.md)

### Tâche 3 - Déploiement continu
**Demande :** préparer une mise à jour automatique du projet à chaque push.

**Réalisé :** un workflow GitHub Actions a été ajouté pour exécuter automatiquement les tests à chaque push et pull request.

**Fichiers principaux :**
- [.github/workflows/php-tests.yml](/C:/Users/demoo/mediatekformation-master/.github/workflows/php-tests.yml)
- [docs/github_setup.md](/C:/Users/demoo/mediatekformation-master/docs/github_setup.md)

---

## Fonctionnalités intégrées dans le code

### Front office
- accueil avec dernières formations
- liste des formations avec tri et filtres
- détail d'une formation
- liste des playlists avec tri, filtres et nombre de formations
- détail d'une playlist avec liste des formations
- page CGU

### Back office
- connexion administrateur
- déconnexion
- gestion des formations
- gestion des playlists
- gestion des catégories

### Qualité et maintenance
- tests unitaires
- tests d'intégration
- tests fonctionnels
- scripts de sauvegarde et restauration
- workflow GitHub pour exécuter les tests

---

## Nettoyage et évolutions de code

### Nettoyage du code
**Demande :** corriger les points de qualité et d'accessibilité relevés dans le code développé.

**Réalisé :** plusieurs vues et classes ont été nettoyées avec ajout des `alt`, descriptions de tables, refactors simples et suppression de fichiers obsolètes.

**Fichiers principaux :**
- [src/Entity/Formation.php](/C:/Users/demoo/mediatekformation-master/src/Entity/Formation.php)
- [src/Entity/Playlist.php](/C:/Users/demoo/mediatekformation-master/src/Entity/Playlist.php)
- [src/Repository/PlaylistRepository.php](/C:/Users/demoo/mediatekformation-master/src/Repository/PlaylistRepository.php)
- [templates/basefront.html.twig](/C:/Users/demoo/mediatekformation-master/templates/basefront.html.twig)
- [templates/pages/accueil.html.twig](/C:/Users/demoo/mediatekformation-master/templates/pages/accueil.html.twig)
- [templates/pages/formations.html.twig](/C:/Users/demoo/mediatekformation-master/templates/pages/formations.html.twig)
- [templates/pages/playlists.html.twig](/C:/Users/demoo/mediatekformation-master/templates/pages/playlists.html.twig)
- [templates/pages/playlist.html.twig](/C:/Users/demoo/mediatekformation-master/templates/pages/playlist.html.twig)

### Nombre de formations par playlist
**Demande :** afficher le nombre de formations par playlist et permettre son tri.

**Réalisé :** le nombre de formations est affiché dans les listes de playlists et dans le détail d'une playlist, avec tri sur cette colonne.

**Fichiers principaux :**
- [src/Entity/Playlist.php](/C:/Users/demoo/mediatekformation-master/src/Entity/Playlist.php)
- [src/Repository/PlaylistRepository.php](/C:/Users/demoo/mediatekformation-master/src/Repository/PlaylistRepository.php)
- [templates/pages/playlists.html.twig](/C:/Users/demoo/mediatekformation-master/templates/pages/playlists.html.twig)
- [templates/pages/playlist.html.twig](/C:/Users/demoo/mediatekformation-master/templates/pages/playlist.html.twig)
- [templates/admin/playlists.html.twig](/C:/Users/demoo/mediatekformation-master/templates/admin/playlists.html.twig)

---

## Vérifications locales
- tests PHPUnit : OK
- templates Twig : OK
- routes front et back office : OK

Ce README synthétise ce qui a été intégré dans le code.
Les livrables manuels comme les captures, les vidéos, les bilans, le plan de tests final ou le PV de recette restent à produire en dehors du dépôt.
