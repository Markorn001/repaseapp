-- Crear base de datos cotizador si no existe
CREATE DATABASE IF NOT EXISTS `cotizador` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `cotizador`;

-- Crear tabla de cotizaciones
CREATE TABLE `quotations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `quotation_number` varchar(20) NOT NULL,
  `client_id` int(11) NOT NULL,
  `client_name` varchar(100) NOT NULL,
  `client_company` varchar(150) DEFAULT NULL,
  `client_contact` varchar(100) DEFAULT NULL,
  `client_email` varchar(100) DEFAULT NULL,
  `quotation_date` date NOT NULL,
  `validity_days` int(11) DEFAULT 10,
  `currency` enum('MXN','USD','EUR') DEFAULT 'MXN',
  `payment_terms` varchar(100) DEFAULT 'CREDITO',
  `delivery_location` varchar(200) DEFAULT 'SUS INSTALACIONES',
  `subtotal` decimal(15,2) DEFAULT 0.00,
  `tax_rate` decimal(5,2) DEFAULT 16.00,
  `tax_amount` decimal(15,2) DEFAULT 0.00,
  `total` decimal(15,2) DEFAULT 0.00,
  `notes` text DEFAULT NULL,
  `status` enum('draft','sent','approved','rejected','expired') DEFAULT 'draft',
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_quotation_number` (`quotation_number`),
  KEY `idx_client_id` (`client_id`),
  KEY `idx_status` (`status`),
  KEY `idx_quotation_date` (`quotation_date`),
  KEY `idx_created_by` (`created_by`),
  CONSTRAINT `fk_quotations_client` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_quotations_user` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Crear tabla de items de cotización
CREATE TABLE `quotation_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `quotation_id` int(11) NOT NULL,
  `item_number` int(11) NOT NULL,
  `description` text NOT NULL,
  `part_number` varchar(100) DEFAULT NULL,
  `quantity` decimal(10,2) NOT NULL DEFAULT 1.00,
  `unit_price` decimal(15,2) NOT NULL DEFAULT 0.00,
  `subtotal` decimal(15,2) NOT NULL DEFAULT 0.00,
  `delivery_time` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_quotation_id` (`quotation_id`),
  KEY `idx_item_number` (`item_number`),
  CONSTRAINT `fk_quotation_items_quotation` FOREIGN KEY (`quotation_id`) REFERENCES `quotations` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insertar datos de ejemplo
INSERT INTO `quotations` (`quotation_number`, `client_id`, `client_name`, `client_company`, `client_contact`, `client_email`, `quotation_date`, `validity_days`, `currency`, `payment_terms`, `delivery_location`, `subtotal`, `tax_rate`, `tax_amount`, `total`, `notes`, `status`, `created_by`) VALUES
('G-080825-001', 1, 'ROMAN VAZQUES', 'TRANSPORTES VICAN', '5610507037', 'almacenvican@gmail.com', '2025-08-26', 10, 'MXN', 'CREDITO', 'SUS INSTALACIONES', 1750.00, 16.00, 280.00, 2030.00, 'Cotización para equipos de construcción', 'draft', 1),
('G-080825-002', 2, 'JOSE EFRAIN MURILLO GARICA', 'SERVICIOS MECANICOS INDUSTRIALES', '627 139 7348', NULL, '2025-08-26', 15, 'MXN', 'CONTADO', 'SUS INSTALACIONES', 2500.00, 16.00, 400.00, 2900.00, 'Servicios de mantenimiento industrial', 'sent', 1);

-- Insertar items de ejemplo
INSERT INTO `quotation_items` (`quotation_id`, `item_number`, `description`, `part_number`, `quantity`, `unit_price`, `subtotal`, `delivery_time`) VALUES
(1, 1, 'Producto/Servicio 1', '1234567890', 2.00, 500.00, 1000.00, '2 meses'),
(1, 2, 'Producto/Servicio 2', '1234567890', 1.00, 750.00, 750.00, '2 meses'),
(2, 1, 'Servicio de Mantenimiento Preventivo', 'MNT-001', 1.00, 1500.00, 1500.00, '1 mes'),
(2, 2, 'Repuestos Industriales', 'REP-002', 1.00, 1000.00, 1000.00, '1 mes');
