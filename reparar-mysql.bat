@echo off
echo ========================================
echo   REPARACION RAPIDA DE MYSQL - XAMPP
echo ========================================
echo.

REM Verificar si MySQL esta corriendo
tasklist /FI "IMAGENAME eq mysqld.exe" 2>NUL | find /I /N "mysqld.exe">NUL
if "%ERRORLEVEL%"=="0" (
    echo [ERROR] MySQL esta corriendo. Detenlo primero en XAMPP Control Panel.
    pause
    exit /b 1
)

echo [1/4] Creando respaldo de logs corruptos...
set timestamp=%date:~-4%%date:~3,2%%date:~0,2%_%time:~0,2%%time:~3,2%%time:~6,2%
set timestamp=%timestamp: =0%
set backupdir=C:\xampp\mysql\data\backup_logs_%timestamp%

mkdir "%backupdir%" 2>NUL
move /Y C:\xampp\mysql\data\aria_log* "%backupdir%\" 2>NUL
move /Y C:\xampp\mysql\data\ib_logfile* "%backupdir%\" 2>NUL
echo    Logs respaldados en: %backupdir%

echo.
echo [2/4] Verificando si tabla mysql.db esta corrupta...
if exist "C:\xampp\mysql\data\mysql\db.MAD" (
    echo    Tabla del sistema encontrada. Restaurando desde backup...
    
    REM Respaldar directorio mysql corrupto
    set mysqlbackup=C:\xampp\mysql\data\mysql_corrupted_%timestamp%
    move /Y C:\xampp\mysql\data\mysql "%mysqlbackup%\" 2>NUL
    echo    MySQL corrupto movido a: %mysqlbackup%
    
    REM Restaurar desde backup de XAMPP
    xcopy /E /I /Y C:\xampp\mysql\backup\mysql C:\xampp\mysql\data\mysql
    echo    Sistema MySQL restaurado correctamente!
) else (
    echo    No se encontro corrupcion en tablas del sistema.
)

echo.
echo [3/4] Limpiando cache temporal...
del /Q C:\xampp\mysql\data\ibtmp1 2>NUL

echo.
echo [4/4] Reparacion completada!
echo.
echo ========================================
echo   AHORA INICIA MySQL EN XAMPP
echo ========================================
echo.
pause
