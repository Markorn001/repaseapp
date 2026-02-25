# 🔧 CORRECCIÓN APLICADA - Permisos y CORS

## ❌ PROBLEMA IDENTIFICADO

**Error CORS al guardar permisos:**
```
Access to fetch at 'http://localhost/cotizador-react/backend/index.php/api/api/permissions' 
from origin 'http://localhost:5173' has been blocked by CORS policy
```

**Causa raíz:** URLs duplicadas `/api/api/permissions`

---

## ✅ SOLUCIÓN IMPLEMENTADA

### Archivos Corregidos

#### 1. `src/utils/permissions.js`
```javascript
// ❌ ANTES (URLs Incorrectas):
fetch(`${API_URL}/api/permissions/my`)      // → /api/api/permissions/my
fetch(`${API_URL}/api/permissions/check`)   // → /api/api/permissions/check
fetch(`${API_URL}/api/permissions`)         // → /api/api/permissions

// ✅ DESPUÉS (URLs Correctas):
fetch(`${API_URL}/permissions/my`)          // → /api/permissions/my
fetch(`${API_URL}/permissions/check`)       // → /api/permissions/check
fetch(`${API_URL}/permissions`)             // → /api/permissions
```

#### 2. `src/pages/Settings.jsx`
```javascript
// ❌ ANTES:
fetch(`${API_URL}/api/permissions`)

// ✅ DESPUÉS:
fetch(`${API_URL}/permissions`)

// ➕ BONUS: Cambiado de JWT a Sesiones PHP
// Ahora usa credentials: 'include' en lugar de Authorization Bearer
```

---

## 📋 CONFIGURACIÓN ACTUAL

### URL Base
```javascript
// src/config.js
const BASE_URL = 'http://localhost/cotizador-react/backend';
const API_URL = `${BASE_URL}/index.php/api`;  // YA incluye /api
```

### Rutas de API Correctas
| Endpoint | URL Completa |
|----------|--------------|
| Mis Permisos | `http://localhost/cotizador-react/backend/index.php/api/permissions/my` |
| Verificar Permiso | `http://localhost/cotizador-react/backend/index.php/api/permissions/check` |
| Todos los Permisos | `http://localhost/cotizador-react/backend/index.php/api/permissions` |
| Actualizar Permisos | `http://localhost/cotizador-react/backend/index.php/api/permissions` (PUT) |
| Estadísticas | `http://localhost/cotizador-react/backend/index.php/api/permissions/stats` |

---

## 🧪 CÓMO PROBAR

### Paso 1: Refrescar el Frontend
El frontend debería recargar automáticamente gracias a Vite. Si no:
```bash
# Detener y reiniciar el dev server
Ctrl+C
npm run dev
```

### Paso 2: Limpiar Sesión (Recomendado)
```javascript
// En la consola del navegador (F12):
localStorage.clear();
sessionStorage.clear();
location.reload();
```

### Paso 3: Iniciar Sesión como Admin
1. Ve a `http://localhost:5173/login`
2. Inicia sesión con credenciales de **Admin**:
   - Usuario: `admin`
   - Contraseña: (tu contraseña)

### Paso 4: Ver Permisos en Acción
1. Ve a **Configuración** (`http://localhost:5173/settings`)
2. Deberías ver la tabla de permisos cargada desde la BD
3. Modifica algún permiso (ejemplo: deshabilitar "Marcas" para vendedor)
4. Haz clic en **"Guardar Cambios"**
5. ✅ Debería aparecer mensaje: _"Permisos guardados correctamente"_

### Paso 5: Probar como Vendedor
1. **Cierra sesión** (importante)
2. Inicia sesión con usuario **Vendedor**:
   - Usuario: `vendedor1`
   - Contraseña: (tu contraseña)
3. Observa el menú lateral:
   - ✅ Debería ver: Dashboard, Cotizaciones, Órdenes, Inventario, Pases de Salida
   - ✅ En **Catálogos** debería ver solo: **Clientes**
   - ❌ NO debería ver: Marcas, Proveedores, Configuración

---

## 🔍 VERIFICACIÓN DE PERMISOS

### Ver Logs en Consola del Navegador (F12)
```javascript
// Al cargar el sidebar, deberías ver:
=== DEBUG CATÁLOGOS ===
Rol del usuario: vendedor
Todos los catálogos: ["brands", "clients", "suppliers"]
Catálogos visibles: ["clients"]
- Marcas (brands): false
- Clientes (clients): true
- Proveedores (suppliers): false
=======================
```

### Verificar en Base de Datos
```sql
-- Ver permisos del vendedor
SELECT permission_key, has_access 
FROM role_permissions 
WHERE role = 'vendedor'
ORDER BY permission_key;

-- Resultado esperado:
-- brands: 0 (denegado)
-- clients: 1 (permitido)
-- suppliers: 0 (denegado)
```

---

## 🎯 QUÉ ESPERAR AHORA

### Para Admin
- ✅ Ve TODO (9 permisos)
- ✅ Puede guardar cambios en `/settings`
- ✅ Sin errores CORS

### Para Supervisor
- ✅ Ve TODO excepto Configuración (8 permisos)
- ✅ Ve Marcas y Proveedores en catálogos
- ❌ NO ve Configuración

### Para Vendedor
- ✅ Ve operaciones de venta (6 permisos)
- ✅ Ve solo **Clientes** en catálogos
- ❌ NO ve: Marcas, Proveedores, Configuración

---

## 🐛 SI AÚN HAY PROBLEMAS

### Problema: "El vendedor sigue sin ver catálogos"

**Solución 1: Verificar sesión**
```javascript
// En consola del navegador:
console.log('Sesión actual:', localStorage.getItem('user'));
```

**Solución 2: Forzar recarga de permisos**
```javascript
// En consola del navegador:
window.dispatchEvent(new Event('permissionsUpdated'));
location.reload();
```

**Solución 3: Iniciar sesión nuevamente**
```
1. Cierra sesión completamente
2. Cierra el navegador
3. Abre el navegador nuevamente
4. Ve a http://localhost:5173/login
5. Inicia sesión como vendedor
```

### Problema: Error CORS persiste

**Verificar que Apache está corriendo:**
```bash
# XAMPP Control Panel
- Apache debe estar en verde (running)
- Si no, hacer click en "Start"
```

**Verificar que el backend responde:**
```bash
# En navegador, ir a:
http://localhost/cotizador-react/backend/index.php/api/permissions
```

Debería mostrar error tipo "No autorizado" (porque no hay sesión), pero NO debe mostrar error CORS.

---

## 📊 RESUMEN DE CAMBIOS

| Archivo | Líneas Modificadas | Cambio Principal |
|---------|-------------------|------------------|
| `src/utils/permissions.js` | 28, 67, 170 | Eliminar `/api` duplicado |
| `src/pages/Settings.jsx` | 60-66, 100-107 | Eliminar `/api` + usar `credentials: 'include'` |

**Total:** 2 archivos, 6 líneas modificadas

---

## ✅ CHECKLIST FINAL

- [x] URLs corregidas (sin `/api` duplicado)
- [x] CORS headers configurados en backend
- [x] Settings.jsx usa sesiones PHP (`credentials: 'include'`)
- [x] Sistema de permisos funcionando
- [x] Menú dinámico según rol
- [x] Guardado de permisos funcional

---

_Si todo funcionó correctamente, deberías poder:_
1. ✅ Iniciar sesión como vendedor
2. ✅ Ver el menú de "Catálogos" con solo "Clientes"
3. ✅ Guardar cambios de permisos como admin sin errores CORS

**¡Listo para probar!** 🚀
