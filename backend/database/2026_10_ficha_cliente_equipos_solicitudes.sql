-- =====================================================
-- Proyectos Octubre 2026
--  1. Ficha del Cliente: tipo, método de cotización/portal, flete, indicaciones
--     + varios contactos y varios vendedores por compañía
--  3. Equipos del cliente (con fotografía)
--  4. Solicitudes de Compra: estatus de entrega
--  (2. Historial se calcula con las tablas existentes; no requiere cambios)
-- Ejecutar una sola vez.
-- =====================================================

-- ---------- 1. Ficha del cliente ----------
ALTER TABLE clients
  ADD COLUMN tipo_cliente VARCHAR(60) NULL AFTER rfc,
  ADD COLUMN metodo_cotizacion ENUM('email','portal') NOT NULL DEFAULT 'email' AFTER tipo_cliente,
  ADD COLUMN portal_nombre VARCHAR(150) NULL AFTER metodo_cotizacion,
  ADD COLUMN portal_url VARCHAR(255) NULL AFTER portal_nombre,
  ADD COLUMN portal_usuario VARCHAR(150) NULL AFTER portal_url,
  ADD COLUMN portal_password TEXT NULL COMMENT 'Cifrada (AES-256)' AFTER portal_usuario,
  ADD COLUMN flete_autorizado TINYINT(1) NOT NULL DEFAULT 0 AFTER credit_amount,
  ADD COLUMN indicaciones TEXT NULL AFTER observaciones;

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

-- Migración: el contacto actual de cada cliente pasa a ser su contacto principal
INSERT INTO client_contacts (client_id, nombre, telefono, email, is_primary)
SELECT c.id, c.nombre, NULLIF(c.contacto, ''), NULLIF(c.email, ''), 1
FROM clients c
WHERE NOT EXISTS (SELECT 1 FROM client_contacts cc WHERE cc.client_id = c.id);

-- Migración: el vendedor actual queda como vendedor asignado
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

-- Equipo al que se refiere una cotización (para filtrar el historial por equipo)
ALTER TABLE quotations
  ADD COLUMN equipment_id INT NULL AFTER equipment_data;

-- ---------- 4. Solicitudes de compra ----------
ALTER TABLE quotations
  ADD COLUMN delivery_status ENUM('pending','in_process','delivered') NOT NULL DEFAULT 'pending' AFTER status,
  ADD COLUMN delivered_at DATETIME NULL AFTER delivery_status,
  ADD COLUMN delivered_by INT NULL AFTER delivered_at;
