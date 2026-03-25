param(
    [string]$HostName = "127.0.0.1",
    [int]$Port = 3306,
    [string]$Database = "mediatekformation",
    [string]$Username = "root",
    [string]$Password = "",
    [string]$BackupDirectory = ".\\backups"
)

$timestamp = Get-Date -Format "yyyy-MM-dd_HH-mm-ss"
$backupPath = Join-Path $BackupDirectory "$Database-$timestamp.sql"

if (-not (Test-Path $BackupDirectory)) {
    New-Item -ItemType Directory -Path $BackupDirectory | Out-Null
}

$env:MYSQL_PWD = $Password
try {
    mysqldump --host=$HostName --port=$Port --user=$Username --databases $Database --default-character-set=utf8mb4 --result-file=$backupPath
    Write-Output "Sauvegarde créée : $backupPath"
} finally {
    Remove-Item Env:MYSQL_PWD -ErrorAction SilentlyContinue
}
