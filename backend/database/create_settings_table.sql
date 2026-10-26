-- Tabla genérica de configuración (clave/valor)
-- Usada para el remitente de Pases de Salida y futuros ajustes globales.
CREATE TABLE IF NOT EXISTS `settings` (
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Valor por defecto del remitente de Pases de Salida (Refacciones)
INSERT INTO `settings` (`setting_key`, `setting_value`) VALUES
('exit_pass_sender', '{"company":"Refacciones Partes y Servicios para Gr\\u00fas Industriales","rfc":"RPS120125LT7","address1":"Calle San Jer\\u00f3nimo 207 interior 4, Colonia Tlaltenango","address2":"Cuernavaca, Morelos, M\\u00e9xico CP: 62170","phone":"777 365 3336"}')
ON DUPLICATE KEY UPDATE `setting_key` = `setting_key`;
