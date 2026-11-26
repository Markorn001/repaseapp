-- =====================================================
-- Proyectos Octubre 2026  —  MIGRACIÓN PARA PRODUCCIÓN
--  1. Ficha del Cliente: tipo, método de cotización/portal, flete, indicaciones
--     + varios contactos y varios vendedores por compañía
--  3. Equipos del cliente (con fotografía)
--  4. Solicitudes de Compra: estatus de entrega
--  (2. Historial se calcula con las tablas existentes; no requiere cambios)
--
-- SEGURA DE RE-EJECUTAR: cada columna/tabla se crea solo si no existe y la
-- copia de datos no duplica. No borra ni modifica información existente.
-- Las solicitudes de compra existentes quedan con estatus "pending" (activas).
-- =====================================================

-- Agrega una columna solo si no existe (sin procedimientos almacenados)
-- ---------- 1. Ficha del cliente ----------
SET @t = 'clients';

SET @c = 'tipo_cliente';
SET @s = IF((SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = @t AND COLUMN_NAME = @c) = 0,
  'ALTER TABLE clients ADD COLUMN tipo_cliente VARCHAR(60) NULL', 'DO 0');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

SET @c = 'metodo_cotizacion';
SET @s = IF((SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = @t AND COLUMN_NAME = @c) = 0,
  'ALTER TABLE clients ADD COLUMN metodo_cotizacion ENUM(''email'',''portal'') NOT NULL DEFAULT ''email''', 'DO 0');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

SET @c = 'portal_nombre';
SET @s = IF((SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = @t AND COLUMN_NAME = @c) = 0,
  'ALTER TABLE clients ADD COLUMN portal_nombre VARCHAR(150) NULL', 'DO 0');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

SET @c = 'portal_url';
SET @s = IF((SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = @t AND COLUMN_NAME = @c) = 0,
  'ALTER TABLE clients ADD COLUMN portal_url VARCHAR(255) NULL', 'DO 0');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

SET @c = 'portal_usuario';
SET @s = IF((SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = @t AND COLUMN_NAME = @c) = 0,
  'ALTER TABLE clients ADD COLUMN portal_usuario VARCHAR(150) NULL', 'DO 0');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

SET @c = 'portal_password';
SET @s = IF((SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = @t AND COLUMN_NAME = @c) = 0,
  'ALTER TABLE clients ADD COLUMN portal_password TEXT NULL COMMENT ''Cifrada (AES-256)''', 'DO 0');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

SET @c = 'flete_autorizado';
SET @s = IF((SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = @t AND COLUMN_NAME = @c) = 0,
  'ALTER TABLE clients ADD COLUMN flete_autorizado TINYINT(1) NOT NULL DEFAULT 0', 'DO 0');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

SET @c = 'indicaciones';
SET @s = IF((SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = @t AND COLUMN_NAME = @c) = 0,
  'ALTER TABLE clients ADD COLUMN indicaciones TEXT NULL', 'DO 0');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

SET @c = 'metodo_facturacion';
SET @s = IF((SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = @t AND COLUMN_NAME = @c) = 0,
  'ALTER TABLE clients ADD COLUMN metodo_facturacion TEXT NULL COMMENT ''FDP, uso CFDI, claves SAT requeridas''', 'DO 0');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

-- Contactos de la compañía
CREATE TABLE IF NOT EXISTS client_contacts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  client_id INT NOT NULL,
  nombre VARCHAR(150) NOT NULL,
  area VARCHAR(100) NULL COMMENT 'Compras, Cuentas por pagar, Almacén...',
  telefono VARCHAR(30) NULL,
  email VARCHAR(150) NULL,
  is_primary TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  KEY idx_client (client_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Vendedores asignados (una compañía puede tener varios)
CREATE TABLE IF NOT EXISTS client_users (
  client_id INT NOT NULL,
  user_id INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (client_id, user_id),
  KEY idx_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Datos: el contacto actual de cada cliente pasa a ser su contacto principal
-- (solo para clientes que aún no tienen contactos; no duplica al re-ejecutar)
INSERT INTO client_contacts (client_id, nombre, telefono, email, is_primary)
SELECT c.id, COALESCE(NULLIF(c.nombre, ''), NULLIF(c.empresa, ''), 'Contacto'), NULLIF(c.contacto, ''), NULLIF(c.email, ''), 1
FROM clients c
WHERE NOT EXISTS (SELECT 1 FROM client_contacts cc WHERE cc.client_id = c.id);

-- Datos: el vendedor actual queda como vendedor asignado
INSERT IGNORE INTO client_users (client_id, user_id)
SELECT id, user_id FROM clients WHERE user_id IS NOT NULL AND user_id > 0;

-- ---------- 3. Equipos ----------
CREATE TABLE IF NOT EXISTS client_equipment (
  id INT AUTO_INCREMENT PRIMARY KEY,
  client_id INT NOT NULL,
  tipo_equipo VARCHAR(100) NOT NULL,
  marca VARCHAR(100) NOT NULL,
  modelo VARCHAR(100) NOT NULL,
  numero_serie VARCHAR(100) NOT NULL,
  anio SMALLINT NULL,
  capacidad VARCHAR(50) NULL,
  ubicacion VARCHAR(150) NULL,
  notas TEXT NULL,
  foto VARCHAR(255) NULL,
  created_by INT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  KEY idx_client (client_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- Cotizaciones / Solicitudes de compra ----------
SET @t = 'quotations';

SET @c = 'equipment_id';
SET @s = IF((SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = @t AND COLUMN_NAME = @c) = 0,
  'ALTER TABLE quotations ADD COLUMN equipment_id INT NULL', 'DO 0');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

SET @c = 'delivery_status';
SET @s = IF((SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = @t AND COLUMN_NAME = @c) = 0,
  'ALTER TABLE quotations ADD COLUMN delivery_status ENUM(''pending'',''in_process'',''delivered'') NOT NULL DEFAULT ''pending''', 'DO 0');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

SET @c = 'delivered_at';
SET @s = IF((SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = @t AND COLUMN_NAME = @c) = 0,
  'ALTER TABLE quotations ADD COLUMN delivered_at DATETIME NULL', 'DO 0');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

SET @c = 'delivered_by';
SET @s = IF((SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = @t AND COLUMN_NAME = @c) = 0,
  'ALTER TABLE quotations ADD COLUMN delivered_by INT NULL', 'DO 0');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

-- ---------- Verificación (debe mostrar 13 columnas y 3 tablas) ----------
SELECT TABLE_NAME, COLUMN_NAME FROM information_schema.COLUMNS
WHERE TABLE_SCHEMA = DATABASE()
  AND ((TABLE_NAME = 'clients' AND COLUMN_NAME IN ('tipo_cliente','metodo_cotizacion','portal_nombre','portal_url','portal_usuario','portal_password','flete_autorizado','indicaciones','metodo_facturacion'))
    OR (TABLE_NAME = 'quotations' AND COLUMN_NAME IN ('equipment_id','delivery_status','delivered_at','delivered_by')));

SELECT TABLE_NAME, TABLE_ROWS FROM information_schema.TABLES
WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME IN ('client_contacts','client_users','client_equipment');
