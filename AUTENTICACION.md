# 🔐 Sistema de Autenticación y Protección de Rutas

## ✅ Implementación Completada

### 📁 Archivos Creados:

1. **`src/context/AuthContext.jsx`**
   - Contexto global de autenticación
   - Verifica sesión automáticamente al cargar la app
   - Métodos: `login()`, `logout()`, `checkSession()`

2. **`src/components/ProtectedRoute.jsx`**
   - Componente que protege rutas privadas
   - Redirige al login si no hay sesión
   - Muestra pantalla de carga mientras verifica

3. **API Backend: `check-session`**
   - Endpoint: `GET /api/check-session`
   - Verifica si hay sesión activa en el backend
   - Retorna datos del usuario si hay sesión

### 📝 Archivos Modificados:

1. **`src/App.jsx`**
   - ✅ Envuelto en `<AuthProvider>`
   - ✅ Rutas protegidas con `<ProtectedRoute>`

2. **`src/pages/Login.jsx`**
   - ✅ Usa `useAuth()` para login
   - ✅ Redirige automáticamente si ya está autenticado

3. **`src/components/layout/Sidebar.jsx`**
   - ✅ Usa `logout()` del contexto
   - ✅ Simplificado el código

4. **`src/index.css`**
   - ✅ Estilos para pantalla de carga

5. **`backend/application/controllers/Api.php`**
   - ✅ Nuevo método `check_session()`

---

## 🚀 Cómo Funciona:

### **Al cargar la aplicación:**
1. ✅ AuthContext verifica localStorage
2. ✅ Llama a `/api/check-session` para validar con el backend
3. ✅ Si hay sesión válida → Muestra la app
4. ✅ Si NO hay sesión → Redirige a `/login`

### **Al hacer Login:**
1. Usuario ingresa credenciales
2. Se llama a `/api/login`
3. Backend crea sesión en PHP
4. Frontend guarda usuario en localStorage
5. AuthContext actualiza el estado
6. Redirige automáticamente al dashboard

### **Al hacer Logout:**
1. Usuario click en "Cerrar Sesión"
2. Se llama a `/api/logout`
3. Backend destruye sesión PHP
4. Frontend limpia localStorage
5. AuthContext limpia el estado
6. Redirige automáticamente a `/login`

### **Al intentar acceder a ruta protegida:**
1. ProtectedRoute verifica `isAuthenticated`
2. Si NO está autenticado → Redirige a `/login`
3. Si SÍ está autenticado → Muestra el contenido

---

## 🔒 Seguridad:

✅ **Doble verificación:**
- Frontend: verifica localStorage
- Backend: verifica sesión PHP

✅ **Protección de rutas:**
- Todas las rutas excepto `/login` están protegidas

✅ **Sesión persistente:**
- Si recarga la página, mantiene la sesión
- Si cierra el navegador, debe iniciar sesión nuevamente

✅ **Timeout de sesión:**
- CodeIgniter maneja el timeout automáticamente
- Si expira → Próxima petición al backend → Redirige a login

---

## 📌 Uso en el Código:

### En cualquier componente:
\`\`\`jsx
import { useAuth } from '../context/AuthContext';

function MiComponente() {
  const { user, logout, isAuthenticated } = useAuth();

  return (
    <div>
      <p>Hola, {user?.full_name}</p>
      <button onClick={logout}>Cerrar Sesión</button>
    </div>
  );
}
\`\`\`

### Datos disponibles en `user`:
- `id` - ID del usuario
- `username` - Nombre de usuario
- `full_name` - Nombre completo
- `role` - Rol del usuario

---

## 🧪 Prueba el Sistema:

1. **Abrir la app sin login:**
   - ✅ Debe redirigir automáticamente a `/login`

2. **Iniciar sesión:**
   - ✅ Debe guardar sesión y redirigir al dashboard

3. **Recargar la página:**
   - ✅ Debe mantener la sesión activa

4. **Cerrar sesión:**
   - ✅ Debe limpiar todo y redirigir al login

5. **Intentar acceder a URL directa (ej: /suppliers):**
   - ✅ Si NO hay sesión → Redirige al login
   - ✅ Si SÍ hay sesión → Muestra la página

---

## 🎯 Resultado:

**¡El sistema está completamente protegido!**
- ✅ No se puede acceder sin login
- ✅ Sesión verificada en cada request
- ✅ Logout funcional
- ✅ Experiencia de usuario fluida
