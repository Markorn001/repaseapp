-- Tabla de pases de salida
CREATE TABLE IF NOT EXISTS `exit_passes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `pass_number` varchar(50) NOT NULL UNIQUE,
  `client_id` int(11) NOT NULL,
  `client_name` varchar(255) NOT NULL,
  `client_company` varchar(255) DEFAULT NULL,
  `delivery_address` text DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `status` enum('pending','in_transit','delivered','cancelled','returned') DEFAULT 'pending',
  `total_items` int(11) DEFAULT 0,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `delivered_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `client_id` (`client_id`),
  KEY `status` (`status`),
  KEY `created_by` (`created_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de items del pase de salida
CREATE TABLE IF NOT EXISTS `exit_pass_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `exit_pass_id` int(11) NOT NULL,
  `inventory_id` int(11) NOT NULL,
  `item_description` text NOT NULL,
  `part_number` varchar(100) DEFAULT NULL,
  `brand` varchar(100) DEFAULT NULL,
  `quantity_sent` int(11) NOT NULL DEFAULT 1,
  `order_number` varchar(50) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `exit_pass_id` (`exit_pass_id`),
  KEY `inventory_id` (`inventory_id`),
  FOREIGN KEY (`exit_pass_id`) REFERENCES `exit_passes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
