import { API_URL } from '../config';

// Caché de permisos en memoria (se actualiza cada vez que se cargan desde la API)
let permissionsCache = null;
let cacheTimestamp = null;
const CACHE_DURATION = 5 * 60 * 1000; // 5 minutos en milisegundos

/**
 * Obtener permisos del usuario actual desde la API (usando sesión PHP)
 * Incluye sistema de caché para evitar llamadas excesivas a la API
 * 
 * @param {boolean} forceRefresh - Si es true, fuerza la recarga desde la API
 * @returns {Promise<Object>} - Permisos del usuario
 */
export const fetchMyPermissions = async (forceRefresh = false) => {
    // Verificar si hay caché válido
    if (!forceRefresh && permissionsCache && cacheTimestamp) {
        const now = Date.now();
        if (now - cacheTimestamp < CACHE_DURATION) {
            console.log('📦 Usando permisos desde caché');
            return permissionsCache;
        }
    }

    try {
        console.log('🔄 Cargando permisos desde API...');

        const response = await fetch(`${API_URL}/permissions/my`, {
            method: 'GET',
            credentials: 'include', // Incluir cookies de sesión
            headers: {
                'Content-Type': 'application/json'
            }
        });

        if (!response.ok) {
            console.warn(`Error HTTP: ${response.status}`);
            return getDefaultPermissions();
        }

        const result = await response.json();

        if (result.success && result.data) {
            // Actualizar caché
            permissionsCache = result.data;
            cacheTimestamp = Date.now();
            console.log('✅ Permisos cargados desde BD:', result.data);
            return result.data;
        }

        return getDefaultPermissions();

    } catch (error) {
        console.error('❌ Error al cargar permisos:', error);
        return getDefaultPermissions();
    }
};

/**
 * Verificar si un permiso específico está activo (versión asíncrona)
 * 
 * @param {string} permission - Nombre del permiso a verificar
 * @returns {Promise<boolean>} - true si tiene acceso, false si no
 */
export const checkPermission = async (permission) => {
    try {
        const response = await fetch(`${API_URL}/permissions/check`, {
            method: 'POST',
            credentials: 'include',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ permission })
        });

        if (!response.ok) {
            return false;
        }

        const result = await response.json();
        return result.success && result.has_access === true;
    } catch (error) {
        console.error('Error al verificar permiso:', error);
        return false;
    }
};

/**
 * Limpiar caché de permisos
 */
export const clearPermissionsCache = () => {
    permissionsCache = null;
    cacheTimestamp = null;
    console.log('🗑️ Caché de permisos limpiado');
};

/**
 * Obtener permisos por defecto según el rol (fallback)
 * 
 * @param {string} role - Rol del usuario
 * @returns {Object} - Permisos por defecto
 */
const getDefaultPermissions = (role = 'vendedor') => {
    const defaults = {
        admin: {
            dashboard: true,
            quotations: true,
            orders: true,
            inventory: true,
            exit_passes: true,
            brands: true,
            clients: true,
            suppliers: true,
            mis_documentos: true,
            mis_documentos_edit: true,
            settings: true
        },
        supervisor: {
            dashboard: true,
            quotations: true,
            orders: true,
            inventory: true,
            exit_passes: true,
            brands: true,
            clients: true,
            suppliers: true,
            mis_documentos: true,
            mis_documentos_edit: true,
            settings: false
        },
        vendedor: {
            dashboard: true,
            quotations: true,
            orders: true,
            inventory: true,
            exit_passes: true,
            brands: false,
            clients: true,
            suppliers: false,
            mis_documentos: true,
            mis_documentos_edit: false,
            settings: false
        }
    };

    return defaults[role] || defaults.vendedor;
};

/**
 * Verificar permiso de forma síncrona (compatibilidad con código existente)
 * NOTA: Esta función es síncrona y usa caché. Para verificación en tiempo real, usa checkPermission()
 * 
 * @param {string} role - Rol del usuario
 * @param {string} permission - Nombre del permiso
 * @returns {boolean} - true si tiene acceso, false si no
 */
export const hasPermission = (role, permission) => {
    // Si hay caché, usarlo
    if (permissionsCache) {
        return permissionsCache[permission] === true;
    }

    // Si no hay caché, usar permisos por defecto
    const defaults = getDefaultPermissions(role);
    return defaults[permission] === true;
};

/**
 * Guardar permisos en la base de datos (solo admin)
 * 
 * @param {Object} permissions - Objeto con permisos por rol
 * @returns {Promise<Object>} - Resultado de la operación
 */
export const savePermissions = async (permissions) => {
    try {
        const response = await fetch(`${API_URL}/permissions`, {
            method: 'PUT',
            credentials: 'include',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(permissions)
        });

        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        const result = await response.json();

        if (result.success) {
            // Limpiar caché para forzar recarga
            clearPermissionsCache();

            // Disparar evento para actualizar componentes
            window.dispatchEvent(new Event('permissionsUpdated'));
        }

        return result;
    } catch (error) {
        console.error('Error al guardar permisos:', error);
        throw error;
    }
};
