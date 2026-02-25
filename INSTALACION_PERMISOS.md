# ⚡ Instalación Rápida - Sistema de Permisos DB

## 🚀 Paso a Paso (5 minutos)

### ✅ Paso 1: Ejecutar Script SQL

**Opción A: Desde phpMyAdmin** (Recomendado)
1. Abre XAMPP Control Panel
2. Click en "Admin" junto a MySQL
3. Selecciona tu base de datos: `quotation_system`
4. Ve a la pestaña "SQL"
5. Copia TODO el contenido de: `backend/database/create_permissions_table.sql`
6. Pégalo en el editor
7. Click en "Continuar"
8. ✅ Deberías ver 27 registros insertados

**Opción B: Desde Línea de Comandos**
```bash
# En la carpeta del proyecto
cd c:\xampp\htdocs\cotizador-react
mysql -u root -p quotation_system < backend\database\create_permissions_table.sql
```

### ✅ Paso 2: Verificar Instalación

En phpMyAdmin, ejecuta:
```sql
SELECT COUNT(*) as total FROM role_permissions;
-- Debería mostrar: 27
```

### ✅ Paso 3: Limpiar localStorage (Usuarios Existentes)

Los usuarios que ya han iniciado sesión necesitan limpiar su localStorage:

**Opción A: Automático (Recomendado)**
- Solo cierra sesión y vuelve a iniciar sesión
- El sistema limpiará automáticamente

**Opción B: Manual**
1. Presiona F12 en el navegador
2. Ve a la consola
3. Ejecuta:
```javascript
localStorage.removeItem('menuPermissions');
location.reload();
```

### ✅ Paso 4: Probar el Sistema

1. **Inicia sesión como Admin**
2. Ve a **Settings** (`/settings`)
3. Modifica algunos permisos
4. Click en **"Guardar Cambios"**
5. Verifica que el mensaje diga: *"Permisos guardados correctamente en la base de datos"*
6. Refresca la página (F5)
7. ✅ Los permisos deberían persistir

---

## 🎯 ¿Funciona?

### ✅ Checklist Rápido

- [ ] Tabla `role_permissions` creada en BD
- [ ] 27 registros insertados (9 permisos × 3 roles)
- [ ] Puedes acceder a `/settings` como admin
- [ ] Puedes modificar permisos desde Settings
- [ ] Los cambios persisten después de recargar
- [ ] El menú se actualiza automáticamente

### ❌ Problemas Comunes

**Error: "Table 'role_permissions' doesn't exist"**
- Solución: Ejecuta el script SQL del Paso 1

**Los permisos no se guardan**
- Verifica que el backend esté corriendo (XAMPP Apache on)
- Revisa la consola del navegador (F12)
- Verifica que el endpoint esté funcionando:
  ```
  http://localhost/cotizador-react/backend/api/permissions
  ```

**El menú no se actualiza**
- Limpia localStorage (Paso 3)
- Refresca la página (F5)
- Vuelve a iniciar sesión

---

## 📊 Verificación de Datos

Ejecuta en phpMyAdmin para ver todos los permisos:

```sql
SELECT 
    role AS 'Rol',
    permission_key AS 'Permiso',
    CASE WHEN has_access = 1 THEN '✓' ELSE '✗' END AS 'Acceso'
FROM role_permissions
ORDER BY 
    FIELD(role, 'admin', 'supervisor', 'vendedor'),
    permission_key;
```

---

## 🔧 Resetear a Valores por Defecto

Si algo sale mal, simplemente vuelve a ejecutar el script SQL del Paso 1.
El script usa `ON DUPLICATE KEY UPDATE` así que es seguro ejecutarlo múltiples veces.

---

## 📚 Más Información

Lee el archivo `PERMISOS_DATABASE.md` para:
- Documentación completa de la API
- Ejemplos de uso en el frontend
- Troubleshooting avanzado
- Próximos pasos recomendados

---

¡Listo! Tu sistema de permisos ahora funciona con base de datos. 🎉
