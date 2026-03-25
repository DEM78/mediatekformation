param(
    [string]$HostName = "127.0.0.1",
    [int]$Port = 3306,
    [string]$Database = "mediatekformation",
    [string]$Username = "root",
    [string]$Password = "",
    [Parameter(Mandatory = $true)]
    [string]$BackupFile
)

if (-not (Test-Path $BackupFile)) {
    throw "Fichier de sauvegarde introuvable : $BackupFile"
}

$env:MYSQL_PWD = $Password
try {
    Get-Content $BackupFile | mysql --host=$HostName --port=$Port --user=$Username $Database
    Write-Output "Restauration terminée depuis : $BackupFile"
} finally {
    Remove-Item Env:MYSQL_PWD -ErrorAction SilentlyContinue
}
