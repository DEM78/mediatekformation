# Sauvegarde et restauration de la base

## Sauvegarde
Le script [backup_database.ps1](/C:/Users/demoo/mediatekformation-master/scripts/backup_database.ps1) crée un fichier `.sql` horodaté.

Exemple :
```powershell
powershell -ExecutionPolicy Bypass -File .\scripts\backup_database.ps1 -HostName 127.0.0.1 -Port 3306 -Database mediatekformation -Username root -Password ""
```

## Planification
Sous Windows, programmer une tâche quotidienne dans le Planificateur de tâches qui exécute la commande ci-dessus.

## Restauration
Le script [restore_database.ps1](/C:/Users/demoo/mediatekformation-master/scripts/restore_database.ps1) réimporte un dump.

Exemple :
```powershell
powershell -ExecutionPolicy Bypass -File .\scripts\restore_database.ps1 -HostName 127.0.0.1 -Port 3306 -Database mediatekformation -Username root -Password "" -BackupFile ".\backups\mediatekformation-2026-03-25_18-00-00.sql"
```

## Recommandation
- Conserver plusieurs sauvegardes.
- Tester régulièrement une restauration sur une base de test.
