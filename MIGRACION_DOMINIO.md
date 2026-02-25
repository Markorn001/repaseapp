# 🚀 Guía de Migración a https://repase.mx/opera360/

## ✅ Cambios Realizados

### 1. **Frontend (React/Vite)**

#### `src/config.js`
- ✅ **Dual entorno**: En desarrollo (`npm run dev`) usa `http://localhost/cotizador-react/backend`. En producción usa `https://repase.mx/opera360/backend`
- ✅ Detecta automáticamente con `import.meta.env.DEV`

#### `vite.config.js`
- ✅ **Dual entorno**: `base: '/'` en dev (localhost:5173), `base: '/opera360/'` solo en `npm run build`
- ✅ Configurado `build.outDir` y `build.assetsDir`

#### `src/App.jsx`
- ✅ **Dual entorno**: `basename` vacío en desarrollo (rutas en `/`), `basename="/opera360"` en producción

#### `.htaccess` (raíz del proyecto)
- ✅ Creado archivo `.htaccess` para redirigir todas las peticiones a `index.html` (necesario para React Router)
- ✅ Configurado para excluir las peticiones al backend

---

### Desarrollo local (localhost)

Para trabajar en local y ver los cambios sin tocar producción:

1. **Frontend**: `npm run dev` → abre **http://localhost:5173/** (rutas en `/`, sin `/opera360`)
2. **Backend**: debe estar en XAMPP en `http://localhost/cotizador-react/backend` (o la ruta que tengas en `config.js` para dev)
3. La app detecta automáticamente que estás en desarrollo y usa las URLs locales.

No hace falta cambiar nada al subir a producción: el build (`npm run build`) usa las URLs y el `base` de producción.

### 2. **Backend (CodeIgniter)**

#### `backend/index.php`
- ✅ Actualizado CORS para permitir `https://repase.mx`
- ✅ Mantiene soporte para localhost (desarrollo)

#### `backend/application/config/config.php`
- ✅ Actualizado `base_url` a `https://repase.mx/opera360/backend/`
- ✅ Actualizado `cookie_path` a `/opera360/`
- ✅ Actualizado `cookie_secure` a `TRUE` (requerido para HTTPS)

#### `backend/application/controllers/Api.php`
- ✅ Actualizado CORS para permitir `https://repase.mx`

#### `backend/application/controllers/Permissions.php`
- ✅ Actualizado CORS para permitir `https://repase.mx`

---

## 📋 Pasos Adicionales Requeridos en el Servidor

### 1. **Estructura de Directorios en el Servidor**

Asegúrate de que la estructura en el servidor sea:

```
/opera360/
├── backend/          (carpeta backend completa)
│   ├── index.php
│   ├── application/
│   ├── system/
│   └── ...
├── dist/             (carpeta de build de React - después de npm run build)
│   ├── index.html
│   ├── assets/
│   └── ...
└── .htaccess         (ver configuración abajo)
```

### 2. **Configuración de .htaccess en la Raíz**

✅ **YA CREADO**: El archivo `.htaccess` en la raíz del proyecto (`/opera360/.htaccess`) ya está configurado:

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteBase /opera360/
    
    # Si la petición es para el backend, no redirigir
    RewriteCond %{REQUEST_URI} ^/opera360/backend
    RewriteRule ^ - [L]
    
    # Si el archivo o directorio existe, servirlo directamente
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d
    
    # Redirigir todas las demás peticiones a index.html (para React Router)
    RewriteRule ^ index.html [L]
</IfModule>
```

**IMPORTANTE**: Este archivo debe estar en la raíz del directorio `/opera360/` en el servidor.

### 3. **Configuración del Servidor Web**

#### Apache Virtual Host (ejemplo):

```apache
<VirtualHost *:443>
    ServerName repase.mx
    DocumentRoot /ruta/al/opera360
    
    SSLEngine on
    SSLCertificateFile /ruta/al/certificado.crt
    SSLCertificateKeyFile /ruta/al/private.key
    
    <Directory /ruta/al/opera360>
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
    
    # Proxy para el backend si es necesario
    # Alias /opera360/backend /ruta/al/opera360/backend
</VirtualHost>
```

### 4. **Build de Producción**

Ejecuta el build de producción:

```bash
npm run build
```

Esto generará la carpeta `dist/` con los archivos optimizados. Sube esta carpeta al servidor en `/opera360/`.

### 5. **Variables de Entorno**

Si usas variables de entorno, asegúrate de configurarlas en el servidor o actualizar los archivos de configuración según corresponda.

### 6. **Base de Datos**

Verifica que la configuración de base de datos en `backend/application/config/database.php` esté correcta para producción:

```php
$db['default'] = array(
    'hostname' => 'www.repase.mx',  // ✅ Ya configurado
    'username' => 'repasemx_react',  // ✅ Ya configurado
    'password' => 'Repase.2025$.',   // ✅ Ya configurado
    'database' => 'repasemx_app',    // ✅ Ya configurado
    // ...
);
```

### 7. **Permisos de Archivos**

Asegúrate de que los permisos sean correctos:

```bash
# Carpetas
chmod 755 /opera360/backend/application/logs
chmod 755 /opera360/backend/application/cache
chmod 755 /opera360/backend/uploads

# Archivos
chmod 644 /opera360/backend/application/config/*.php
```

---

## 🧪 Verificación Post-Migración

### 1. **Verificar CORS**
- Abre la consola del navegador
- Verifica que no haya errores de CORS
- Las peticiones deben ir a `https://repase.mx/opera360/backend/index.php/api/...`

### 2. **Verificar Rutas**
- Navega a `https://repase.mx/opera360/`
- Verifica que React Router funcione correctamente
- Prueba navegar entre diferentes páginas

### 3. **Verificar API**
- Inicia sesión
- Verifica que las peticiones API funcionen
- Revisa la consola del navegador para errores

### 4. **Verificar Sesiones**
- Verifica que las sesiones PHP funcionen correctamente
- Las cookies deben tener `path=/opera360/` y `secure=true`

---

## 🔄 Rollback (Si es Necesario)

Si necesitas volver a la configuración local:

1. Revertir cambios en `src/config.js`:
   ```javascript
   const BASE_URL = 'http://localhost/cotizador-react/backend';
   ```

2. Revertir `vite.config.js`:
   ```javascript
   export default defineConfig({
     plugins: [react()],
   })
   ```

3. Revertir `backend/application/config/config.php`:
   ```php
   $config['base_url'] = '';
   $config['cookie_path'] = '/';
   $config['cookie_secure'] = FALSE;
   ```

---

## 📝 Notas Importantes

1. **HTTPS es Requerido**: Con `cookie_secure = TRUE`, las cookies solo funcionarán sobre HTTPS.

2. **Subdirectorio**: La aplicación está configurada para funcionar en el subdirectorio `/opera360/`, no en la raíz del dominio.

3. **Desarrollo Local**: Los cambios mantienen compatibilidad con localhost para desarrollo.

4. **Base de Datos**: Ya está configurada para usar la base de datos de producción (`repasemx_app`).

---

## 🆘 Solución de Problemas

### Error: Redirección a `/login` cuando accedes a `/opera360`
Este problema ocurre cuando:
1. **Falta el archivo `.htaccess`** en la raíz del proyecto
2. **El `BrowserRouter` no tiene `basename`** configurado
3. **El servidor no está sirviendo `index.html`** correctamente

**Solución:**
- ✅ Verifica que el archivo `.htaccess` esté en la raíz de `/opera360/` en el servidor
- ✅ Verifica que `BrowserRouter` tenga `basename="/opera360"` en `src/App.jsx`
- ✅ Verifica que `mod_rewrite` esté habilitado en Apache
- ✅ Verifica que el archivo `index.html` exista en la raíz de `/opera360/`

### Error: "Unexpected token '<', "<div style"... is not valid JSON"
Este error indica que el servidor está devolviendo HTML en lugar de JSON. Posibles causas:

1. **URL incorrecta**: Verifica que la URL sea `https://repase.mx/opera360/backend/index.php/api/login`
2. **Ruta no encontrada**: El servidor puede estar devolviendo una página 404 en HTML
3. **Configuración de base_url**: Verifica que `base_url` en `config.php` sea exactamente `https://repase.mx/opera360/backend/`

**Solución:**
- Abre la consola del navegador (F12) y verifica la URL exacta que se está llamando
- Verifica que el archivo `backend/index.php` exista y sea accesible
- Verifica los logs de Apache/PHP para ver qué error está ocurriendo
- Prueba acceder directamente a: `https://repase.mx/opera360/backend/index.php/api/login` desde el navegador (debería devolver JSON o un error JSON, no HTML)

### Error: CORS bloqueado
- Verifica que `https://repase.mx` esté en la lista de `$allowed_origins`
- Verifica que el servidor esté enviando los headers CORS correctamente

### Error: Rutas no funcionan
- Verifica que el `.htaccess` esté configurado correctamente
- Verifica que `mod_rewrite` esté habilitado en Apache

### Error: Cookies no funcionan
- Verifica que `cookie_path` sea `/opera360/`
- Verifica que `cookie_secure` sea `TRUE` y que estés usando HTTPS

### Error: API no responde
- Verifica que la ruta del backend sea correcta
- Verifica los logs de Apache/PHP para errores
- Verifica que PHP esté ejecutándose correctamente

---

**Fecha de Migración**: 26 de Enero, 2026
**Dominio de Producción**: https://repase.mx/opera360/
