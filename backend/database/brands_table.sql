-- Crear tabla de marcas
-- Este script crea la tabla brands para gestionar las marcas del sistema

USE `cotizador`;

-- Verificar si la tabla ya existe antes de crearla
DROP TABLE IF EXISTS `brands`;

-- Crear la tabla brands
CREATE TABLE `brands` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_name` (`name`),
  KEY `idx_status` (`status`),
  KEY `idx_created_by` (`created_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insertar algunas marcas de ejemplo
INSERT INTO `brands` (`name`, `description`, `status`, `created_at`) VALUES
('Caterpillar', 'Marca de equipos pesados Caterpillar', 'active', NOW()),
('Komatsu', 'Marca de maquinaria pesada Komatsu', 'active', NOW()),
('Liebherr', 'Marca de grúas y equipos Liebherr', 'active', NOW()),
('LINK BELT', 'Marca de grúas Link Belt', 'active', NOW()),
('TEREX', 'Marca de equipos Terex', 'active', NOW()),
('MANITOWOC', 'Marca de grúas Manitowoc', 'active', NOW()),
('KONECRANES', 'Marca de grúas Konecranes', 'active', NOW()),
('Volvo', 'Marca de equipos Volvo', 'active', NOW());

-- Mensaje de confirmación
SELECT 'Tabla brands creada exitosamente' as result;



