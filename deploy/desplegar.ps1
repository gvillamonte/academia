<#
.SYNOPSIS
    Script de despliegue automático por SSH/SCP para Academia CIP (WEB + API + CMS) hacia Ubuntu Server.

.DESCRIPTION
    Empaqueta únicamente los archivos de producción (excluyendo html/, .git/, .env y videos .mp4 por defecto),
    verifica sintaxis PHP local, sube el paquete por SCP al servidor 18.218.198.106 y aplica la actualización
    preservando .env y los archivos subidos en web/uploads/.

.EXAMPLE
    .\deploy\desplegar.ps1 -KeyPath "C:\llaves\academia.pem"

.EXAMPLE
    .\deploy\desplegar.ps1 -User ubuntu -Port 22 -KeyPath "C:\llaves\academia.pem" -SyncDatabase -ConfigureApache

.EXAMPLE
    .\deploy\desplegar.ps1 -DryRun
#>

[CmdletBinding()]
param(
    [string]$ServerIp = "18.218.198.106",
    [string]$User = "ubuntu",
    [int]$Port = 22,
    [string]$KeyPath = "D:\LLAVES_EC2\clavePEM.pem",
    [string]$RemotePath = "/var/www/academy",
    [switch]$SyncDatabase,
    [switch]$ConfigureApache,
    [switch]$IncludeVideos,
    [switch]$SkipLint,
    [switch]$DryRun
)

$ErrorActionPreference = "Stop"

function Write-Step([string]$Msg) {
    Write-Host ""
    Write-Host "==> $Msg" -ForegroundColor Cyan
}

function Write-Ok([string]$Msg) {
    Write-Host "  [OK] $Msg" -ForegroundColor Green
}

function Write-Warn([string]$Msg) {
    Write-Host "  [AVISO] $Msg" -ForegroundColor Yellow
}

function Write-Fail([string]$Msg) {
    Write-Host "  [ERROR] $Msg" -ForegroundColor Red
}

# 1. Resolver rutas del proyecto
$ProjectRoot = Split-Path -Parent $PSScriptRoot
$Timestamp = Get-Date -Format "yyyyMMdd-HHmmss"
$ArchiveName = "academy-deploy-$Timestamp.tar.gz"
$LocalArchive = Join-Path $env:TEMP $ArchiveName
$RemoteArchive = "/tmp/$ArchiveName"

Write-Host "============================================================" -ForegroundColor DarkRed
Write-Host "  DESPLIEGUE ACADEMIA CIP E-LEARNING -> $User@${ServerIp}:$Port" -ForegroundColor White
Write-Host "  Destino remoto: $RemotePath" -ForegroundColor Gray
Write-Host "============================================================" -ForegroundColor DarkRed

# 2. Verificar herramientas necesarias en Windows
Write-Step "Verificando herramientas locales (ssh, scp, tar)"
foreach ($tool in @("ssh", "scp", "tar")) {
    if (-not (Get-Command $tool -ErrorAction SilentlyContinue)) {
        Write-Fail "No se encontró '$tool' en el PATH. Instala OpenSSH Client / Git for Windows."
        exit 1
    }
}
Write-Ok "ssh, scp y tar disponibles."

# 3. Resolver llave .pem de AWS EC2 automáticamente o pedirla si no se indicó -KeyPath
if ([string]::IsNullOrWhiteSpace($KeyPath)) {
    $pemCandidates = @(
        (Join-Path $PSScriptRoot "*.pem"),
        (Join-Path $ProjectRoot "*.pem"),
        (Join-Path $env:USERPROFILE ".ssh\*.pem"),
        (Join-Path $env:USERPROFILE "Downloads\*.pem"),
        (Join-Path $env:USERPROFILE "Desktop\*.pem")
    )
    foreach ($pattern in $pemCandidates) {
        $found = Get-ChildItem -Path $pattern -ErrorAction SilentlyContinue | Sort-Object LastWriteTime -Descending | Select-Object -First 1
        if ($found) {
            $KeyPath = $found.FullName
            break
        }
    }
}

if ([string]::IsNullOrWhiteSpace($KeyPath) -and -not $DryRun) {
    Write-Warn "No se encontró automáticamente un archivo .pem."
    $inputKey = Read-Host "Pega o arrastra aqui la ruta de tu archivo .pem (Enter para continuar sin .pem)"
    if (-not [string]::IsNullOrWhiteSpace($inputKey)) {
        $KeyPath = $inputKey.Trim().Trim('"').Trim("'")
    }
}

if (-not [string]::IsNullOrWhiteSpace($KeyPath)) {
    $KeyPath = $KeyPath.Trim().Trim('"').Trim("'")
    if (-not (Test-Path $KeyPath)) {
        Write-Fail "La llave .pem especificada no existe: $KeyPath"
        exit 1
    }
    Write-Ok "Usando llave .pem: $KeyPath"

    if (-not $DryRun -and $KeyPath.ToLower().EndsWith(".pem")) {
        Write-Step "Asegurando permisos seguros de Windows (icacls) en la llave .pem"
        & icacls $KeyPath /inheritance:r /remove:g "*S-1-5-11" "*S-1-5-32-545" "*S-1-1-0" /grant:r "$($env:USERNAME):(R)" | Out-Null
        if ($LASTEXITCODE -eq 0) {
            Write-Ok "Permisos de $KeyPath restringidos solo a $env:USERNAME (requerido por OpenSSH)."
        } else {
            Write-Warn "No se pudieron ajustar permisos con icacls; si OpenSSH indica permisos abiertos, ejecuta PowerShell como usuario propietario del archivo."
        }
    }
} else {
    Write-Warn "Sin archivo .pem detectado (pasa -KeyPath `"C:\ruta\tu-llave.pem`" al ejecutar)."
}

# 4. Validación rápida de sintaxis PHP antes de desplegar
if (-not $SkipLint -and (Get-Command php -ErrorAction SilentlyContinue)) {
    Write-Step "Validando sintaxis PHP local (api/, cms/, web/)"
    $phpFiles = Get-ChildItem -Path (Join-Path $ProjectRoot "api"), (Join-Path $ProjectRoot "cms"), (Join-Path $ProjectRoot "web") -Recurse -Filter *.php -ErrorAction SilentlyContinue |
        Where-Object { $_.FullName -notmatch "\\vendor\\" }
    $lintErrors = 0
    foreach ($file in $phpFiles) {
        $res = & php -l $file.FullName 2>&1
        if ($LASTEXITCODE -ne 0) {
            Write-Fail "$($file.FullName): $res"
            $lintErrors++
        }
    }
    if ($lintErrors -gt 0) {
        Write-Fail "Se encontraron $lintErrors error(es) de sintaxis PHP. Despliegue cancelado."
        exit 1
    }
    Write-Ok "$($phpFiles.Count) archivos PHP verificados sin errores."
} elseif ($SkipLint) {
    Write-Warn "Validación PHP omitida (-SkipLint)."
}

# 5. Empaquetar archivos de producción (excluyendo html/, .git/, .env, logs y videos)
Write-Step "Empaquetando proyecto para producción ($ArchiveName)"
$itemsToInclude = @("web", "api", "cms", "database", "deploy", ".env.example", ".gitignore") |
    Where-Object { Test-Path (Join-Path $ProjectRoot $_) }

$tarExcludes = @(
    "--exclude=.git",
    "--exclude=.env",
    "--exclude=html",
    "--exclude=*.log",
    "--exclude=php_error_log",
    "--exclude=*.pem",
    "--exclude=*.ppk",
    "--exclude=web/tests"
)
if (-not $IncludeVideos) {
    $tarExcludes += "--exclude=*.mp4"
    $tarExcludes += "--exclude=*.mov"
}

if ($DryRun) {
    Write-Warn "Modo -DryRun activo. Se incluirían: $($itemsToInclude -join ', ')"
    Write-Warn "Exclusiones: $($tarExcludes -join ' ')"
    Write-Ok "Simulación completada sin subir archivos ni modificar el servidor."
    exit 0
}

Push-Location $ProjectRoot
try {
    $tarArgs = @("-czf", $LocalArchive) + $tarExcludes + $itemsToInclude
    & tar @tarArgs
    if ($LASTEXITCODE -ne 0 -or -not (Test-Path $LocalArchive)) {
        Write-Fail "Falló la creación del paquete tar.gz."
        exit 1
    }
} finally {
    Pop-Location
}

$sizeMb = [math]::Round((Get-Item $LocalArchive).Length / 1MB, 2)
Write-Ok "Paquete creado: $LocalArchive ($sizeMb MB)"

# 6. Verificar conectividad TCP al puerto SSH
Write-Step "Verificando conectividad SSH a ${ServerIp}:$Port"
try {
    $tcp = New-Object System.Net.Sockets.TcpClient
    $async = $tcp.BeginConnect($ServerIp, $Port, $null, $null)
    $connected = $async.AsyncWaitHandle.WaitOne(5000, $false)
    $tcp.Close()
} catch {
    $connected = $false
}

if (-not $connected) {
    Write-Fail "No se pudo conectar a ${ServerIp}:$Port (tiempo agotado)."
    Write-Host "  Revisa en AWS EC2 -> Security Groups -> Inbound Rules que el puerto TCP $Port permita tu IP actual." -ForegroundColor Yellow
    Remove-Item $LocalArchive -Force -ErrorAction SilentlyContinue
    exit 1
}
Write-Ok "Puerto $Port accesible en $ServerIp."

# Preparar argumentos comunes de SSH y SCP
$sshBaseArgs = @(
    "-p", "$Port",
    "-o", "StrictHostKeyChecking=accept-new",
    "-o", "ConnectTimeout=10"
)
$scpBaseArgs = @(
    "-P", "$Port",
    "-o", "StrictHostKeyChecking=accept-new",
    "-o", "ConnectTimeout=10"
)
if (-not [string]::IsNullOrWhiteSpace($KeyPath)) {
    $sshBaseArgs += @("-i", $KeyPath)
    $scpBaseArgs += @("-i", $KeyPath)
}

$targetHost = "$User@$ServerIp"

# 7. Subir paquete por SCP
Write-Step "Subiendo actualización por SCP a ${targetHost}:$RemoteArchive"
try {
    $scpArgs = $scpBaseArgs + @($LocalArchive, "${targetHost}:$RemoteArchive")
    & scp @scpArgs
    if ($LASTEXITCODE -ne 0) {
        Write-Fail "Error al subir el paquete por SCP (código $LASTEXITCODE)."
        exit 1
    }
    Write-Ok "Paquete subido correctamente."

    # 8. Ejecutar despliegue remoto por SSH
    Write-Step "Aplicando actualización y permisos en $RemotePath"

    $syncDbFlag = if ($SyncDatabase) { "1" } else { "0" }
    $configApacheFlag = if ($ConfigureApache) { "1" } else { "0" }

    $remoteScript = @"
set -e
echo "[REMOTO] Preparando directorio $RemotePath..."
sudo mkdir -p "$RemotePath" "$RemotePath/web/uploads/attachments"

if [ -f "$RemotePath/.env" ]; then
    echo "[REMOTO] Respaldando .env existente..."
    sudo cp "$RemotePath/.env" "/tmp/academy-env-backup-$Timestamp"
fi

echo "[REMOTO] Extrayendo archivos actualizados..."
sudo tar -xzf "$RemoteArchive" -C "$RemotePath"

if [ -f "/tmp/academy-env-backup-$Timestamp" ]; then
    sudo mv "/tmp/academy-env-backup-$Timestamp" "$RemotePath/.env"
elif [ ! -f "$RemotePath/.env" ] && [ -f "$RemotePath/.env.example" ]; then
    echo "[REMOTO] Creando .env inicial desde .env.example (recuerda ajustar credenciales de producción)..."
    sudo cp "$RemotePath/.env.example" "$RemotePath/.env"
fi

echo "[REMOTO] Ajustando propietario y permisos www-data..."
sudo chown -R www-data:www-data "$RemotePath"
sudo find "$RemotePath" -type d -exec chmod 755 {} \;
sudo find "$RemotePath" -type f -exec chmod 644 {} \;
sudo mkdir -p "$RemotePath/web/uploads/attachments"
sudo chmod -R 775 "$RemotePath/web/uploads"
if [ -f "$RemotePath/.env" ]; then
    sudo chmod 640 "$RemotePath/.env"
fi

if [ "$syncDbFlag" = "1" ]; then
    echo "[REMOTO] Respaldando y sincronizando base de datos dbacademiacip..."
    sudo mkdir -p /var/backups/academy
    if sudo mysql -e "USE dbacademiacip;" >/dev/null 2>&1; then
        sudo sh -c "mysqldump dbacademiacip > /var/backups/academy/dbacademiacip-$Timestamp.sql" || true
        echo "[REMOTO] Respaldo guardado en /var/backups/academy/dbacademiacip-$Timestamp.sql"
    fi
    sudo mysql < "$RemotePath/database/dbacademiacip.sql"
    echo "[REMOTO] Base de datos dbacademiacip importada."
fi

if [ "$configApacheFlag" = "1" ]; then
    echo "[REMOTO] Configurando VirtualHosts de Apache2..."
    sudo cp "$RemotePath/deploy/apache-ubuntu.conf" /etc/apache2/sites-available/academy.conf
    sudo a2enmod rewrite headers >/dev/null
    sudo a2dissite 000-default.conf >/dev/null 2>&1 || true
    sudo a2ensite academy.conf >/dev/null
    sudo apache2ctl configtest
    sudo systemctl reload apache2
    echo "[REMOTO] Apache2 recargado correctamente."
fi

rm -f "$RemoteArchive"
echo "[REMOTO] Verificación final de Apache:"
sudo systemctl is-active apache2 || true
echo "[REMOTO] Despliegue finalizado exitosamente."
"@

    # Asegurar saltos de línea Unix (LF) para bash remoto
    $remoteScriptLf = $remoteScript -replace "`r`n", "`n"
    $sshArgs = $sshBaseArgs + @($targetHost, "bash -s")
    $remoteScriptLf | & ssh @sshArgs
    if ($LASTEXITCODE -ne 0) {
        Write-Fail "Falló la ejecución remota por SSH (código $LASTEXITCODE)."
        exit 1
    }

    Write-Host ""
    Write-Ok "¡Actualización desplegada con éxito en $ServerIp ($RemotePath)!"
} finally {
    if (Test-Path $LocalArchive) {
        Remove-Item $LocalArchive -Force -ErrorAction SilentlyContinue
    }
}
