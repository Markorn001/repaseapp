-- Crear tabla de proveedores
CREATE TABLE IF NOT EXISTS `suppliers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_name` varchar(200) NOT NULL COMMENT 'Nombre de la empresa',
  `contact_name` varchar(150) DEFAULT NULL COMMENT 'Nombre del contacto',
  `email_1` varchar(100) DEFAULT NULL COMMENT 'Email principal',
  `email_2` varchar(100) DEFAULT NULL COMMENT 'Email secundario',
  `email_3` varchar(100) DEFAULT NULL COMMENT 'Email adicional',
  `phone` varchar(20) DEFAULT NULL COMMENT 'Teléfono',
  `city` varchar(100) DEFAULT NULL COMMENT 'Ciudad',
  `state` varchar(100) DEFAULT NULL COMMENT 'Estado',
  `country` varchar(100) NOT NULL COMMENT 'País - MUY IMPORTANTE',
  `website` varchar(255) DEFAULT NULL COMMENT 'Página web',
  `rfc` varchar(20) DEFAULT NULL COMMENT 'RFC (para México)',
  `brands` text DEFAULT NULL COMMENT 'Marcas que maneja (separadas por comas o en formato JSON)',
  `notes` text DEFAULT NULL COMMENT 'Notas adicionales',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_company_name` (`company_name`),
  KEY `idx_rfc` (`rfc`),
  KEY `idx_country` (`country`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Catálogo de proveedores';

-- Insertar datos de ejemplo
INSERT INTO `suppliers` (`company_name`, `contact_name`, `email_1`, `phone`, `city`, `state`, `country`, `website`, `rfc`, `brands`, `notes`, `status`) VALUES
('Proveedor ABC S.A. de C.V.', 'Juan Pérez', 'contacto@proveedorabc.com', '5512345678', 'Ciudad de México', 'Ciudad de México', 'México', 'https://www.proveedorabc.com', 'ABC123456789', 'Caterpillar, Komatsu, Liebherr', 'Proveedor especializado en maquinaria pesada', 'active'),
('Industrias XYZ S.A.', 'María González', 'ventas@industriasxyz.com', '5545678901', 'Monterrey', 'Nuevo León', 'México', 'https://www.industriasxyz.com', 'XYZ987654321', 'Volvo, Volvo, Mercedes-Benz', 'Proveedor de servicios industriales', 'active');





