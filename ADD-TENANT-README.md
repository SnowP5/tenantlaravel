# Script para Agregar Tenants

Este script automatiza la adición de dominios de tenants al archivo `hosts` de Windows.

## 📋 Requisitos

- Windows 10/11
- PowerShell
- Permisos de Administrador

## 🚀 Cómo usar

### 1. Habilitar la ejecución de scripts (Primera vez)

Abre PowerShell **como Administrador** y ejecuta:

```powershell
Set-ExecutionPolicy -ExecutionPolicy RemoteSigned -Scope CurrentUser
```

Escribe `Y` y presiona Enter.

### 2. Navegar a la carpeta del proyecto

```powershell
cd D:\Web\contasoft
```

### 3. Ejecutar el script

**Opción A: Con nombre de tenant personalizado**
```powershell
.\add-tenant.ps1 "foo"
```

**Opción B: Usando valores por defecto**
```powershell
.\add-tenant.ps1
```

Esto agregará `foo.contasoft.test` → `127.0.0.1`

### 4. Verificar

Abre en tu navegador:
```
http://foo.contasoft.test
```

## 📝 Ejemplos

```powershell
# Agregar tenant "empresa1"
.\add-tenant.ps1 "empresa1"

# Agregar tenant "cliente-xyz"
.\add-tenant.ps1 "cliente-xyz"

# Agregar tenant "demo"
.\add-tenant.ps1 "demo"
```

## ✅ Lo que hace el script

1. ✓ Verifica que se ejecute como Administrador
2. ✓ Agrega el dominio al archivo `C:\Windows\System32\drivers\etc\hosts`
3. ✓ Evita duplicados
4. ✓ Limpia la caché DNS de Windows automáticamente
5. ✓ Muestra mensajes de éxito/error

## 🔧 Personalizar dominio

Si quieres cambiar el dominio base (por defecto es `contasoft.test`):

```powershell
.\add-tenant.ps1 -tenantName "foo" -domain "miapp.test"
```

Esto agregará `foo.miapp.test`

## ❓ Solución de problemas

**Error: "cannot be loaded because running scripts is disabled"**
- Ejecuta: `Set-ExecutionPolicy -ExecutionPolicy RemoteSigned -Scope CurrentUser`

**Error: "Access Denied"**
- Abre PowerShell como Administrador

**El dominio no resuelve después de agregar**
- El script limpia automáticamente el caché DNS
- Si aún no funciona, reinicia tu navegador

## 📖 Información técnica

El script agrega líneas como esta al archivo `hosts`:

```
127.0.0.1    foo.contasoft.test
```

El archivo `hosts` se encuentra en:
```
C:\Windows\System32\drivers\etc\hosts
```

Puedes editarlo manualmente si lo necesitas.
