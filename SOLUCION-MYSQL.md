# 🚨 SOLUCIÓN RÁPIDA: MySQL no inicia después de reinicio forzado

## ⚡ Método Rápido (1 minuto)

### Pasos:
1. **Detén MySQL** en XAMPP Control Panel (si está intentando iniciar)
2. **Ejecuta el script de reparación**:
   - Ve a: `c:\xampp\htdocs\cotizador-react\`
   - Doble clic en: `reparar-mysql.bat`
   - El script hará todo automáticamente
3. **Inicia MySQL** en XAMPP Control Panel
4. ✅ Listo!

---

## 📝 Qué hace el script automáticamente:

1. ✅ Respalda logs corruptos (aria_log, ib_logfile)
2. ✅ Detecta tablas del sistema corruptas
3. ✅ Restaura desde backup de XAMPP
4. ✅ Limpia cache temporal

---

## 🛡️ PREVENCIÓN: Evita que pase de nuevo

### Antes de reiniciar tu PC, SIEMPRE:

**Opción A - Manual (15 segundos):**
```
1. Abre XAMPP Control Panel
2. Click en "Stop" en Apache
3. Click en "Stop" en MySQL
4. Espera que cambien a gris
5. Ahora sí reinicia
```

**Opción B - Automático:**
Instala MySQL como servicio:
1. En XAMPP Control Panel
2. Click en la "X" junto a MySQL
3. Permite el proceso como administrador
4. Ahora Windows lo cerrará correctamente siempre

---

## ❓ Si el script no funciona:

Ejecuta manualmente en PowerShell:
```powershell
# 1. Respaldar logs
$timestamp = Get-Date -Format "yyyyMMdd_HHmmss"
$backupDir = "C:\xampp\mysql\data\backup_logs_$timestamp"
New-Item -ItemType Directory -Path $backupDir -Force
Move-Item C:\xampp\mysql\data\aria_log* $backupDir -Force
Move-Item C:\xampp\mysql\data\ib_logfile* $backupDir -Force

# 2. Restaurar sistema MySQL
$mysqlBackup = "C:\xampp\mysql\data\mysql_corrupted_$timestamp"
Move-Item C:\xampp\mysql\data\mysql $mysqlBackup -Force
Copy-Item C:\xampp\mysql\backup\mysql C:\xampp\mysql\data\mysql -Recurse -Force

# 3. Iniciar MySQL en XAMPP
```

---

## 📞 Contacto

Si nada funciona, guarda estos archivos para revisión:
- `C:\xampp\mysql\data\mysql_error.log`
- Los directorios `backup_logs_*` y `mysql_corrupted_*`
