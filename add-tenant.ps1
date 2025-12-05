# Script para agregar tenants a Windows hosts
# Uso: .\add-tenant.ps1 "nombre-del-tenant"
# Ejemplo: .\add-tenant.ps1 "foo"

param(
    [Parameter(Mandatory=$false)]
    [string]$tenantName = "foo",
    
    [Parameter(Mandatory=$false)]
    [string]$domain = "contasoft.test",
    
    [Parameter(Mandatory=$false)]
    [string]$ip = "127.0.0.1"
)

# Verificar si se ejecuta como Administrador
$isAdmin = ([Security.Principal.WindowsPrincipal] [Security.Principal.WindowsIdentity]::GetCurrent()).IsInRole([Security.Principal.WindowsBuiltInRole] "Administrator")

if (-not $isAdmin) {
    Write-Host "❌ Este script debe ejecutarse como Administrador" -ForegroundColor Red
    Write-Host "Por favor, abre PowerShell como Administrador y vuelve a intentar" -ForegroundColor Yellow
    exit 1
}

$hostsFile = "C:\Windows\System32\drivers\etc\hosts"
$fullDomain = "$tenantName.$domain"
$hostEntry = "$ip`t$fullDomain"

try {
    # Leer el archivo hosts
    $hostsContent = Get-Content $hostsFile -Raw

    # Verificar si ya existe
    if ($hostsContent -match [regex]::Escape($fullDomain)) {
        Write-Host "⚠️  $fullDomain ya existe en el archivo hosts" -ForegroundColor Yellow
    } else {
        # Agregar el nuevo entry
        Add-Content $hostsFile "`n$hostEntry"
        Write-Host "✓ $fullDomain agregado exitosamente" -ForegroundColor Green
    }

    # Limpiar caché DNS
    Write-Host "Limpiando caché DNS..." -ForegroundColor Cyan
    ipconfig /flushdns | Out-Null
    Write-Host "✓ Caché DNS limpiada" -ForegroundColor Green

    Write-Host ""
    Write-Host "═══════════════════════════════════════" -ForegroundColor Green
    Write-Host "✓ Configuración completada" -ForegroundColor Green
    Write-Host "═══════════════════════════════════════" -ForegroundColor Green
    Write-Host "Accede a: http://$fullDomain" -ForegroundColor Cyan
    Write-Host ""

} catch {
    Write-Host "❌ Error: $_" -ForegroundColor Red
    exit 1
}
