# 🔐 Sistema de Permisos por Rol - Clientes

## ✅ Implementación Completada

### 📋 Funcionalidad:

Los usuarios con rol **"vendedor"** ahora solo pueden ver, editar y eliminar **sus propios clientes** (los que ellos crearon).

Los usuarios con rol **"admin"** o **"supervisor"** pueden ver y gestionar **todos los clientes** del sistema.

---

## 🎯 Reglas Implementadas:

### **1️⃣ Ver Clientes (`GET /api/clients`)**

#### **Vendedor:**
- ✅ Solo ve los clientes que él mismo registró
- ✅ Filtra automáticamente por `user_id`

#### **Admin/Supervisor:**
- ✅ Ve **todos** los clientes del sistema
- ✅ Incluye información de qué vendedor registró cada cliente

---

### **2️⃣ Ver Cliente Individual (`GET /api/client/:id`)**

#### **Vendedor:**
- ✅ Solo puede ver clientes que le pertenecen
- ❌ Si intenta ver un cliente de otro vendedor → Error 404

#### **Admin/Supervisor:**
- ✅ Puede ver **cualquier** cliente

---

### **3️⃣ Crear Cliente (`POST /api/clients`)**

#### **Vendedor:**
- ✅ El cliente se asigna **automáticamente** al vendedor logueado
- ❌ No puede asignar clientes a otros vendedores

#### **Admin/Supervisor:**
- ✅ Puede asignar el cliente a **cualquier vendedor**
- ✅ Si no especifica vendedor, se asigna a sí mismo

---

### **4️⃣ Actualizar Cliente (`PUT /api/client/:id`)**

#### **Vendedor:**
- ✅ Solo puede actualizar **sus propios** clientes
- ❌ No puede actualizar clientes de otros vendedores
- ❌ No puede reasignar clientes a otros vendedores

#### **Admin/Supervisor:**
- ✅ Puede actualizar **cualquier** cliente
- ✅ Puede reasignar clientes a otros vendedores

---

### **5️⃣ Eliminar Cliente (`DELETE /api/client/:id`)**

#### **Vendedor:**
- ✅ Solo puede eliminar **sus propios** clientes
- ❌ No puede eliminar clientes de otros vendedores

#### **Admin/Supervisor:**
- ✅ Puede eliminar **cualquier** cliente

---

## 📊 Estructura de Datos:

### **Tabla `clients`:**
```sql
- id
- nombre
- empresa
- contacto
- email
- user_id  ← ID del vendedor que registró el cliente
- created_at
- updated_at
```

---

## 🔍 Ejemplos de Uso:

### **Ejemplo 1: Vendedor intenta ver todos los clientes**

**Request:**
```
GET /api/clients
Headers: Cookie con sesión de vendedor (ID=2)
```

**Response:**
```json
[
  {
    "id": 5,
    "nombre": "Cliente A",
    "user_id": 2  // Solo clientes del vendedor 2
  },
  {
    "id": 8,
    "nombre": "Cliente B",
    "user_id": 2
  }
]
```

---

### **Ejemplo 2: Admin intenta ver todos los clientes**

**Request:**
```
GET /api/clients
Headers: Cookie con sesión de admin
```

**Response:**
```json
[
  {
    "id": 5,
    "nombre": "Cliente A",
    "user_id": 2,
    "vendedor": "juan_vendedor"
  },
  {
    "id": 6,
    "nombre": "Cliente C",
    "user_id": 3,
    "vendedor": "maria_vendedora"
  },
  {
    "id": 8,
    "nombre": "Cliente B",
    "user_id": 2,
    "vendedor": "juan_vendedor"
  }
]
```

---

### **Ejemplo 3: Vendedor crea un cliente**

**Request:**
```json
POST /api/clients
Headers: Cookie con sesión de vendedor (ID=2)
Body: {
  "nombre": "Nuevo Cliente",
  "empresa": "Empresa XYZ"
}
```

**Resultado:**
```
Cliente creado con user_id = 2 (automáticamente)
```

---

### **Ejemplo 4: Admin crea un cliente para otro vendedor**

**Request:**
```json
POST /api/clients
Headers: Cookie con sesión de admin
Body: {
  "nombre": "Nuevo Cliente",
  "empresa": "Empresa XYZ",
  "assigned_vendedor": 5  ← Asigna a vendedor ID=5
}
```

**Resultado:**
```
Cliente creado con user_id = 5
```

---

## 🧪 Cómo Probar:

### **1. Crear usuario vendedor:**
```sql
INSERT INTO users (username, password, full_name, role, status, created_at)
VALUES ('vendedor1', SHA1('123456'), 'Vendedor Uno', 'vendedor', 'active', NOW());
```

### **2. Iniciar sesión como vendedor**
- Username: `vendedor1`
- Password: `123456`

### **3. Crear algunos clientes**
- Los clientes se asignarán automáticamente al vendedor1

### **4. Cerrar sesión e iniciar como admin**

### **5. Verificar:**
- ✅ Admin puede ver **todos** los clientes (incluyendo los del vendedor1)
- ✅ Admin puede editar/eliminar cualquier cliente
- ✅ Admin puede ver el nombre del vendedor asignado

### **6. Iniciar sesión como vendedor1 nuevamente**

### **7. Verificar:**
- ✅ Solo ve **sus propios** clientes
- ❌ No puede ver clientes de otros vendedores
- ❌ No puede editar/eliminar clientes de otros vendedores

---

## 📝 Notas Importantes:

1. **Seguridad:** El filtrado se hace en el backend, no en el frontend
2. **Sesión:** Se usa `$this->session` de CodeIgniter para obtener el `user_id` y `role`
3. **Compatibilidad:** El sistema sigue siendo compatible con admin/supervisor
4. **Flexibilidad:** Admin puede reasignar clientes entre vendedores

---

## 🚀 Estado Actual:

✅ **Backend completamente implementado**
✅ **Filtros por rol aplicados**
✅ **Seguridad verificada**
✅ **Listo para probar**

El frontend React ya debería funcionar correctamente sin cambios adicionales, ya que simplemente consume la API que ahora filtra automáticamente según el rol del usuario.
