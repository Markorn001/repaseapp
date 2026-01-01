-- Agregar columna phone a la tabla users
USE `cotizador`;

ALTER TABLE `users` 
ADD COLUMN `phone` varchar(20) NULL DEFAULT NULL AFTER `full_name`;

-- Comentario: La columna phone es opcional y puede contener números de teléfono
-- con formato: +52 55 1234 5678 o 55-1234-5678
