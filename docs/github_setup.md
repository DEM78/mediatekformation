# Préparation GitHub

## Dépôt
- Vérifier que `.env.local` n'est pas versionné.
- Vérifier qu'aucun mot de passe n'est présent dans `.env`.
- Commiter uniquement le code source, les tests et la documentation.

## CI GitHub
Le workflow [php-tests.yml](/C:/Users/demoo/mediatekformation-master/.github/workflows/php-tests.yml) exécute les tests PHPUnit à chaque push et pull request.

## Secrets à prévoir si un déploiement distant est ajouté plus tard
- `FTP_SERVER`
- `FTP_USERNAME`
- `FTP_PASSWORD`
- `APP_SECRET`
- `DATABASE_URL`
