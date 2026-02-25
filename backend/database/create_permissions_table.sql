-- =====================================================
-- Tabla de Permisos por Rol
-- =====================================================
-- Esta tabla almacena los permisos de menú para cada rol
-- Permite una gestión centralizada y sincronizada de permisos

CREATE TABLE IF NOT EXISTS role_permissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    role VARCHAR(50) NOT NULL COMMENT 'Rol del usuario: admin, supervisor, vendedor',
    permission_key VARCHAR(50) NOT NULL COMMENT 'Clave del permiso: dashboard, quotations, clients, etc.',
    has_access TINYINT(1) DEFAULT 0 COMMENT '1 = tiene acceso, 0 = no tiene acceso',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_role_permission (role, permission_key),
    INDEX idx_role (role),
    INDEX idx_permission (permission_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- Insertar Permisos por Defecto
-- =====================================================

-- Permisos para ADMIN (acceso completo)
INSERT INTO role_permissions (role, permission_key, has_access) VALUES
('admin', 'dashboard', 1),
('admin', 'quotations', 1),
('admin', 'orders', 1),
('admin', 'inventory', 1),
('admin', 'exit_passes', 1),
('admin', 'brands', 1),
('admin', 'clients', 1),
('admin', 'suppliers', 1),
('admin', 'settings', 1)
ON DUPLICATE KEY UPDATE has_access = VALUES(has_access);

-- Permisos para SUPERVISOR (casi todo, excepto settings)
INSERT INTO role_permissions (role, permission_key, has_access) VALUES
('supervisor', 'dashboard', 1),
('supervisor', 'quotations', 1),
('supervisor', 'orders', 1),
('supervisor', 'inventory', 1),
('supervisor', 'exit_passes', 1),
('supervisor', 'brands', 1),
('supervisor', 'clients', 1),
('supervisor', 'suppliers', 1),
('supervisor', 'settings', 0)
ON DUPLICATE KEY UPDATE has_access = VALUES(has_access);

-- Permisos para VENDEDOR (limitado: solo operaciones de venta)
INSERT INTO role_permissions (role, permission_key, has_access) VALUES
('vendedor', 'dashboard', 1),
('vendedor', 'quotations', 1),
('vendedor', 'orders', 1),
('vendedor', 'inventory', 1),
('vendedor', 'exit_passes', 1),
('vendedor', 'brands', 0),
('vendedor', 'clients', 1),
('vendedor', 'suppliers', 0),
('vendedor', 'settings', 0)
ON DUPLICATE KEY UPDATE has_access = VALUES(has_access);

-- =====================================================
-- Verificar Datos Insertados
-- =====================================================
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
