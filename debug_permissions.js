// Script de utilidad para debugging de permisos
// Ejecuta esto en la consola del navegador para ver los permisos actuales

console.log('═══════════════════════════════════════');
console.log('🔍 DEBUGGING DE PERMISOS');
console.log('═══════════════════════════════════════');

// Leer permisos de localStorage
const savedPermissions = localStorage.getItem('menuPermissions');

if (savedPermissions) {
    console.log('✅ Permisos encontrados en localStorage:');
    const permissions = JSON.parse(savedPermissions);
    console.table(permissions);
} else {
    console.log('⚠️ No se encontraron permisos personalizados en localStorage');
    console.log('Se están usando los permisos por defecto');
}

// Función para limpiar permisos (úsala si necesitas resetear)
window.clearMenuPermissions = function () {
    localStorage.removeItem('menuPermissions');
    console.log('✅ Permisos limpiados. Recarga la página para aplicar los permisos por defecto.');
    console.log('Para recargar ejecuta: window.location.reload()');
};

console.log('═══════════════════════════════════════');
console.log('💡 Funciones disponibles:');
console.log('- clearMenuPermissions() - Limpiar permisos guardados');
console.log('═══════════════════════════════════════');
