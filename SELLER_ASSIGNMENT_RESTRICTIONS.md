# Restricción de Asignación de Vendedores

## Implementación Completada ✅

Se ha implementado la restricción para que **solo administradores y supervisores** puedan asignar clientes a vendedores.

## Cambios Realizados

### Frontend - `ClientForm.jsx`

**Imports agregados**:
```jsx
import { useAuth } from '../context/AuthContext';
```

**Hook de autenticación**:
```jsx
const { user } = useAuth();
```

**Campo de asignación condicional** (líneas 357-385):
```jsx
{/* Seller Assignment - Solo para Administradores y Supervisores */}
{user && (user.role === 'admin' || user.role === 'supervisor') && (
    <div className="row">
        <div className="col-md-6">
            <div className="form-floating mb-3">
                <select
                    className="form-select"
                    id="assigned_vendedor"
                    name="assigned_vendedor"
                    value={formData.assigned_vendedor}
                    onChange={handleChange}
                    disabled={readOnly}
                >
                    <option value="">Sin asignar (asignar al usuario actual)</option>
                    {users.map(user => (
                        <option key={user.id} value={user.id}>
                            {user.full_name || user.username}
                        </option>
                    ))}
                </select>
                <label htmlFor="assigned_vendedor">
                    <User className="me-2" size={16} />Asignar a Vendedor
                </label>
                <div className="form-text">
                    Opcional: Selecciona un vendedor específico para este cliente
                </div>
            </div>
        </div>
    </div>
)}
```

**Nota importante**: Los roles en la base de datos están en minúsculas:
- `'admin'` (no 'Administrador')
- `'supervisor'` (no 'Supervisor')  
- `'vendedor'` (no 'Vendedor')

### Backend - `Api.php` (Ya implementado)

#### Método `create_client()` (líneas 426-436):
```php
// Asignación de vendedor:
// - Si es vendedor: se asigna automáticamente a sí mismo
// - Si es admin/supervisor: puede asignar a otro vendedor o a sí mismo
if ($user_role === 'vendedor') {
    $client_data['user_id'] = $user_id;
} else {
    // Admin/supervisor pueden asignar a cualquier vendedor
    $client_data['user_id'] = isset($data['assigned_vendedor']) && !empty($data['assigned_vendedor']) 
        ? $data['assigned_vendedor'] 
        : $user_id;
}
```

#### Método `update_client()` (líneas 501-509):
```php
// Solo admin/supervisor pueden reasignar clientes
if ($user_role !== 'vendedor') {
    if (isset($data['assigned_vendedor']) && !empty($data['assigned_vendedor'])) {
        $client_data['user_id'] = $data['assigned_vendedor'];
    }
}

// Si es vendedor, verificar que el cliente le pertenece
$update_user_id = ($user_role === 'vendedor') ? $user_id : null;
```

## Comportamiento por Rol

Los roles en la base de datos son:
- **`admin`** - Administrador del sistema
- **`supervisor`** - Supervisor de operaciones  
- **`vendedor`** - Vendedor

### 👨‍💼 admin / supervisor
- ✅ **Ve el campo** "Asignar a Vendedor"
- ✅ **Puede seleccionar** cualquier vendedor de la lista
- ✅ **Puede dejar vacío** el campo (se asigna automáticamente al usuario actual)
- ✅ **Puede reasignar** clientes existentes a otros vendedores

### 👔 vendedor
- ❌ **NO ve el campo** "Asignar a Vendedor"
- ✅ **Se asigna automáticamente** a sí mismo al crear clientes
- ❌ **NO puede reasignar** clientes a otros vendedores
- ✅ **Solo puede editar** sus propios clientes

## Flujos de Uso

### 1. Vendedor Crea un Cliente
```
1. Vendedor inicia sesión
2. Va a Clientes → Nuevo Cliente
3. Llena el formulario (NO ve campo de asignación)
4. Guarda el cliente
→ El cliente se asigna automáticamente al vendedor logueado
```

### 2. Administrador Crea un Cliente
```
1. Administrador inicia sesión
2. Va a Clientes → Nuevo Cliente
3. Llena el formulario
4. PUEDE seleccionar un vendedor específico O dejarlo vacío
5. Guarda el cliente
→ Se asigna al vendedor seleccionado o al administrador si está vacío
```

### 3. Vendedor Intenta Editar Cliente de Otro
```
1. Vendedor intenta editar un cliente que no le pertenece
→ El backend rechaza la operación (línea 509 de Api.php)
→ Error: "Error al actualizar o sin permisos"
```

### 4. Administrador Reasigna un Cliente
```
1. Administrador edita un cliente existente
2. Cambia el campo "Asignar a Vendedor"
3. Guarda los cambios
→ El cliente se reasigna al nuevo vendedor
```

## Seguridad

### Frontend
- El campo de asignación se oculta condicionalmente usando el rol del usuario
- La validación es: `user.role === 'admin' || user.role === 'supervisor'`

### Backend (doble validación)
- **Create**: Si es vendedor, ignora el campo `assigned_vendedor` y se auto-asigna
- **Update**: Si es vendedor, ignora el campo `assigned_vendedor` y valida pertenencia
- **Update**: El modelo valida que el vendedor solo pueda actualizar sus propios clientes

## Notas Técnicas

1. **El campo está oculto**, no solo deshabilitado, para vendedores
2. **El backend ignora** cualquier intento de un vendedor de enviar `assigned_vendedor`
3. ** La asignación es obligatoria** - siempre se asigna a alguien (usuario actual o especificado)
4. **Validación de pertenencia** - Un vendedor no puede editar clientes de otros vendedores

## Pruebas Sugeridas

### Prueba 1: Vendedor crea cliente
- Iniciar sesión como vendedor
- Crear nuevo cliente
- Verificar que NO aparece campo de asignación
- Guardar y verificar en BD que `user_id` = ID del vendedor

### Prueba 2: Admin asigna cliente a vendedor
- Iniciar sesión como administrador
- Crear nuevo cliente
- Seleccionar un vendedor específico
- Guardar y verificar que `user_id` = ID del vendedor seleccionado

### Prueba 3: Vendedor no puede ver clientes de otros
- Crear cliente como Admin asignado a Vendedor A
- Iniciar sesión como Vendedor B
- Verificar que el cliente NO aparece en su lista

### Prueba 4: Admin puede reasignar
- Iniciar sesión como administrador
- Editar un cliente existente
- Cambiar el vendedor asignado
- Verificar que se actualiza correctamente
