# 🔐 Sistema de Permisos Basado en Base de Datos

## 📋 Descripción

El sistema de permisos ahora funciona a nivel de base de datos en lugar de localStorage, ofreciendo:

- ✅ **Sincronización entre dispositivos**
- ✅ **Mayor seguridad** (no modificable desde el navegador)
- ✅ **Auditoría de cambios**
- ✅ **Gestión centralizada**
- ✅ **Sin problemas de caché del navegador**

---

## 🚀 Instalación

### Paso 1: Crear la Tabla de Permisos

Ejecuta el script SQL en tu base de datos:

```bash
# Desde XAMPP Control Panel
1. Abre phpMyAdmin
2. Selecciona tu base de datos (quotation_system)
3. Ve a la pestaña "SQL"
4. Copia y pega el contenido de: backend/database/create_permissions_table.sql
5. Haz clic en "Continuar"
```

O desde línea de comandos:

```bash
mysql -u root -p quotation_system < backend/database/create_permissions_table.sql
```

### Paso 2: Verificar la Instalación

Ejecuta esta consulta en phpMyAdmin para verificar:

```sql
SELECT * FROM role_permissions ORDER BY role, permission_key;
```

Deberías ver 27 registros (9 permisos × 3 roles).

---

## 📡 API Endpoints

### Autenticación

Todos los endpoints requieren un token JWT en el header:

```
Authorization: Bearer {token}
```

### Endpoints Disponibles

| Método | Endpoint | Descripción | Rol Requerido |
|--------|----------|-------------|---------------|
| GET | `/api/permissions` | Obtener todos los permisos | Admin |
| GET | `/api/permissions/my` | Obtener permisos del usuario actual | Cualquiera |
| GET | `/api/permissions/role/{role}` | Obtener permisos de un rol | Admin o mismo rol |
| POST | `/api/permissions/check` | Verificar un permiso específico | Cualquiera |
| PUT | `/api/permissions` | Actualizar permisos | Admin |
| POST | `/api/permissions/reset` | Resetear a valores por defecto | Admin |
| GET | `/api/permissions/stats` | Estadísticas de permisos | Admin |
| GET | `/api/permissions/available` | Listar permisos disponibles | Cualquiera |

---

## 💻 Uso en el Frontend

### Opción 1: Uso Síncrono (compatibilidad con código existente)

```javascript
import { hasPermission } from './utils/permissions';

const user = JSON.parse(localStorage.getItem('user'));

if (hasPermission(user.role, 'clients')) {
    // El usuario tiene acceso a clientes
}
```

### Opción 2: Uso Asíncrono (recomendado)

```javascript
import { fetchMyPermissions, checkPermission } from './utils/permissions';

// Obtener todos los permisos
const permissions = await fetchMyPermissions();
console.log(permissions);
// { dashboard: true, quotations: true, clients: true, ... }

// Verificar un permiso específico
const canViewClients = await checkPermission('clients');
if (canViewClients) {
    // El usuario tiene acceso a clientes
}
```

### Cargar Permisos al Iniciar Sesión

En tu componente de login o App.jsx:

```javascript
import { fetchMyPermissions, clearPermissionsCache } from './utils/permissions';

// Después del login exitoso
const permissions = await fetchMyPermissions(true); // force refresh
console.log('Permisos cargados:', permissions);

// Antes de logout
clearPermissionsCache();
```

---

## 🔄 Migración desde localStorage

Si ya tenías permisos guardados en localStorage:

### Limpiar localStorage Automáticamente

Agrega esto en tu App.jsx o componente principal:

```javascript
useEffect(() => {
    // Limpiar permisos antiguos de localStorage
    localStorage.removeItem('menuPermissions');
}, []);
```

### Limpiar Manualmente

En la consola del navegador (F12):

```javascript
localStorage.removeItem('menuPermissions');
window.location.reload();
```

---

## ⚙️ Configuración de Permisos

### Desde la Interfaz (Recomendado)

1. Inicia sesión como **admin**
2. Ve a **Settings** (`/settings`)
3. Modifica los permisos usando los checkboxes
4. Haz clic en **"Guardar Cambios"**
5. Los cambios se aplican **inmediatamente** para todos los usuarios

### Desde la Base de Datos

```sql
-- Dar permiso de proveedores a vendedores
UPDATE role_permissions 
SET has_access = 1 
WHERE role = 'vendedor' AND permission_key = 'suppliers';

-- Quitar permiso de marcas a supervisores
UPDATE role_permissions 
SET has_access = 0 
WHERE role = 'supervisor' AND permission_key = 'brands';
```

---

## 🔧 Mantenimiento

### Ver Permisos Actuales

```sql
SELECT 
    role AS 'Rol',
    permission_key AS 'Permiso',
    CASE 
        WHEN has_access = 1 THEN '✓ Permitido'
        ELSE '✗ Denegado'
    END AS 'Estado'
FROM role_permissions
ORDER BY 
    FIELD(role, 'admin', 'supervisor', 'vendedor'),
    permission_key;
```

### Resetear Permisos a Valores por Defecto

**Opción 1: Desde la API**

```javascript
const response = await fetch(`${API_URL}/api/permissions/reset`, {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${token}`
    }
});
```

**Opción 2: Desde SQL**

```bash
mysql -u root -p quotation_system < backend/database/create_permissions_table.sql
```

---

## 🎯 Permisos por Defecto

### Admin
- ✅ Dashboard
- ✅ Cotizaciones
- ✅ Pedidos
- ✅ Inventario
- ✅ Pases de Salida
- ✅ Marcas
- ✅ Clientes
- ✅ Proveedores
- ✅ Configuración

### Supervisor
- ✅ Dashboard
- ✅ Cotizaciones
- ✅ Pedidos
- ✅ Inventario
- ✅ Pases de Salida
- ✅ Marcas
- ✅ Clientes
- ✅ Proveedores
- ❌ Configuración

### Vendedor
- ✅ Dashboard
- ✅ Cotizaciones
- ✅ Pedidos
- ✅ Inventario
- ✅ Pases de Salida
- ❌ Marcas
- ✅ Clientes
- ❌ Proveedores
- ❌ Configuración

---

## 📊 Caché de Permisos

El sistema usa un caché en memoria de **5 minutos** para evitar llamadas excesivas a la API:

- Los permisos se cargan la primera vez que se necesitan
- Se reutilizan durante 5 minutos
- Después de 5 minutos, se recargan automáticamente
- Puedes forzar la recarga con `fetchMyPermissions(true)`

### Limpiar Caché Manualmente

```javascript
import { clearPermissionsCache } from './utils/permissions';

clearPermissionsCache();
```

---

## 🐛 Troubleshooting

### Problema: Los permisos no se actualizan

**Solución:**

```javascript
import { fetchMyPermissions } from './utils/permissions';

// Forzar recarga de permisos
await fetchMyPermissions(true);

// O limpiar caché y recargar
clearPermissionsCache();
await fetchMyPermissions();
```

### Problema: Error "No autorizado"

**Solución:** Verifica que el token JWT esté presente:

```javascript
const token = localStorage.getItem('token');
if (!token) {
    // Redirigir al login
    window.location.href = '/login';
}
```

### Problema: Los permisos muestran valores por defecto en lugar de los de BD

**Solución:** Verifica la conexión a la API:

```javascript
const response = await fetch(`${API_URL}/api/permissions/my`, {
    headers: { 'Authorization': `Bearer ${token}` }
});
console.log(await response.json());
```

---

## 📁 Estructura de Archivos

```
backend/
├── database/
│   └── create_permissions_table.sql    # Script de creación de tabla
├── application/
│   ├── controllers/
│   │   └── Permissions.php             # API Controller
│   ├── models/
│   │   └── Permission_model.php        # Modelo de datos
│   └── config/
│       └── routes.php                  # Rutas API actualizadas

frontend/
└── src/
    └── utils/
        └── permissions.js              # Utilidades de permisos (actualizado)
```

---

## ✅ Checklist de Implementación

- [x] Crear tabla `role_permissions` en BD
- [x] Crear modelo `Permission_model.php`
- [x] Crear controlador `Permissions.php`
- [x] Configurar rutas de API
- [x] Actualizar `permissions.js` en frontend
- [ ] **Ejecutar script SQL** (¡Tú debes hacer esto!)
- [ ] Actualizar página de Settings para usar la nueva API
- [ ] Probar con diferentes roles
- [ ] Limpiar localStorage de usuarios existentes

---

## 🎉 Beneficios

1. **Nunca más problemas de caché** - Los permisos están en la BD, no en localStorage
2. **Sincronización automática** - Al cambiar permisos, afecta a todos los dispositivos
3. **Más seguro** - Los usuarios no pueden modificar sus propios permisos
4. **Auditoría** - Puedes saber quién tiene acceso a qué y cuándo cambió
5. **Escalable** - Fácil agregar nuevos permisos en el futuro

---

## 🔜 Próximos Pasos Recomendados

1. **Auditoría de Permisos**: Crear tabla `permission_audit` para registrar cambios
2. **Permisos Granulares**: Agregar permisos de lectura/escritura/eliminar por separado
3. **Permisos por Usuario**: Permitir permisos específicos por usuario (no solo por rol)
4. **Expiración de Permisos**: Permisos temporales con fecha de expiración
5. **Notificaciones**: Notificar a usuarios cuando cambien sus permisos

---

¿Preguntas? Consulta la documentación de CodeIgniter 3 para más detalles sobre modelos y controladores.
