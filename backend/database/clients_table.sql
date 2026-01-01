-- Crear base de datos cotizador si no existe
CREATE DATABASE IF NOT EXISTS `cotizador` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `cotizador`;

-- Crear tabla de clientes
CREATE TABLE `clients` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `empresa` varchar(150) DEFAULT NULL,
  `contacto` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `origen` varchar(50) DEFAULT NULL,
  `observaciones` text DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_empresa` (`empresa`),
  KEY `idx_origen` (`origen`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insertar datos de ejemplo basados en la imagen
INSERT INTO `clients` (`nombre`, `empresa`, `contacto`, `email`, `origen`, `observaciones`, `status`) VALUES
('ROMAN VAZQUES', 'TRANSPORTES VICAN', '5610507037', 'almacenvican@gmail.com', 'WhatsApp', 'tiene equipos bucyrus terex liebher caterpillar', 'active'),
('JOSE EFRAIN MURILLO GARICA', 'SERVICIOS MECANICOS INDUSTRIALES', '627 139 7348', NULL, NULL, NULL, 'active'),
('ADRIANA GARCIA', NULL, '993-279-6654', 'ADRIANAGH@LIVE.COM.MX', 'WhatsApp', NULL, 'active'),
('JOSE LUIS ESTRADA', 'INNOPRESA', '998-156.7889', 'montaje.innopresa@gmail.com', 'WhatsApp', NULL, 'active');

-- Nota: Los campos empresa y origen están subrayados en la imagen, 
-- lo que sugiere que podrían ser enlaces clickeables
