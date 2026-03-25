# Déploiement

## Préparation
- Vérifier que `vendor/` est présent ou lancer `composer install`.
- Configurer les variables d'environnement de production.
- Importer `mediatekformation.sql` dans la base distante.

## Variables minimales
```env
APP_ENV=prod
APP_DEBUG=0
APP_SECRET=change_me
DATABASE_URL="mysql://user:password@host:3306/database"
```

## Étapes générales
1. Déployer les fichiers du projet sur un hébergeur PHP/MySQL.
2. Pointer le site vers le dossier public de Symfony.
3. Vérifier la connexion à la base.
4. Tester le front office.
5. Tester la connexion admin puis la déconnexion.

## Contrôles après mise en ligne
- Accueil accessible.
- Page formations accessible.
- Page playlists accessible.
- `/admin` accessible avec authentification.
- Ajout / modification / suppression fonctionnels dans le back office.
